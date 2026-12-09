<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    // Menampilkan formulir pendaftaran publik
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('public-registration.create', compact('courses'));
    }

    // Menyimpan pendaftaran peserta
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
            ],
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak ditemukan.',
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'photo.required' => 'Foto peserta wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $course = Course::where('id', $validated['course_id'])
            ->where('status', 'open')
            ->first();

        if (!$course) {
            return back()
                ->withErrors(['course_id' => 'Kursus tidak tersedia atau sudah ditutup.'])
                ->withInput();
        }

        // Periksa kuota kursus
        $registeredCount = Enrollment::where('course_id', $course->id)->count();

        if ($registeredCount >= $course->quota) {
            return back()
                ->withErrors(['course_id' => 'Maaf, kuota kursus sudah penuh.'])
                ->withInput();
        }

        // Cari peserta berdasarkan email
        $participant = Participant::where('email', $validated['email'])->first();

        // Cegah pendaftaran ganda pada kursus yang sama
        if ($participant && Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)
            ->exists()) {
            return back()
                ->withErrors(['email' => 'Email ini sudah terdaftar pada kursus tersebut.'])
                ->withInput();
        }

        $photoPath = $request->file('photo')->store('participants', 'public');

        try {
            DB::transaction(function () use ($validated, $course, $photoPath, &$participant) {

                // Gunakan peserta yang sudah ada jika email telah terdaftar
                $participant = Participant::firstOrCreate(
                    ['email' => $validated['email']],
                    [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'],
                        'photo' => $photoPath,
                    ]
                );

                // Perbarui data peserta jika email sudah ada
                if (!$participant->wasRecentlyCreated) {
                    $participant->update([
                        'name' => $validated['name'],
                        'phone' => $validated['phone'],
                        'photo' => $photoPath,
                    ]);
                }

                // Simpan data Enrollment
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);

            throw $e;
        }

        return redirect()
            ->route('public-registration.create')
            ->with('success', 'Pendaftaran berhasil! Data peserta telah tersimpan.');
    }
}
