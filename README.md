# 🚀 JobTrack - Modern Job Application Tracker & Career Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-v13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4">
  <img src="https://img.shields.io/badge/PHP-v8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Alpine.js-v3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="AlpineJS">
  <img src="https://img.shields.io/badge/Vite-v8.0-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📌 1. Tentang JobTrack

**JobTrack** adalah platform pelacak lamaran kerja (_Job Application Tracker System_) dan manajemen karir berbasis web yang dirancang dengan estetika modern **Rizzkira Design System**. Platform ini dibuat untuk membantu para pencari kerja (job seekers) mengorganisir, memantau, menganalisis, dan mengevaluasi seluruh proses lamaran pekerjaan—mulai dari pendaftaran awal, wawancara, negosiasi penawaran kerja, hingga pengarsipan dokumen penting.

### ✨ Fitur-Fitur Utama

- **📊 Dashboard Analytics**: Menampilkan statistik ringkasan lamaran kerja, tingkat respon (_response rate_), tingkat keberhasilan (_success rate_), serta ringkasan wawancara dan pengingat mendatang.
- **📋 Manajemen Lamaran & Kanban Board**: Kelola lamaran kerja dalam dua mode tampilan: **Tabel Rekapitulasi** dan **Kanban Board** _drag-and-drop_ yang didukung oleh `SortableJS` dengan update status waktu nyata.
- **🏢 Manajemen Perusahaan & Kontak HR**: Simpan profil perusahaan pelamar, lokasi, situs web, serta informasi kontak recruiter/HR.
- **📅 Kalender Wawancara & Ekspor `.ics`**: Pantau jadwal wawancara teknis, HR, maupun User dengan tampilan kalender interaktif. Mendukung ekspor format `.ics` ke Google Calendar / Apple Calendar / Microsoft Outlook.
- **🧠 Interview Prep Hub (STAR Method)**: Modul khusus untuk mempersiapkan sesi wawancara. Dilengkapi kartu strategi **STAR** (_Situation, Task, Action, Result_), catatan pertanyaan teknis, dan profil pewawancara.
- **💼 Offer Comparison Matrix & Kalkulator Gaji**: Bandingkan beberapa penawaran kerja (_job offer_) berdasarkan gaji pokok, bonus, benefit, serta fitur **Kalkulator Take-Home Pay** (estimasi gaji bersih otomatis).
- **✍️ Cover Letter Builder & HR Message Templates**: Buat surat lamaran kerja kustom secara instan dan simpan langsung ke repositori dokumen. Tersedia pula template pesan siap pakai untuk menghubungi recruiter via Email / WhatsApp.
- **📁 File Repository (Lampiran Dokumen)**: Kelola dan arsip dokumen penting seperti CV/Resume, Surat Lamaran, Portofolio, Sertifikat, dan Dokumen Pendukung lainnya.
- **🔍 Global Search (`Ctrl + K`) & Smart Detection**: Fitur pencarian instan di seluruh sistem dengan shortcut keyboard `Ctrl + K`. Dilengkapi fungsi ekstraksi/deteksi pesan dari WhatsApp dan pemindaian status lamaran.
- **📑 Minimalist Print & Export**: Cetak rekapitulasi data lamaran kerja dalam format PDF ramah cetak atau ekspor tabel.
- **🛠️ Portal Pengelola / Admin System**: Manajemen akun pengguna (User Management), toggle hak akses admin, dan konfigurasi master data/dropdown options (_Status, Platform, Tipe Pekerjaan_).
- **🌙 Royal Blue Dark Mode**: Dukungan penuh mode gelap (_Dark Mode_) dan mode terang (_Light Mode_) dengan nuansa warna aksen Royal Blue berestetika tinggi.

---

## 🛠️ 2. Teknologi yang Digunakan (Tech Stack)

### Backend

