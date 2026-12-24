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
* **Onboarding 2 Bagian & Berkas Pelamaran 1-PDF (8-in-1):** Formulir kelengkapan data calon peserta magang (biodata, keluarga, pendidikan terakhir — nama sekolah, jurusan, tahun lulus — NPWP, vaksin, serta saluran WhatsApp) dan manajemen upload 1 file PDF terpadu di disk privat pada halaman profil.
* **Pusat Psikotest Peserta (Matematika Dasar, Kraepelin & Tes Buta Warna):**
  * **Tes Matematika Dasar:** Pengacakan berimbang 20 soal dari bank 40 soal (50% soal 1-20 & 50% soal 21-40), timer server 10 menit, dan halaman pengecekan jawaban yang otomatis mengunci saat waktu berakhir.
  * **Simulasi Tes Kraepelin:** Simulasi penjumlahan beruntun 50 lajur x 15 detik (12,5 menit waktu kerja aktif + jeda 1 detik saat perpindahan lajur untuk mencegah salah input) dari bawah ke atas, pencatatan perpindahan tab, *click-lock* di luar area input jawaban, sinkronisasi otomatis agar tahan *refresh*, serta laporan grafik regresi dan norma psikometrik khusus bagi Trainer.
  * **Tes Buta Warna (Ishihara):** Skrining 12 plat Ishihara digital (plat kontrol + spektrum merah-hijau & biru-kuning) dengan batas waktu 5 menit, klasifikasi otomatis (*Normal*, *Indikasi Parsial*, *Indikasi Defisiensi Berat*), serta laporan hasil & rincian per plat yang dapat dilihat langsung oleh **Peserta** maupun **Trainer** (termasuk ekspor Excel/CSV/PDF).
* **Tag Kelas (`#plth01`, `#plth02`, ...), Kode Absensi Unik & Notifikasi Email Jadwal:** Setiap sesi pelatihan online maupun offline memiliki identitas tag sesi tersendiri, kode kehadiran terenkripsi yang berbeda per sesi, serta pengiriman email notifikasi otomatis ke email tertaut peserta setiap kali jadwal baru dibuat atau diperbarui.
* **Penghapusan Member & Riwayat Audit Penghapusan:** Instruktur dapat menghapus akun peserta secara aman dengan konfirmasi alasan, sementara setiap penghapusan oleh **Instruktur** maupun **Sistem** otomatis diarsipkan dalam halaman **Riwayat Penghapusan Member** lengkap dengan snapshot data peserta, tanggal penghapusan, pelaku penghapusan, dan alamat IP tercatat.
* **Sistem Export Data Member & Hasil Psikologi (Trainer):** Trainer dapat mengunduh rekap jumlah & profil lengkap peserta (nama, umur, alamat, pendidikan, penempatan, tanpa foto profil) serta hasil psikotest (pilihan **Matematika Dasar**, **Tes Kraepelin**, atau **Keduanya** untuk **1 member**, **beberapa member terpilih**, atau **seluruh member**) ke format **Excel (`.xlsx`)**, **PDF (`.pdf`)** dengan template grafik resmi Kraepelin per peserta, maupun **CSV (`.csv`)**.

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
* **Gerbang Token Pendaftaran Terenkripsi:** Token pendaftaran dikelola oleh Trainer, disimpan dalam bentuk terenkripsi (`Crypt` / AES-256) beserta hash pencocokan, dapat diganti kapan saja (menonaktifkan token lama seketika), dilindungi pembatasan percobaan (*rate limiting*), serta menerapkan UX gate wajib mengklik tautan dan mencentang konfirmasi follow akun Instagram resmi (`@teguhimam.official` dan `@gyokaiindonesiakompeten`) sebelum tombol verifikasi aktif.
* **Middleware Berbasis Peran:** Pemisahan rute akses antara **Member (Peserta)** dan **Trainer (Instruktur)**.
* **Onboarding Calon Peserta 2 Bagian:** Pengumpulan **Code Reff** peserta (dengan keterangan *Silahkan minta code reff ke admin*), biodata diri, pendidikan terakhir (`SD/SMP/SMA/SMK/D3/S1/S2/S3`, nama sekolah/kampus, jurusan, tahun lulus), kontak keluarga/darurat, NPWP & riwayat vaksinasi (opsional), serta saluran informasi WhatsApp bagi peserta yang profilnya belum lengkap.
* **Pendaftaran Berbasis Code Reff:** Baik saat pembuatan akun standar maupun sesi pengisian data diri member, peserta diminta mengisi kolom wajib **Code Reff** beserta keterangan panduan (*Silahkan minta code reff ke admin*) yang tercatat di profil peserta dan tabel ekspor Trainer.
* **Upload Berkas Lamaran 1-File PDF (`/member/profile`):** Peserta mengunggah satu dokumen PDF terpadu berisi 8 kelengkapan (Surat Lamaran, Ijazah, KTP, Kartu Keluarga, SKCK, Sertifikat bila ada, Pas Foto, dan Paklaring) dengan penyimpanan terproteksi dan penampil langsung bagi pemilik serta Trainer.

