<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\AuditLog;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CourseController extends Controller
{
    // Query utama agar filter sama untuk halaman dan export
    private function courseQuery(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        return Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name');
    }

    // Menampilkan daftar kursus
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $courses = $this->courseQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    // Export Course CSV
    public function exportCsv(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $filename = 'data-course-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($courses) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter terbaca dengan baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Kode Kursus',
                'Nama Kursus',
                'Biaya',
                'Kuota',
                'Tanggal Mulai',
                'Status',
            ]);

            foreach ($courses as $course) {
                fputcsv($file, [
                    $course->id,
                    $course->code,
                    $course->name,
                    $course->fee,
                    $course->quota,
                    $course->start_date,
                    $course->status,
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Export Course PDF
    public function exportPdf(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $pdf = Pdf::loadView('courses.export-pdf', [
            'courses' => $courses,
            'tanggal' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-course-' . now()->format('Ymd-His') . '.pdf'
        );
    }

    // Menampilkan form tambah kursus
    public function create()
    {
        return view('courses.create');
    }

    // Menyimpan kursus baru
    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();

        $course = Course::create($data);

        $this->recordAudit(
            'CREATE',
            $course,
            'Menambahkan kursus: ' . $course->name
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan detail kursus
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Menampilkan form edit kursus
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Memperbarui data kursus
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();

        $course->update($data);

        $this->recordAudit(
            'UPDATE',
            $course,
            'Memperbarui data kursus: ' . $course->name
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Menghapus kursus
    public function destroy(Course $course)
    {
        $courseName = $course->name;

        $this->recordAudit(
            'DELETE',
            $course,
            'Menghapus kursus: ' . $courseName
        );

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    // Mencatat aktivitas ke Audit Log
    private function recordAudit(
        string $action,
        Course $course,
        string $description
    ): void {
        $user = Auth::user();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name
                ?? $user?->username
                ?? 'Unknown',
            'role' => $user?->role,
            'action' => $action,
            'module' => 'Course',
            'record_id' => $course->id,
            'description' => $description,
            'activity_time' => now(),
            'ip_address' => request()->ip(),
        ]);
    }
}
