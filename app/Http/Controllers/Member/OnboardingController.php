<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Services\SafeFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = Auth::user()->load('profile');

        if ($user->profile && $user->profile->is_profile_complete) {
            return redirect()->route('member.dashboard')
                ->with('info', 'Data profil calon peserta Anda sudah lengkap dan terverifikasi.');
        }

        return view('member.onboarding', [
            'user' => $user,
            'profile' => $user->profile,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user()->load('profile');

        if ($user->profile && $user->profile->is_profile_complete) {
            return redirect()->route('member.dashboard')
                ->with('info', 'Data profil calon peserta Anda sudah lengkap dan terkunci.');
        }

        $validated = $request->validate([
            // Bagian 1 - Kolom Wajib (*) sesuai formulir Calon Peserta Magang
            'code_reff' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9\-_\/ ]+$/'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email_aktif' => ['required', 'email', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'status_nikah_singkat' => ['required', 'in:SUDAH MENIKAH,BELUM MENIKAH'],
            'status_ptkp' => ['required', 'in:TK,K0,K1,K2,K3'],
            'golongan_darah' => ['required', 'in:A,B,AB,O'],
            'nik' => ['required', 'string', 'max:20'],
            'no_kk' => ['required', 'string', 'max:30'],
            'kewarganegaraan' => ['required', 'in:INDONESIA,WNA'],
            'tinggi_badan' => ['required', 'string', 'max:20'],
            'berat_badan' => ['required', 'string', 'max:20'],
            'provinsi_ktp' => ['required', 'string', 'max:120'],
            'kota_ktp' => ['required', 'string', 'max:120'],
            'alamat_ktp' => ['required', 'string'],
            'alamat_domisili' => ['required', 'string'],
            'nama_ibu' => ['required', 'string', 'max:150'],
            'pekerjaan_ibu' => ['required', 'string', 'max:150'],
            'nama_ayah' => ['required', 'string', 'max:150'],
            'pekerjaan_ayah' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:25'],
            'no_telepon_keluarga' => ['required', 'string', 'max:30'],
            'nama_keluarga_darurat' => ['required', 'string', 'max:150'],
            'hubungan_keluarga' => ['required', 'in:AYAH,IBU,KAKA,ADIK'],
            'sekolah_dasar' => ['required', 'string', 'max:200'],
            'sekolah_smp' => ['required', 'string', 'max:200'],
            'sekolah_sma' => ['required', 'string', 'max:200'],
            'jurusan_sma' => ['required', 'string', 'max:150'],
            'agama' => ['required', 'string', 'max:40'],
            'tujuan_perusahaan' => ['required', 'string', 'max:200'],

            // Bagian 1 - Kolom Opsional (tanpa *)
            'universitas' => ['nullable', 'string', 'max:200'],
            'no_npwp' => ['nullable', 'string', 'max:40'],
            'alamat_npwp' => ['nullable', 'string', 'max:1000'],
            'tanggal_vaksin_1' => ['nullable', 'date'],
            'jenis_vaksin_1' => ['nullable', 'string', 'max:100'],
            'tempat_vaksin_1' => ['nullable', 'string', 'max:150'],

            // Bagian 2 & 3 - Bukti Follow & Saluran WhatsApp (Opsional)
            'bukti_follow_ig_1' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:5120'],
            'bukti_follow_ig_2' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:5120'],
            'joined_wa_channel' => ['nullable', 'boolean'],
        ], [
            'code_reff.required' => 'Code reff wajib diisi (silahkan minta code reff ke admin).',
            'code_reff.max' => 'Code reff maksimal 60 karakter.',
            'code_reff.regex' => 'Format code reff hanya boleh berisi huruf, angka, spasi, -, _, atau /.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi (huruf kapital).',
            'email_aktif.required' => 'Email aktif wajib diisi.',
            'email_aktif.email' => 'Format email aktif tidak valid.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'status_nikah_singkat.required' => 'Status pernikahan (Sudah/Belum Menikah) wajib dipilih.',
            'status_ptkp.required' => 'Status tanggungan (TK/K0/K1/K2/K3) wajib dipilih.',
            'golongan_darah.required' => 'Golongan darah wajib dipilih.',
            'nik.required' => 'NIK KTP wajib diisi.',
            'no_kk.required' => 'Nomor Kartu Keluarga wajib diisi.',
            'kewarganegaraan.required' => 'Kewarganegaraan wajib dipilih.',
            'tinggi_badan.required' => 'Tinggi badan wajib diisi.',
            'berat_badan.required' => 'Berat badan wajib diisi.',
            'provinsi_ktp.required' => 'Provinsi sesuai KTP wajib diisi.',
            'kota_ktp.required' => 'Kota/Kabupaten sesuai KTP wajib diisi.',
            'alamat_ktp.required' => 'Alamat sesuai KTP wajib diisi lengkap.',
            'alamat_domisili.required' => 'Alamat tempat tinggal saat ini wajib diisi.',
            'nama_ibu.required' => 'Nama ibu kandung wajib diisi.',
            'pekerjaan_ibu.required' => 'Pekerjaan ibu kandung wajib diisi.',
            'nama_ayah.required' => 'Nama ayah kandung wajib diisi.',
            'pekerjaan_ayah.required' => 'Pekerjaan ayah kandung wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'no_telepon_keluarga.required' => 'Nomor telepon keluarga yang dapat dihubungi wajib diisi.',
            'nama_keluarga_darurat.required' => 'Nama keluarga yang dapat dihubungi wajib diisi.',
            'hubungan_keluarga.required' => 'Hubungan keluarga wajib dipilih.',
            'sekolah_dasar.required' => 'Riwayat Sekolah Dasar (Nama Sekolah::Tahun) wajib diisi.',
            'sekolah_smp.required' => 'Riwayat Sekolah Lanjutan Tingkat Pertama (Nama Sekolah::Tahun) wajib diisi.',
            'sekolah_sma.required' => 'Riwayat Sekolah Menengah Tingkat Atas (Nama Sekolah::Tahun) wajib diisi.',
            'jurusan_sma.required' => 'Jurusan Sekolah Menengah Tingkat Atas wajib diisi.',
            'agama.required' => 'Agama wajib diisi.',
            'tujuan_perusahaan.required' => 'Tujuan perusahaan wajib diisi.',
            'bukti_follow_ig_1.mimes' => 'Bukti follow IG harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_follow_ig_1.max' => 'Ukuran berkas bukti follow maksimal 5MB.',
            'bukti_follow_ig_2.mimes' => 'Bukti follow akun official harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_follow_ig_2.max' => 'Ukuran berkas bukti follow maksimal 5MB.',
        ]);

        // Normalisasi kapital sesuai instruksi formulir
        foreach ([
            'code_reff',
            'nama_lengkap',
            'alamat_ktp',
            'alamat_domisili',
            'nama_ibu',
            'pekerjaan_ibu',
            'nama_ayah',
            'pekerjaan_ayah',
            'agama',
            'tujuan_perusahaan',
        ] as $upperField) {
            if (! empty($validated[$upperField])) {
                $validated[$upperField] = mb_strtoupper(trim($validated[$upperField]));
            }
        }

        // Sinkronkan nama akun dengan NAMA LENGKAP
        $user->name = $validated['nama_lengkap'];
        $user->save();

        $profile = MemberProfile::firstOrNew(['user_id' => $user->id]);

        foreach (['bukti_follow_ig_1', 'bukti_follow_ig_2'] as $proofField) {
            if ($request->hasFile($proofField)) {
                if ($profile->{$proofField}) {
                    Storage::disk('local')->delete($profile->{$proofField});
                    Storage::disk('public')->delete($profile->{$proofField});
                }

                $proofFile = $request->file($proofField);
                $proofExt = strtolower($proofFile->guessExtension() ?: $proofFile->getClientOriginalExtension());
                $validated[$proofField] = $proofExt === 'pdf'
                    ? $proofFile->store('follow_proofs', 'local')
                    : SafeFileService::storeReencodedImage($proofFile, 'follow_proofs', 'local');
            }
        }

        $validated['joined_wa_channel'] = $request->boolean('joined_wa_channel');

        // Sinkronisasi ke kolom ringkasan eksisting untuk Dashboard & Trainer
        $validated['alamat'] = $validated['alamat_domisili'];
        $validated['status_pernikahan'] = $validated['status_nikah_singkat'] . ' (' . $validated['status_ptkp'] . ')';
        $validated['jurusan'] = $validated['jurusan_sma'];
        $validated['pendidikan_terakhir'] = filled($validated['universitas'] ?? null)
            ? 'Universitas (' . $validated['universitas'] . ')'
            : 'SMA / SMK (' . $validated['jurusan_sma'] . ')';
        $validated['bidang_minat'] = $validated['tujuan_perusahaan'];
        $validated['lokasi_minat'] = $validated['kota_ktp'] . ', ' . $validated['provinsi_ktp'];

        $validated['is_profile_complete'] = true;
        if (in_array($profile->tahap_saat_ini, ['pendaftaran', 'melengkapi_data', null])) {
            $validated['tahap_saat_ini'] = 'pelatihan';
        }

        unset($validated['nama_lengkap']);

        $profile->fill($validated);
        $profile->save();

        return redirect()->route('member.dashboard')
            ->with('success', 'Data Calon Peserta Magang berhasil disimpan. Selamat datang di tahap Pelatihan Vokasi!');
    }
}