### 2. Fitur untuk Member (Peserta Pelatihan)
* **Dashboard Member:** Ringkasan pencapaian 6 tahap perjalanan karir, kartu statistik ringkas, jadwal terdekat, sistem notifikasi dengan status baca (*Tandai dibaca* / *Tandai semua dibaca* sehingga notifikasi terbaca tidak lagi bertanda baru), dan carousel visual.
* **Pusat Psikotest Peserta:**
  * **Tes Matematika Dasar:** Alur terstruktur dari halaman contoh soal menuju 20 soal acak berdurasi 10 menit (dihitung sejak masuk halaman soal pertama), halaman ringkasan pengecekan jawaban, dan penguncian otomatis bila batas waktu habis.
  * **Simulasi Tes Kraepelin:** Terdiri atas halaman instruksi visual, latihan singkat, hitung mundur `3-2-1`, sesi tes 50 lajur tanpa umpan balik (arah bawah ke atas, satu ketukan keyboard `0-9` / `ArrowUp` atau numpad layar), serta halaman selesai tanpa menampilkan nilai kepada peserta.
  * **Tes Buta Warna (Ishihara):** Alur dari halaman contoh plat menuju 12 plat Ishihara acak berdurasi 5 menit, halaman peninjauan jawaban, serta halaman hasil skrining yang menampilkan skor akurasi, klasifikasi, dan rincian per plat langsung kepada peserta.
  * **Penguncian UI & Pemulihan Sesi Saat Refresh:** Selama tes berlangsung, menu navigasi utama, bottom navigation mobile, dan tautan luar dikunci (`inert`). Progres jawaban, lajur/nomor soal terakhir, serta sisa waktu tetap terjaga apabila halaman dimuat ulang (*refresh*).
* **Jadwal Pelatihan, Notifikasi Email Otomatis, Reschedule & Absensi Kode Sesi:** Daftar sesi tatap muka (offline dengan info lokasi) maupun online (tautan room meeting), berlabel tag kelas (`#plth01`, `#plth02`, dst.). Setiap kali Trainer menambahkan atau memperbarui jadwal pelatihan offline maupun online, sistem mengirim notifikasi dalam aplikasi dan email otomatis ke alamat email yang tertaut pada akun maupun profil aktif peserta (tanpa membocorkan kode absensi sesi). Peserta dapat menginput kode absensi unik saat kelas berlangsung, mengajukan **Reschedule** (jadwal pengganti tidak langsung ditentukan melainkan menunggu dihubungi kembali oleh Trainer), maupun mengonfirmasi penolakan pelatihan beserta alasan.
* **Dashboard & Penolakan Penempatan Kerja:** Member dapat memantau status penawaran/penempatan kerja mitra pada Dashboard dan mencatat konfirmasi penolakan penempatan beserta alasannya apabila tidak bersedia ditempatkan.
* **Katalog Modul Pelatihan:** Pencarian dan penyaringan materi PDF/PPT/PPTX (hingga 25 MB) dengan pembaca langsung di website maupun unduhan lokal.
* **Buku Saku Digital:** Rekap jumlah pelatihan & wawancara, 4 lencana pencapaian, riwayat kehadiran dan skor pelatihan, hasil wawancara mitra, serta catatan bimbingan Trainer.
* **Jadwal Interview & Konfirmasi Kehadiran:** Hitung mundur jadwal wawancara beserta tombol konfirmasi real-time (**Hadir**, **Tidak Hadir** dengan alasan, atau **Minta Reschedule**).

