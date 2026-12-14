# TalentTrack - Sistem Monitoring Member Pelatihan Kerja

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-Scoring_Engine-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-emerald?style=for-the-badge)

<p align="center">
  <b>Platform monitoring peserta pelatihan kerja berbasis Laravel, Tailwind CSS, Alpine.js, dan TypeScript untuk mengelola siklus pendaftaran terproteksi token, onboarding calon peserta magang, pelatihan berbasis kode sesi, evaluasi psikotest, wawancara mitra industri, hingga penempatan kerja.</b>
</p>

[Sorotan Pembaruan](#-sorotan-pembaruan-terkini) • [Fitur Sistem](#-fitur-sistem) • [Desain & Antarmuka](#-desain--antarmuka) • [Keamanan](#-keamanan--kesiapan-publikasi) • [Struktur Direktori](#-struktur-direktori-utama)

</div>

---

## Sorotan Pembaruan Terkini

* **Desain Editorial Modern & Motion Interaktif:** Antarmuka bertema *Swiss Editorial* dengan dukungan penuh Mode Terang & Mode Gelap (`localStorage`), dipadukan komponen motion **Animated Icons**, **SVG Follow Scroll**, **Inverted Perspective Carousel** (Swiper), dan komponen UI interaktif.
* **Pendaftaran Berbasis Token Terenkripsi & Google OAuth:** Calon peserta wajib memasukkan token pendaftaran terenkripsi dari Trainer sebelum mendaftar akun baru maupun saat pertama kali masuk menggunakan Google (Gmail).
* **Onboarding 3 Bagian & Berkas Pelamaran 1-PDF (8-in-1):** Formulir kelengkapan data calon peserta magang serta manajemen upload 1 file PDF terpadu di disk privat pada halaman profil.
* **Pusat Psikotest Peserta (Matematika Dasar & Kraepelin):**
  * **Tes Matematika Dasar:** Pengacakan berimbang 20 soal dari bank 40 soal (50% soal 1-20 & 50% soal 21-40), timer server 10 menit, dan halaman pengecekan jawaban yang otomatis mengunci saat waktu berakhir.
  * **Simulasi Tes Kraepelin:** Simulasi penjumlahan beruntun 50 lajur x 15 detik (12,5 menit) dari bawah ke atas, pencatatan perpindahan tab, *click-lock* di luar area input jawaban, sinkronisasi otomatis agar tahan *refresh*, serta laporan grafik regresi dan norma psikometrik khusus bagi Trainer.
* **Tag Kelas (`#plth01`, `#plth02`, ...) & Kode Absensi Unik Per Sesi:** Setiap sesi pelatihan online maupun offline memiliki identitas tag sesi tersendiri dan kode kehadiran terenkripsi yang berbeda serta dapat diubah kapan pun oleh Trainer.

---

## Fitur Sistem

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                          ALUR PERJALANAN MEMBER                             │
│                                                                             │
│  [1. Pendaftaran] -> [2. Melengkapi Data] -> [3. Pelatihan]                 │
│          (16%)                 (33%)                 (50%)                  │
│                                  │                                          │
│                                  ▼                                          │
│  [6. Penempatan]  <- [5. Interview]       <- [4. Evaluasi]                  │
│         (100%)                 (83%)                 (66%)                  │
└─────────────────────────────────────────────────────────────────────────────┘
```

### 1. Autentikasi, Token Pendaftaran & Onboarding
* **Masuk Standar & Google (Gmail OAuth):** Peserta dapat masuk memakai akun standar maupun Gmail. Pendaftar baru via Google yang belum terdaftar di sistem otomatis diarahkan untuk verifikasi token Trainer sebelum melanjutkan pengisian data.
* **Gerbang Token Pendaftaran Terenkripsi:** Token pendaftaran dikelola oleh Trainer, disimpan dalam bentuk terenkripsi (`Crypt` / AES-256) beserta hash pencocokan, dapat diganti kapan saja (menonaktifkan token lama seketika), dan dilindungi pembatasan percobaan (*rate limiting*).
* **Middleware Berbasis Peran:** Pemisahan rute akses antara **Member (Peserta)** dan **Trainer (Instruktur)**.
* **Onboarding Calon Peserta 3 Bagian:** Pengumpulan biodata diri, pendidikan, kontak keluarga/darurat, NPWP & riwayat vaksinasi (opsional), bukti tindak lanjut akun resmi, serta saluran informasi WhatsApp bagi peserta yang profilnya belum lengkap.
* **Upload Berkas Lamaran 1-File PDF (`/member/profile`):** Peserta mengunggah satu dokumen PDF terpadu berisi 8 kelengkapan (Surat Lamaran, Ijazah, KTP, Kartu Keluarga, SKCK, Sertifikat bila ada, Pas Foto, dan Paklaring) dengan penyimpanan terproteksi dan penampil langsung bagi pemilik serta Trainer.

### 2. Fitur untuk Member (Peserta Pelatihan)
* **Dashboard Member:** Ringkasan pencapaian 6 tahap perjalanan karir, kartu statistik ringkas, jadwal terdekat, notifikasi, dan carousel visual.
* **Pusat Psikotest Peserta:**
  * **Tes Matematika Dasar:** Alur terstruktur dari halaman contoh soal menuju 20 soal acak berdurasi 10 menit (dihitung sejak masuk halaman soal pertama), halaman ringkasan pengecekan jawaban, dan penguncian otomatis bila batas waktu habis.
  * **Simulasi Tes Kraepelin:** Terdiri atas halaman instruksi visual, latihan singkat, hitung mundur `3-2-1`, sesi tes 50 lajur tanpa umpan balik (arah bawah ke atas, satu ketukan keyboard `0-9` / `ArrowUp` atau numpad layar), serta halaman selesai tanpa menampilkan nilai kepada peserta.
  * **Penguncian UI & Pemulihan Sesi Saat Refresh:** Selama tes berlangsung, menu navigasi utama, bottom navigation mobile, dan tautan luar dikunci (`inert`). Progres jawaban, lajur/nomor soal terakhir, serta sisa waktu tetap terjaga apabila halaman dimuat ulang (*refresh*).
* **Jadwal Pelatihan & Absensi Kode Sesi:** Daftar sesi tatap muka (offline dengan info lokasi) maupun online (tautan room meeting), berlabel tag kelas (`#plth01`, `#plth02`, dst.), lengkap dengan input kode absensi unik yang diberikan Trainer di setiap sesi.
* **Katalog Modul Pelatihan:** Pencarian dan penyaringan materi PDF/PPT/PPTX (hingga 25 MB) dengan pembaca langsung di website maupun unduhan lokal.
* **Buku Saku Digital:** Rekap jumlah pelatihan & wawancara, 4 lencana pencapaian, riwayat kehadiran dan skor pelatihan, hasil wawancara mitra, serta catatan bimbingan Trainer.
* **Jadwal Interview & Konfirmasi Kehadiran:** Hitung mundur jadwal wawancara beserta tombol konfirmasi real-time (**Hadir**, **Tidak Hadir** dengan alasan, atau **Minta Reschedule**).

### 3. Fitur untuk Trainer (Instruktur & Pengelola)
* **Dashboard Analytics Trainer:** Pemantauan total peserta terdaftar, peserta aktif pelatihan, jadwal wawancara mendatang, rasio penempatan kerja, serta distribusi 6 kolom pipeline peserta.
* **Kelola Token Pendaftaran:** Pembuatan dan pembaruan token akses pendaftaran peserta kapan saja.
* **Manajemen Peserta & Evaluasi Psikotest:**
  * Pencarian peserta, filter tahap karir, mutasi progres 6 tahap, pencatatan bimbingan, peninjauan berkas PDF 8-in-1, dan pembaruan status penempatan kerja.
  * **Rincian Hasil Tes Matematika Dasar:** Status benar/salah per butir jawaban peserta beserta skor total.
  * **Laporan Psikometrik Tes Kraepelin (`kraepelin-scoring.ts`):** Kalkulasi aspek **Panker** (kecepatan), **Janker** (ritme/konsistensi), **Tianker** (ketelitian), dan **Hanker** (daya tahan) sesuai norma pendidikan, grafik SVG interaktif nilai `y` per lajur beserta garis regresi linier `y = a + bx`, tabel lajur 1-50, pencatatan jumlah perpindahan tab, serta fitur reset tes ulang bila diperlukan.
* **Kelola Jadwal Pelatihan (CRUD):** Pengelolaan sesi offline/online dengan tag `#plthXX` otomatis dan unik, manajemen kode absensi unik per sesi yang dapat diubah kapan pun, serta rekap absensi dan skor peserta.
* **Kelola Modul & Jadwal Interview (CRUD):** Unggah modul materi dan atur jadwal wawancara mitra, pantau konfirmasi kehadiran peserta, serta input evaluasi hasil seleksi.

---

## Desain & Antarmuka

| Aspek | Implementasi |
| :--- | :--- |
| **Sistem Tema** | Desain **Swiss Editorial** modern dengan palet permukaan netral dan aksen merah editorial, mendukung *Light Mode* dan *Dark Mode*. |
| **Motion & Interaksi** | **Animated Icons**, **SVG Follow Scroll**, **Inverted Perspective Carousel** (Swiper), dan mikro-interaksi ramah *reduced motion*. |
| **Navigasi** | *Top horizontal header bar* pada desktop, *bottom navigation bar* pada mobile, serta mode kunci fokus (`examLock`) selama pengerjaan psikotest. |
| **Tipografi & Ikon** | **Plus Jakarta Sans**, angka tabular monospace untuk timer/skor, dan **Google Material Symbols Outlined**. |

---

## Keamanan & Kesiapan Publikasi

1. **Kredensial Lingkungan Terisolasi:** Berkas konfigurasi sensitif `.env` dikecualikan melalui `.gitignore`; repositori hanya menyertakan templat kosong `.env.example`.
2. **Enkripsi Token & Kode Absensi:** Token registrasi dan kode kehadiran sesi pelatihan disimpan terenkripsi menggunakan key aplikasi Laravel dan tidak pernah terekspos ke sisi klien peserta.
3. **Validasi Server-Side Otoritatif:** Batas waktu psikotest (`expires_at`), penilaian Matematika Dasar/Kraepelin, pembatasan unggah berkas privat, hak akses peran (`role:member` / `role:trainer`), dan proteksi CSRF ditegakkan penuh pada sisi server.
4. **Privasi Hasil Psikotest:** Peserta hanya menerima halaman konfirmasi selesai; skor, rincian jawaban, dan grafik evaluasi hanya dapat diakses oleh Trainer.

---

## Struktur Direktori Utama

```
monitoring-pelatihan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php        # Login, Google OAuth, Registrasi Token-Gated
│   │   │   ├── ProfileController.php     # Profil Akun, Avatar & Berkas PDF 8-in-1
│   │   │   ├── Member/                   # Dashboard, Onboarding, Psikotest, Pelatihan, Interview, Modul, Buku Saku
│   │   │   └── Trainer/                  # Dashboard, Member, Training, RegistrationToken, Module, Interview
│   │   └── Middleware/
│   │       └── RoleMiddleware.php        # Proteksi rute peran 'member' dan 'trainer'
│   ├── Models/                           # User, MemberProfile, Training, PsikotestAttempt, PsikotestAnswer, dll.
│   └── Services/
│       └── MatematikaDasarBank.php       # Bank 40 soal & evaluasi Matematika Dasar
├── database/
│   └── migrations/                       # Skema tabel peserta, token terenkripsi, sesi pelatihan, & psikotest
├── resources/
│   ├── css/app.css                       # Token tema Swiss Editorial & utilitas tampilan
│   ├── js/
│   │   ├── app.js                        # Inisialisasi Alpine.js, store examLock, & komponen motion
│   │   └── psikotest/                    # Engine Kraepelin, konfigurasi tes, & renderer laporan Trainer
│   └── views/
│       ├── auth/                         # Login & pendaftaran berbasis token
│       ├── components/                   # Layouts & komponen UI (motion carousel, SVG scroll, stat-card, timeline)
│       ├── partials/                     # Header atas & navigasi mobile
│       ├── member/                       # Dashboard, onboarding, psikotest, jadwal, modul, buku saku
│       ├── trainer/                      # Dashboard, manajemen peserta, token registrasi, sesi, modul, interview
│       └── profile/                      # Profil akun & upload berkas lamaran terpadu
├── routes/web.php                        # Rute aplikasi Member, Trainer, & OAuth
├── kraepelin-scoring.ts                  # Modul acuan resmi rekap & penilaian Kraepelin
└── vite.config.js                        # Konfigurasi bundler Vite
```

---

## Lisensi
Proyek ini dilisensikan di bawah [Lisensi MIT](LICENSE).
