<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Services\SafeFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Show the profile edit page.
     */
    public function edit(): View
    {
        $user = Auth::user()->load('profile', 'latestPlacement');

        return view('profile.edit', [
            'user' => $user,
            'profile' => $user->profile,
        ]);
    }

    /**
     * Update account info & profile details.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $wantsPasswordChange = $request->filled('password');
        $wantsEmailChange = strtolower(trim((string) $request->input('email', $user->email))) !== strtolower(trim((string) $user->email));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ($wantsPasswordChange || $wantsEmailChange)
                ? ['required', 'current_password']
                : ['nullable'],
            'password' => ['nullable', 'string', Password::default(), 'confirmed'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        if ($user->isMember()) {
            $rules = array_merge($rules, [
                'nik' => ['nullable', 'string', 'max:20'],
                'tempat_lahir' => ['nullable', 'string', 'max:100'],
                'tanggal_lahir' => ['nullable', 'date'],
                'jenis_kelamin' => ['nullable', 'in:L,P'],
                'status_pernikahan' => ['nullable', 'string', 'max:50'],
                'alamat' => ['nullable', 'string'],
                'no_hp' => ['nullable', 'string', 'max:25'],
                'pendidikan_terakhir' => ['nullable', 'string', 'max:100'],
                'nama_sekolah' => ['nullable', 'string', 'max:200'],
                'jurusan' => ['nullable', 'string', 'max:100'],
                'tahun_lulus' => ['nullable', 'digits:4', 'integer', 'min:1960', 'max:' . ((int) date('Y') + 1)],
                'pengalaman_kerja' => ['nullable', 'string'],
                'skill' => ['nullable', 'string'],
                'sertifikat' => ['nullable', 'string'],
                'bidang_minat' => ['nullable', 'string', 'max:150'],
                'lokasi_minat' => ['nullable', 'string', 'max:150'],
                'ekspektasi_gaji' => ['nullable', 'string', 'max:100'],
                'cv' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
                'berkas_lamaran' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:15360'],
            ]);
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengubah email atau kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'cv.mimes' => 'File CV harus berupa dokumen PDF.',
            'cv.mimetypes' => 'File CV harus berupa dokumen PDF yang valid.',
            'cv.max' => 'Ukuran CV maksimal 5MB.',
            'berkas_lamaran.file' => 'Berkas pelamaran harus berupa file yang valid.',
            'berkas_lamaran.mimes' => 'Berkas pelamaran wajib berformat 1 file PDF (.pdf).',
            'berkas_lamaran.mimetypes' => 'Berkas pelamaran harus berupa dokumen PDF yang valid.',
            'berkas_lamaran.max' => 'Ukuran file PDF berkas pelamaran maksimal 15MB.',
        ]);

        // Update User basic info
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $user->remember_token = null;
        }

        // Store uploaded avatar for both Trainer and Member
        $uploadedAvatarPath = null;
        if ($request->hasFile('foto')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $uploadedAvatarPath = SafeFileService::storeReencodedImage($request->file('foto'), 'avatars', 'public');
            $user->avatar = $uploadedAvatarPath;
        }
        $user->save();

        if (! empty($validated['password'])) {
            $user->tokens()->delete();
            $request->session()->regenerate();
        }

        // Update Member Profile if member
        if ($user->isMember()) {
            $profile = MemberProfile::firstOrNew(['user_id' => $user->id]);

            if ($uploadedAvatarPath) {
                if ($profile->foto) {
                    Storage::disk('public')->delete($profile->foto);
                }
                $profile->foto = $uploadedAvatarPath;
            }

            if ($request->hasFile('cv')) {
                if ($profile->cv_path) {
                    Storage::disk('local')->delete($profile->cv_path);
                    Storage::disk('public')->delete($profile->cv_path);
                }
                $profile->cv_path = $request->file('cv')->store('cv_files', 'local');
            }

            if ($request->hasFile('berkas_lamaran')) {
                $pdfFile = $request->file('berkas_lamaran');
                if ($profile->berkas_lamaran_path) {
                    Storage::disk('local')->delete($profile->berkas_lamaran_path);
                }

                $safeOriginalName = preg_replace('/[^A-Za-z0-9\-_\. ]/', '_', basename($pdfFile->getClientOriginalName()));
                $profile->berkas_lamaran_path = $pdfFile->store('berkas_lamaran', 'local');
                $profile->berkas_lamaran_nama = substr($safeOriginalName, 0, 180) ?: 'berkas-pelamaran.pdf';
                $profile->berkas_lamaran_uploaded_at = now();
            }

            $profile->fill([
                'nik' => $validated['nik'] ?? $profile->nik,
                'tempat_lahir' => $validated['tempat_lahir'] ?? $profile->tempat_lahir,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? $profile->tanggal_lahir,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? $profile->jenis_kelamin,
                'status_pernikahan' => $validated['status_pernikahan'] ?? $profile->status_pernikahan,
                'alamat' => $validated['alamat'] ?? $profile->alamat,
                'no_hp' => $validated['no_hp'] ?? $profile->no_hp,
                'pendidikan_terakhir' => $validated['pendidikan_terakhir'] ?? $profile->pendidikan_terakhir,
                'nama_sekolah' => filled($validated['nama_sekolah'] ?? null)
                    ? mb_strtoupper(trim($validated['nama_sekolah']))
                    : (array_key_exists('nama_sekolah', $validated) ? null : $profile->nama_sekolah),
                'jurusan' => $validated['jurusan'] ?? $profile->jurusan,
                'tahun_lulus' => filled($validated['tahun_lulus'] ?? null) ? (string) $validated['tahun_lulus'] : (array_key_exists('tahun_lulus', $validated) ? null : $profile->tahun_lulus),
                'pengalaman_kerja' => $validated['pengalaman_kerja'] ?? $profile->pengalaman_kerja,
                'skill' => $validated['skill'] ?? $profile->skill,
                'sertifikat' => $validated['sertifikat'] ?? $profile->sertifikat,
                'bidang_minat' => $validated['bidang_minat'] ?? $profile->bidang_minat,
                'lokasi_minat' => $validated['lokasi_minat'] ?? $profile->lokasi_minat,
                'ekspektasi_gaji' => $validated['ekspektasi_gaji'] ?? $profile->ekspektasi_gaji,
            ]);

            $profile->save();
        }

        return back()->with('success', 'Profil akun berhasil diperbarui!');
    }

    /**
     * Stream the authenticated member's own bundled application PDF.
     */
    public function viewBerkasLamaran(Request $request): StreamedResponse
    {
        $profile = Auth::user()->profile()->first();
        if (! $profile) {
            abort(404, 'Profil peserta tidak ditemukan.');
        }

        return $profile->streamBerkasLamaran($request->boolean('download'));
    }

    public function viewCv(Request $request): StreamedResponse
    {
        $profile = Auth::user()->profile()->first();
        if (! $profile || ! $profile->cv_path) {
            abort(404, 'CV belum diunggah.');
        }

        return $profile->streamCv($request->boolean('download'));
    }
}