### 3. Fitur untuk Trainer (Instruktur & Pengelola)
* **Dashboard Analytics Trainer:** Pemantauan total peserta terdaftar, peserta aktif pelatihan, jadwal wawancara mendatang, rasio penempatan kerja, serta distribusi 6 kolom pipeline peserta.
* **Kelola Token Pendaftaran:** Pembuatan dan pembaruan token akses pendaftaran peserta kapan saja.
* **Manajemen Peserta, Export Data & Evaluasi Psikotest:**
  * Pencarian peserta dan **filter multi-pilih** (**Code Reff**, **Pendidikan / Jurusan**, **Tahapan**, **Progres**, dan **Status Penempatan**, dapat memilih lebih dari 1 nilai sekaligus), kolom tabel **Usia** & **Tanggal Daftar Akun + Lama Bergabung** beserta `Code Reff`, **rekap aktivitas & riwayat penolakan setiap member** (jumlah **Pelatihan** diikuti, jumlah **Wawancara**, jumlah **Penolakan Pelatihan**, jumlah pengajuan **Reschedule**, dan jumlah **Penolakan Penempatan Kerja** beserta riwayat alasannya), mutasi progres 6 tahap (satuan maupun **ubah tahap massal** untuk beberapa/seluruh member sekaligus), pencatatan bimbingan, peninjauan berkas PDF 8-in-1, pembaruan status penempatan kerja (satuan maupun **input penempatan massal**), serta **penghapusan akun member** beserta **Riwayat Penghapusan Member** (menyimpan arsip data member, tanggal penghapusan, keterangan pelaku penghapusan **Instruktur** atau **Sistem**, alasan, serta **alamat IP** tercatat).
  * **Export Jumlah & Profil Member (Excel/PDF/CSV):** Mengunduh data jumlah total & distribusi tahapan peserta, nama lengkap, email, umur otomatis, tempat/tanggal lahir, alamat KTP & domisili, riwayat pendidikan lengkap, data keluarga, keahlian, hingga status penempatan (secara otomatis mengecualikan foto profil).
  * **Export Hasil Psikologi Fleksibel (Excel/PDF/CSV):** Mendukung pilihan jenis tes (**Matematika Dasar**, **Tes Kraepelin**, atau **Keduanya**) serta cakupan peserta (**1 member tertentu**, **beberapa member terpilih**, atau **seluruh member**). Pada format **PDF**, hasil Tes Kraepelin dicetak sesuai template grafik resmi (*GRAFIK HASIL TES KRAEPELIN*, garis `y` & regresi `a+bx`, tabel kolom 1-50, serta analisis `Panker`, `Janker`, `Hanker`, `y(0)`, `y(50)`, `y(50)-y(0)`, `Tianker`).
  * **Rincian Hasil Tes Matematika Dasar:** Status benar/salah per butir jawaban peserta beserta skor total.
  * **Laporan Psikometrik Tes Kraepelin (`kraepelin-scoring.ts`):** Kalkulasi aspek **Panker** (kecepatan), **Janker** (ritme/konsistensi), **Tianker** (ketelitian), dan **Hanker** (daya tahan) sesuai norma pendidikan, grafik SVG interaktif nilai `y` per lajur beserta garis regresi linier `y = a + bx`, tabel lajur 1-50, pencatatan jumlah perpindahan tab, serta fitur reset tes ulang bila diperlukan.
