<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ParticipantController extends Controller
{
    // Query utama peserta agar halaman dan export memakai filter yang sama
    private function participantQuery(Request $request)
    {
        $search = trim((string) $request->query('search'));

        return Participant::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    // Menampilkan daftar peserta
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $participants = $this->participantQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact(
            'participants',
            'search'
        ));
    }

    // Export peserta ke CSV
    public function exportCsv(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        $filename = 'data-participant-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($participants) {
            $file = fopen('php://output', 'w');

            // Agar karakter Indonesia terbaca dengan benar di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Nama Peserta',
                'Email',
                'Nomor Telepon',
                'Tanggal Terdaftar',
            ]);

            foreach ($participants as $participant) {
                fputcsv($file, [
                    $participant->id,
                    $participant->name,
                    $participant->email,
                    $participant->phone,
                    $participant->created_at
                        ? $participant->created_at->format('d-m-Y H:i')
                        : '-',
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Export peserta ke PDF
    public function exportPdf(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        $pdf = Pdf::loadView('participants.export-pdf', [
            'participants' => $participants,
            'tanggal' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-participant-' . now()->format('Ymd-His') . '.pdf'
        );
    }

    // Menampilkan form tambah peserta
    public function create()
    {
        return view('participants.create');
    }

    // Menyimpan peserta baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:participants,email'],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        $participant = Participant::create($validated);

        $this->recordAudit(
            'CREATE',
            $participant,
            'Menambahkan peserta: ' . $participant->name
        );

        return redirect()->route('participants.index')
            ->with('success', 'Data peserta berhasil ditambahkan.');
    }

    // Menampilkan detail peserta
    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    // Menampilkan form edit peserta
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    // Memperbarui data peserta
    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:participants,email,' . $participant->id,
            ],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('participants', 'public');

            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }

            $validated['photo'] = $newPhoto;
        }

        $participant->update($validated);

        $this->recordAudit(
            'UPDATE',
            $participant,
            'Memperbarui data peserta: ' . $participant->name
        );

        return redirect()->route('participants.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    // Menghapus peserta
    public function destroy(Participant $participant)
    {
        if ($participant->enrollments()->exists()) {
            return redirect()->route('participants.index')
                ->with(
                    'error',
                    'Peserta tidak dapat dihapus karena masih memiliki riwayat pendaftaran kursus.'
                );
        }

        $participantName = $participant->name;

        // Catat aktivitas sebelum data dihapus
        $this->recordAudit(
            'DELETE',
            $participant,
            'Menghapus peserta: ' . $participantName
        );

        // Hapus foto peserta
        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }

    // Mencatat aktivitas ke Audit Log
    private function recordAudit(
        string $action,
        Participant $participant,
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
            'module' => 'Participant',
            'record_id' => $participant->id,
            'description' => $description,
            'activity_time' => now(),
            'ip_address' => request()->ip(),
        ]);
    }
}
