<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\Course;
use App\Models\AuditLog;
use Barryvdh\DomPDF\Facade\Pdf;

class EnrollmentController extends Controller
{
    /**
     * Query daftar pendaftaran beserta filter.
     */
    private function enrollmentQuery(Request $request)
    {
        $search = $request->input('search');
        $courseId = $request->input('course_id');
        $status = $request->input('status');

        return Enrollment::with(['participant', 'course'])
            ->when($request->filled('search'), function ($query) use ($search) {
                $query->whereHas('participant', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('course_id'), function ($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })
            ->when($request->filled('status'), function ($query) use ($status) {
                $query->where('status', $status);
            });
    }

    /**
     * Menampilkan daftar pendaftaran.
     */
    public function index(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $courses = Course::orderBy('name')->get();

        $totalEnrollment = Enrollment::count();

        $search = $request->input('search');
        $courseId = $request->input('course_id');
        $status = $request->input('status');

        return view('enrollments.index', compact(
            'enrollments',
            'courses',
            'totalEnrollment',
            'search',
            'courseId',
            'status'
        ));
    }

    /**
     * Export data pendaftaran ke CSV.
     */
    public function exportCsv(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)
            ->latest()
            ->get();

        $filename = 'data-enrollment-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($enrollments) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'ID',
                'Nama Peserta',
                'Email Peserta',
                'Nama Kursus',
                'Status Pendaftaran',
                'Tanggal Pendaftaran',
            ]);

            foreach ($enrollments as $enrollment) {
                fputcsv($file, [
                    $enrollment->id,
                    $enrollment->participant->name ?? '-',
                    $enrollment->participant->email ?? '-',
                    $enrollment->course->name ?? '-',
                    $enrollment->status,
                    $enrollment->created_at
                        ? $enrollment->created_at->format('d-m-Y H:i')
                        : '-',
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export data pendaftaran ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)
            ->latest()
            ->get();

        $pdf = Pdf::loadView('enrollments.export-pdf', [
            'enrollments' => $enrollments,
            'tanggal' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-enrollment-' . date('Y-m-d-His') . '.pdf'
        );
    }

    /**
     * Menampilkan formulir pendaftaran.
     */
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact(
            'participants',
            'courses'
        ));
    }

    /**
     * Menyimpan pendaftaran.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'participant_id' => [
                'required',
                'integer',
                'exists:participants,id',
            ],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
            ],
        ], [
            'participant_id.required' => 'Peserta wajib dipilih.',
            'participant_id.exists' => 'Peserta tidak ditemukan.',
            'course_id.required' => 'Kursus wajib dipilih.',
            'course_id.exists' => 'Kursus tidak ditemukan.',
        ]);

        DB::transaction(function () use ($validated) {

            $course = Course::where('id', $validated['course_id'])
                ->lockForUpdate()
                ->first();

            if (!$course) {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus tidak ditemukan.',
                ]);
            }

            if ($course->status !== 'open') {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus ini sudah tidak dibuka untuk pendaftaran.',
                ]);
            }

            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $validated['participant_id']
            )
                ->where('course_id', $validated['course_id'])
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'course_id' => 'Peserta sudah terdaftar pada kursus tersebut.',
                ]);
            }

            $totalRegistered = Enrollment::where(
                'course_id',
                $validated['course_id']
            )->count();

            if ($totalRegistered >= $course->quota) {
                throw ValidationException::withMessages([
                    'course_id' => 'Maaf, kuota kursus sudah penuh.',
                ]);
            }

            $enrollment = Enrollment::create([
                'participant_id' => $validated['participant_id'],
                'course_id' => $validated['course_id'],
                'status' => 'registered',
            ]);

            $enrollment->load(['participant', 'course']);

            $this->recordAudit(
                'CREATE',
                $enrollment,
                'Menambahkan pendaftaran peserta ' .
                ($enrollment->participant->name ?? '-') .
                ' pada kursus ' .
                ($enrollment->course->name ?? '-')
            );
        });

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    /**
     * Menampilkan halaman edit.
     */
    public function edit(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);

        return view('enrollments.edit', compact('enrollment'));
    }

    /**
     * Memperbarui pendaftaran.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:20',
        ]);

        $statusLama = $enrollment->status;

        $enrollment->update([
            'status' => $validated['status'],
        ]);

        $this->recordAudit(
            'UPDATE',
            $enrollment,
            'Mengubah status pendaftaran dari ' .
            $statusLama . ' menjadi ' . $enrollment->status
        );

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil diperbarui.');
    }

    /**
     * Menghapus pendaftaran.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);

        $participantName = $enrollment->participant->name ?? 'Peserta';
        $courseName = $enrollment->course->name ?? 'Kursus';

        $description = 'Menghapus pendaftaran peserta ' .
            $participantName . ' pada kursus ' . $courseName;

        DB::transaction(function () use ($enrollment, $description) {

            $recordId = $enrollment->id;

            $enrollment->delete();

            $this->recordAudit(
                'DELETE',
                $enrollment,
                $description,
                $recordId
            );
        });

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil dihapus.');
    }

    /**
     * Mencatat aktivitas ke audit_logs.
     */
    private function recordAudit(
        string $action,
        Enrollment $enrollment,
        string $description,
        ?int $recordId = null
    ): void {
        $user = Auth::user();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Unknown',
            'role' => $user?->role ?? 'Unknown',
            'action' => $action,
            'module' => 'Enrollment',
            'record_id' => $recordId ?? $enrollment->id,
            'description' => $description,
            'activity_time' => now(),
            'ip_address' => request()->ip(),
        ]);
    }
}