* **Kelola Jadwal Pelatihan (CRUD), Reminder Email & Undangan Peserta Terpilih:** Pengelolaan sesi offline/online dengan tag `#plthXX` otomatis dan unik, pemilihan peserta terundang secara spesifik saat membuat jadwal (input **1 atau banyak NIK sekaligus** dengan pratinjau pengecekan Nama & NIK sebelum konfirmasi, filter **Nama/Email**, **Tanggal Daftar**, atau **Code Reff**, maupun memilih semua peserta aktif), pengiriman email notifikasi otomatis + tombol **Kirim Reminder Email** maupun perintah terjadwal `training:send-reminders`, manajemen kode absensi unik per sesi yang dapat diubah kapan pun, serta rekap absensi dan skor peserta. Sesi khusus undangan hanya ditampilkan kepada peserta terundang.
* **Kelola Modul & Jadwal Interview (CRUD Multi-Peserta):** Unggah modul materi dan atur jadwal wawancara mitra untuk **1 atau banyak peserta sekaligus** (baik dari daftar peserta maupun input **1/banyak NIK** dengan verifikasi Nama & NIK terlebih dahulu), pantau konfirmasi kehadiran peserta, serta input evaluasi hasil seleksi.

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

1. **Kredensial Lingkungan Terisolasi:** Berkas konfigurasi sensitif `.env` dikecualikan melalui `.gitignore`; repositori hanya menyertakan templat `.env.example` siap produksi (cookie sesi aman/terenkripsi, batas token Sanctum, CORS terikat domain aplikasi, `TRUSTED_PROXIES`).
2. **Enkripsi Token, Kode Absensi & Autentikasi Keras:** Token registrasi dan kode kehadiran sesi disimpan terenkripsi (`Crypt` / AES-256) + hash HMAC, login dibatasi percobaan gagal (*rate limiting*), Google OAuth mewajibkan `email_verified`, perubahan email/sandi meminta kata sandi saat ini + memutus token aktif (`AuthenticateSession`), serta header keamanan HTTP (`CSP`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `HSTS` pada HTTPS) aktif secara global.
3. **Validasi Server-Side & Penyimpanan Privat Terkontrol:** Batas waktu psikotest (`expires_at`), generasi matriks digit & norma Kraepelin dikunci di sisi server, berkas CV, bukti follow IG, berkas lamaran PDF 8-in-1, dan modul materi disimpan di disk privat (`local`) yang hanya disajikan lewat controller terautentikasi (`nosniff`), hak akses peran (`role:member` / `role:trainer`), serta proteksi CSRF ditegakkan penuh.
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
│   │   │   └── Trainer/                  # Dashboard, Member, Export, Training, RegistrationToken, Module, Interview
│   │   └── Middleware/
│   │       └── RoleMiddleware.php        # Proteksi rute peran 'member' dan 'trainer'
│   ├── Mail/
│   │   └── TrainingScheduleNotificationMail.php # Notifikasi email jadwal pelatihan offline/online
│   ├── Models/                           # User, MemberProfile, Training, PsikotestAttempt, PsikotestAnswer, dll.
│   └── Services/
│       ├── KraepelinScoringService.php   # Evaluasi & norma resmi Kraepelin server-side
│       ├── MatematikaDasarBank.php       # Bank 40 soal & evaluasi Matematika Dasar
│       ├── MemberDirectoryFilter.php     # Filter multi-kriteria daftar member & export
│       ├── SimplePdfExporter.php         # Generator PDF A4 landscape & template grafik Kraepelin
│       └── SimpleXlsxExporter.php        # Generator file Excel (.xlsx) multi-sheet & CSV aman formula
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
