# Website Resmi SMP Muhammadiyah 1 Tuban

Website sekolah lengkap dengan panel admin, dibangun menggunakan **PHP 8 Native**, **MySQL**, **Bootstrap 5**, dan **Font Awesome** — tanpa framework backend (native PHP + PDO).

---

## 1. STRUKTUR FOLDER

```
smpmuh1tuban/
├── admin/                     # Panel admin
│   ├── includes/               # Layout sidebar/topbar admin
│   ├── dashboard.php
│   ├── login.php / logout.php
│   ├── profil.php              # Kelola profil sekolah
│   ├── slider.php               # Kelola slider beranda
│   ├── berita.php               # Kelola berita (CRUD + modal)
│   ├── agenda.php               # Kelola agenda
│   ├── guru.php                 # Kelola guru & tendik
│   ├── siswa.php                # Kelola data siswa
│   ├── prestasi.php             # Kelola prestasi
│   ├── ekstrakurikuler.php      # Kelola ekstrakurikuler
│   ├── galeri.php               # Kelola galeri foto/video
│   ├── ppdb.php                  # Verifikasi pendaftar PPDB
│   ├── download.php             # Kelola file unduhan
│   ├── kontak.php               # Pesan masuk dari pengunjung
│   └── users.php                 # Kelola user admin (superadmin only)
├── assets/
│   ├── css/style.css            # Style utama website publik
│   ├── css/admin.css            # Style panel admin
│   ├── js/main.js               # Interaksi front-end (dark mode, AOS, dsb)
│   ├── images/                  # Logo, favicon, gambar statis
│   └── uploads/                 # File upload (berita, guru, siswa, galeri, ppdb, slider, download)
├── config/
│   ├── database.php             # Koneksi PDO ke MySQL
│   └── security.php             # CSRF token, session, sanitasi, helper login
├── database/
│   └── schema.sql               # Skema database lengkap + data awal
├── includes/
│   ├── header.php               # <head> + meta SEO + loading screen
│   ├── navbar.php                # Navbar sticky
│   ├── footer.php                # Footer + back-to-top + WA float
│   └── functions.php            # Fungsi umum (format tanggal, upload, dsb)
├── pages/                        # Seluruh halaman publik (profil, berita, ppdb, dst)
├── index.php                     # Halaman Beranda
├── robots.txt
├── sitemap.xml
└── .htaccess
```

---

## 2. CARA INSTALASI DI XAMPP / LARAGON

### Langkah 1 — Salin Project
Salin folder `smpmuh1tuban` ke dalam:
- **XAMPP**: `C:\xampp\htdocs\smpmuh1tuban`
- **Laragon**: `C:\laragon\www\smpmuh1tuban`

### Langkah 2 — Jalankan Apache & MySQL
Buka XAMPP Control Panel / Laragon, lalu **Start** service **Apache** dan **MySQL**.

### Langkah 3 — Buat Database
1. Buka `http://localhost/phpmyadmin`
2. Klik **New**, atau langsung import — database `db_smpmuh1tuban` akan otomatis dibuat oleh script SQL.
3. Klik tab **Import** → pilih file `database/schema.sql` → klik **Go**.
   Atau via terminal:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

### Langkah 4 — Konfigurasi Koneksi Database
Buka `config/database.php`, sesuaikan bila perlu (default XAMPP biasanya sudah cocok):
```php
$DB_HOST = 'localhost';
$DB_NAME = 'db_smpmuh1tuban';
$DB_USER = 'root';
$DB_PASS = '';   // isi jika MySQL Anda menggunakan password
```

### Langkah 5 — Berikan Permission Folder Upload
Pastikan folder `assets/uploads/` (dan semua subfoldernya) dapat ditulis oleh web server (chmod 755/775 di Linux; di Windows/XAMPP biasanya otomatis bisa).

### Langkah 6 — Akses Website
Buka browser:
```
http://localhost/smpmuh1tuban/index.php
```

---

## 3. CARA LOGIN ADMIN

```
URL       : http://localhost/smpmuh1tuban/admin/login.php
Username  : admin
Password  : admin123
```

**⚠️ PENTING:** Setelah instalasi, segera ganti password default melalui menu **Kelola User Admin** demi keamanan.

---

## 4. FITUR KEAMANAN YANG DITERAPKAN

| Fitur | Implementasi |
|---|---|
| SQL Injection | PDO Prepared Statement di seluruh query |
| XSS | Fungsi `clean()` (htmlspecialchars) pada seluruh output |
| CSRF | Token unik per-session, wajib pada semua form POST |
| Password | `password_hash()` (bcrypt) & `password_verify()` |
| Session | httponly cookie, `session_regenerate_id()` saat login |
| Upload File | Validasi ekstensi, validasi MIME asli gambar, ukuran maksimum, nama file di-random |
| Brute Force | Pembatasan 5x percobaan login per 60 detik |
| Folder Upload | `.htaccess` mencegah eksekusi file PHP di folder uploads |
| Akses Folder Sensitif | `.htaccess` deny-all pada `config/`, `includes/`, `database/` |

---

## 5. CATATAN PENGEMBANGAN

- Seluruh halaman publik menggunakan **Bootstrap 5 + Font Awesome 6 (CDN)** dan **AOS** untuk animasi scroll.
- Dark Mode tersimpan di `localStorage` browser pengunjung.
- Search & pagination tersedia pada halaman **Berita**.
- PPDB Online berupa form 3-langkah (data siswa → data orang tua → upload berkas) dengan validasi client-side & server-side.
- Nomor pendaftaran PPDB dibuat otomatis: `PPDB-<tahun>-<kode acak>`.
- Struktur `admin/*.php` mengikuti pola CRUD konsisten (list tabel + modal tambah/edit + hapus via `?hapus=id`), sehingga mudah dikembangkan/ditambah modul baru dengan pola yang sama.
- Ganti gambar placeholder di `assets/images/` (logo.png, favicon.png, hero-bg.jpg, dsb.) dengan aset resmi sekolah untuk hasil produksi.

Selamat menggunakan! 🎓