- **Framework**: [Laravel 13.x](https://laravel.com)
- **Bahasa Pemrograman**: [PHP 8.3+](https://www.php.net)
- **Autentikasi**: Laravel Breeze
- **Database ORM**: Eloquent ORM

### Frontend & UI/UX

- **Templating Engine**: Laravel Blade
- **Styling & CSS**: [Tailwind CSS v4](https://tailwindcss.com) & Rizzkira Design System
- **Interaktivitas Script**: Alpine.js v3, Vanilla JavaScript (ES6+)
- **Drag-and-Drop Kanban**: SortableJS
- **Ikonografi & Tipografi**: Lucide Icons & Google Fonts (_Plus Jakarta Sans_ / _Inter_)

### Build Tools & Environment

- **Bundler**: Vite 8.0
- **Package Manager**: Composer & NPM
- **Task Runner**: Concurrently

---

## 📋 3. Prasyarat Sistem (System Requirements)

Sebelum menginstal dan menjalankan aplikasi JobTrack, pastikan lingkungan pengembangan Anda memenuhi persyaratan berikut:

| Komponen            | Persyaratan Minimum                                                                     |
| :------------------ | :-------------------------------------------------------------------------------------- |
| **PHP**             | Versi **8.3** atau lebih baru                                                           |
| **PHP Extensions**  | `OpenSSL`, `PDO`, `Mbstring`, `Tokenizer`, `XML`, `Ctype`, `JSON`, `BCMath`, `Fileinfo` |
| **Composer**        | Versi **2.x** atau lebih baru                                                           |
| **Node.js**         | Versi **18.x** atau lebih baru                                                          |
| **NPM**             | Versi **9.x** atau lebih baru                                                           |
| **Database Server** | MySQL **8.0+**, MariaDB **10.4+**, atau SQLite                                          |
| **Web Server**      | Nginx, Apache, atau Laragon / XAMPP (Local Environment)                                 |

---

## ⚙️ 4. Panduan Instalasi & Pengaturan (Setup Guide)

Ikuti langkah-langkah di bawah ini untuk memasang JobTrack di lingkungan lokal Anda:

### Langkah 1: Clone atau Tempatkan Folder Repository

```bash
git clone https://github.com/username/JobTrack.git
cd JobTrack
```

### Langkah 2: Salin File Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

### Langkah 3: Konfigurasi Database di File `.env`

Buka file `.env` dan atur koneksi database sesuai dengan konfigurasi lokal Anda (misalnya menggunakan Laragon/MySQL):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobtrack
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4: Install Dependensi PHP & Node.js

Jalankan perintah berikut untuk mengunduh semua package dependency:

```bash
# Install PHP packages via Composer
composer install

# Install JavaScript packages via NPM
npm install
```

### Langkah 5: Generate Application Key

Buat kunci enkripsi aplikasi Laravel:

```bash
php artisan key:generate
```

### Langkah 6: Jalankan Migrasi Database & Seeder

Buat struktur tabel database dan isi data awal (Master Options & Admin default):

```bash
php artisan migrate --seed
```

### Langkah 7: Buat Tautan Simbolik Storage

Agar berkas lampiran (CV, sertifikat, portofolio) dapat diakses melalui web:

```bash
php artisan storage:link
```

### Langkah 8: Menjalankan Server Pengembangan

**Cara A (Menggunakan Concurrently - Direkomendasikan):**

```bash
npm run dev
```

_(Perintah ini akan menjalankan server PHP, Vite asset bundling, queue listener, dan pail log secara bersamaan)._

**Cara B (Manual Terpisah):**
Buka dua terminal terpisah:

- Terminal 1 (Laravel Development Server):
    ```bash
    php artisan serve
    ```
- Terminal 2 (Vite Compiler Asset):
    ```bash
    npm run dev
    ```

Buka peramban (browser) dan akses alamat: `http://127.0.0.1:8000` (atau `http://jobtrack-push.test` jika menggunakan Laragon).

---

## 📖 5. Panduan Penggunaan & Pengaturan Fitur

### 👤 Akses & Pendaftaran Pengguna

1. Akses halaman utama, tekan menu **Register** untuk membuat akun pencari kerja baru.
2. Masukkan nama, email, dan kata sandi. Setelah berhasil, Anda akan langsung diarahkan ke **Dashboard**.

### 💼 Mengelola Lamaran Kerja

1. Buka menu **Lamaran Kerja** di sidebar.
2. Klik tombol **Tambah Lamaran** untuk mencatat lamaran baru. Isi posisi, nama perusahaan, tanggal melamar, tipe pekerjaan, kisaran gaji, dan status.
3. Anda dapat beralih ke tampilan **Kanban Board** untuk menggeser kartu lamaran antar status (_Melamar_, _Wawancara_, _Penawaran_, _Diterima_, _Ditolak_).

### 📅 Menjadwalkan Wawancara

1. Buka menu **Wawancara & Kalender**.
2. Tambahkan jadwal wawancara baru yang terhubung dengan lamaran kerja Anda.
3. Klik tombol **Unduh .ics** pada kartu wawancara untuk memasukkan jadwal tersebut langsung ke peranti kalender pribadi Anda (Google Calendar/Outlook).

### 🧠 Mempersiapkan Wawancara (Interview Prep Hub)

1. Buka menu **Persiapan Wawancara**.
2. Masukkan daftar pertanyaan teknis/perilaku yang diperkirakan akan muncul.
3. Manfaatkan skema **STAR** (_Situation, Task, Action, Result_) untuk menyusun cerita pengalaman kerja secara terstruktur dan percaya diri.

### 💵 Membandingkan Penawaran & Kalkulator Gaji

1. Buka menu **Penawaran Kerja (Offer Matrix)**.
2. Masukkan rincian penawaran kerja dari beberapa perusahaan.
3. Gunakan fitur **Kalkulator Take-Home Pay** untuk menghitung estimasi gaji bersih yang akan diterima setelah potongan pajak dan iuran.

### ✍️ Cover Letter Builder & Repositori Berkas

1. Akses menu **Cover Letter Builder** untuk menyusun surat lamaran berdasarkan posisi dan nama perusahaan target.
2. Simpan surat lamaran yang dihasilkan secara otomatis ke menu **Lampiran Berkas** agar dapat diunduh sewaktu-waktu.

### 🔑 Pengaturan & Fitur Admin (`/admin`)

- Pengguna dengan peran **Admin** dapat mengakses portal admin di `/admin` melalui tautan khusus di sidebar bottom navigation.
- **Kelola Pengguna**: Melihat daftar seluruh pengguna terdaftar, mengubah informasi pengguna, mempromosikan/mencabut status admin (_Toggle Admin_).
- **Master Options**: Menambah, mengedit, menghapus, atau mengatur urutan (_re-order_) opsi dropdown seperti Status Lamaran, Platform (LinkedIn, JobStreet, Glints), Tipe Pekerjaan (Full-time, Remote, Hybrid), dan Kategori Berkas.

### ⌨️ Pintasan Keyboard (Keyboard Shortcut)

- Tekan `Ctrl + K` (atau `Cmd + K` pada macOS) dari halaman mana saja untuk membuka jendela **Pencarian Global Instan**.

---

## 📄 6. Struktur Direktori Proyek

```
JobTrack/
├── app/
│   ├── Http/Controllers/     # Controller logika bisnis (Lamaran, Perusahaan, Admin, dll.)
│   ├── Models/               # Model Eloquent (JobApplication, Company, Interview, dsb.)
│   └── Providers/
├── config/                   # Berkas konfigurasi Laravel
├── database/
│   ├── factories/            # Factory data pengujian
│   ├── migrations/           # Migrasi struktur database
│   └── seeders/              # Seeder data awal & Master options
├── public/                   # Public assets & entry point index.php
├── resources/
│   ├── css/                  # Styling Tailwind CSS & Rizzkira Design System
│   ├── js/                   # Script AlpineJS & SortableJS integration
│   └── views/                # Tampilan Blade (Dashboard, Applications, Admin, layouts)
├── routes/
│   ├── web.php               # Rute aplikasi & portal admin
│   └── auth.php              # Rute autentikasi Laravel Breeze
└── storage/                  # Berkas unggahan pengguna & logs
```

---

## 👨‍💻 7. Kredit & Hak Cipta (Author & Credits)

Aplikasi **JobTrack** diciptakan, dirancang, dan dikembangkan secara penuh oleh:

- **Pengembang Utama / Author**: **Andhika Rizky Mahardika**
- **Sistem Desain UI/UX**: Rizzkira Design System (Royal Blue Modern Aesthetics)
- **Lisensi**: Software ini dilindungi di bawah lisensi **MIT License**.

> **Catatan Perlindungan Kredit**: Sesuai ketentuan pengembangan aplikasi ini, kredit nama **Andhika Rizky Mahardika** pada footer aplikasi dan dokumentasi bersifat mutlak dan tidak boleh dihapus atau disamarkan.

---

<p align="center">
  Dibuat oleh <b>Andhika Rizky Mahardika</b> — © 2026 JobTrack. All Rights Reserved.
</p>
