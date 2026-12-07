# 💡 RuangInovasi

**RuangInovasi** adalah platform web berbagi ide dan kolaborasi. Pengguna dapat mengunggah ide, mendapat umpan balik dari komunitas, menemukan rekan kolaborasi, sementara Admin menjaga kualitas konten lewat moderasi.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📑 Daftar Isi

- [Fitur](#-fitur)
- [Peran Pengguna](#-peran-pengguna)
- [Teknologi](#-teknologi)
- [Instalasi](#-instalasi)
- [Akun Awal](#-akun-awal)
- [Struktur Proyek](#-struktur-proyek)
- [Struktur Database](#-struktur-database)
- [Daftar Modul](#-daftar-modul)
- [Pengujian](#-pengujian)
- [Masalah Umum](#-masalah-umum)
- [Lisensi](#-lisensi)

---

## ✨ Fitur

### Untuk Semua Pengunjung
- 🏠 **Beranda** berisi daftar ide yang sudah dipublikasikan
- 🔍 **Pencarian** ide dan **filter berdasarkan kategori**
- 📄 **Halaman detail ide** (gambar, deskripsi, tag, komentar)

### Untuk Member
- 🔐 Registrasi, login, dan logout
- 📊 **Dasbor** statistik ide milik sendiri (jumlah ide, suka, komentar, dll.)
- 📝 **Unggah ide**: judul, deskripsi, kategori, tag, dan gambar (upload file JPG/PNG/WebP maks. 2 MB atau URL gambar)
- ✏️ Edit dan hapus ide sendiri (ide yang diedit kembali berstatus *pending* untuk dimoderasi ulang)
- ❤️ **Suka** ide
- 🔖 **Bookmark** ide ke halaman **Koleksi**
- 💬 **Komentar** dan balasan berantai
- 👥 **Ikuti** kreator
- 🤝 **Kolaborasi**: ajukan permintaan bergabung ke ide, lalu terima atau tolak permintaan yang masuk
- 🚩 **Laporkan** ide yang melanggar
- 🔔 **Notifikasi** (persetujuan/penolakan ide, kolaborasi, dll.) dengan penanda belum dibaca
- 👤 **Profil**: ubah data diri, foto, dan kata sandi

### Untuk Admin
- 📈 **Dasbor admin** berisi statistik platform
- ✅ **Moderasi ide**: setujui atau tolak (disertai alasan penolakan)
- 🗂️ **Manajemen kategori** (tambah, edit, hapus; kategori yang masih dipakai tidak bisa dihapus)
- 🚨 **Tinjau laporan**: tandai *terbukti* atau *abaikan*
- 🧑‍🤝‍🧑 **Kelola pengguna**: aktifkan / nonaktifkan akun Member (akun nonaktif ditolak saat login)
- 🗑️ **Moderasi komentar**: hapus komentar beserta balasannya

### Keamanan & Kualitas
- Hak akses berbasis peran lewat middleware `CekRole` dan `PastikanAkunAktif`
- Otorisasi ide lewat `IdeaPolicy`
- Validasi input terpusat di *Form Request*
- Slug ide unik untuk URL yang ramah SEO
- Halaman error kustom (403, 404, 413, 419, 500)

---

## 👥 Peran Pengguna

| Peran | Kemampuan utama |
|---|---|
| **Tamu** | Melihat beranda, mencari/memfilter, membaca detail ide, registrasi & login |
| **Member** | Unggah & kelola ide, suka, bookmark, komentar, ikuti, kolaborasi, lapor, notifikasi, profil |
| **Admin** | Moderasi ide, kelola kategori, laporan, pengguna, dan komentar |

### Alur Status
| Entitas | Status |
|---|---|
| Ide | `pending` → `published` / `rejected` |
| Kolaborasi | `pending` → `accepted` / `rejected` |
| Laporan | `pending` → `resolved` / `dismissed` |

---

## 🛠️ Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL / MariaDB (SQLite untuk pengujian) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons (via CDN) |
| Build tool | Vite 7, Tailwind CSS 4 (bawaan skeleton Laravel) |
| Testing | PHPUnit 12 |

---

## 🚀 Instalasi

### Prasyarat
- PHP **8.3** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` (`pdo_sqlite` untuk pengujian)
- [Composer](https://getcomposer.org/)
- MySQL / MariaDB (misalnya lewat XAMPP) dan phpMyAdmin
- Koneksi internet saat membuka halaman (Bootstrap, ikon, dan font dimuat dari CDN)

### Langkah-langkah

```bash
# 1. Clone repositori
git clone https://github.com/<username>/ruanginovasi.git
cd ruanginovasi

# 2. Pasang dependensi
composer install

# 3. Salin file environment dan buat app key
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `ruanginovasi` (collation `utf8mb4_unicode_ci`), lalu sesuaikan `.env`:

```env
APP_NAME=RuangInovasi
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruanginovasi
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Lanjutkan:

```bash
# 4. Migrasi tabel + akun admin awal
php artisan config:clear
php artisan migrate --seed

# 5. Tautkan storage agar gambar tampil
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000** 🎉

> 💡 Setelah login sebagai Admin, **buat minimal satu kategori** terlebih dahulu agar Member bisa mengunggah ide.

---

## 🔑 Akun Awal

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@ruanginovasi.test` | `Admin12345` |

> ⚠️ Akun ini **hanya untuk pengembangan lokal**. Segera ganti kata sandi lewat halaman profil, dan jangan gunakan kredensial ini di produksi.

Member mendaftar sendiri lewat halaman registrasi.

---

## 📁 Struktur Proyek

```
ruanginovasi/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Logika per modul (Idea, Moderasi, Kolaborasi, dst.)
│   │   ├── Middleware/     # CekRole, PastikanAkunAktif
│   │   └── Requests/       # Validasi form
│   ├── Models/             # User, Idea, Category, Tag, Comment, Like, Bookmark,
│   │                       # Collaboration, Report, Notification
│   ├── Policies/           # IdeaPolicy
│   └── Support/            # Slug helper
├── database/
│   ├── migrations/         # Skema 12 tabel
│   └── seeders/            # DatabaseSeeder (akun admin awal)
├── public/css/app.css      # Gaya kustom
├── resources/views/        # Blade: layouts, components, admin, ide, member, dll.
├── routes/web.php          # Seluruh route aplikasi
└── tests/Feature/          # Tes fitur
```

---

## 🗄️ Struktur Database

Tabel utama: `users`, `categories`, `ideas`, `comments`, `likes`, `bookmarks`, `tags`, `idea_tags`, `follows`, `notifications`, `collaborations`, `reports`.

---

## 📚 Daftar Modul

| Modul | Aktor | Fungsi | Controller |
|---|---|---|---|
| Autentikasi | Tamu, semua | Registrasi, login, logout, tolak akun nonaktif | `AuthController` |
| Beranda | Semua | Daftar ide published, cari, filter kategori | `BerandaController` |
| Dasbor | Member, Admin | Statistik ide / platform | `DashboardController`, `AdminDashboardController` |
| Ide | Member | Unggah, detail, edit, hapus | `IdeaController` |
| Kategori | Admin | Tambah, edit, hapus | `CategoryController` |
| Moderasi | Admin | Setujui / tolak ide pending | `ModerasiController` |
| Notifikasi | Member, Admin | Daftar & tandai dibaca | `NotifikasiController` |
| Interaksi | Member | Suka, bookmark, komentar, follow | `InteraksiController`, `KoleksiController` |
| Kolaborasi | Member | Ajukan, terima, tolak | `KolaborasiController` |
| Laporan | Member, Admin | Laporkan ide; terbukti / abaikan | `LaporanController`, `AdminLaporanController` |
| Profil | Member, Admin | Data diri, foto, kata sandi | `ProfilController` |
| Akun pengguna | Admin | Aktifkan / nonaktifkan Member | `PenggunaController` |
| Komentar | Admin | Hapus komentar beserta balasan | `AdminKomentarController` |

---

## 🧪 Pengujian

```bash
php artisan test
```

Menggunakan SQLite in-memory (lihat `phpunit.xml`). Cakupan: autentikasi, hak akses, ide, dan kategori.

---

## 🩹 Masalah Umum

| Gejala | Solusi |
|---|---|
| `could not find driver` | Aktifkan `pdo_mysql` / `pdo_sqlite` di `php.ini` |
| Gambar tidak tampil | Jalankan `php artisan storage:link` |
| Beranda kosong | Belum ada ide berstatus *published*: unggah ide sebagai Member, lalu setujui lewat Admin → Moderasi |
| `Table ... already exists` | Hanya jika data boleh hilang: `php artisan migrate:fresh --seed` |
| Tampilan berantakan / tanpa ikon | Pastikan terhubung internet (aset dari CDN) |
| Perubahan konfigurasi tidak terbaca | `php artisan config:clear` dan `php artisan view:clear` |

---

## 🤝 Kontribusi

Pull request dan saran sangat diterima. Silakan buka *issue* terlebih dahulu untuk perubahan besar.

## 📄 Lisensi

Proyek ini dirilis di bawah [lisensi MIT](https://opensource.org/licenses/MIT).
