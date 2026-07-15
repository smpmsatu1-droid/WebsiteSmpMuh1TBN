-- =====================================================================
-- DATABASE: db_smpmuh1tuban
-- Website Resmi SMP Muhammadiyah 1 Tuban
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_smpmuh1tuban CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_smpmuh1tuban;

-- =====================================================================
-- TABEL: admin (User Admin / Operator)
-- =====================================================================
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    level ENUM('superadmin','admin') NOT NULL DEFAULT 'admin',
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: profil (Profil Sekolah - single row config)
-- =====================================================================
CREATE TABLE profil (
    id_profil INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(150) NOT NULL,
    npsn VARCHAR(20) DEFAULT NULL,
    motto VARCHAR(255) DEFAULT NULL,
    sejarah TEXT,
    visi TEXT,
    misi TEXT,
    sambutan_kepsek TEXT,
    nama_kepsek VARCHAR(100) DEFAULT NULL,
    foto_kepsek VARCHAR(255) DEFAULT NULL,
    struktur_organisasi VARCHAR(255) DEFAULT NULL,
    fasilitas TEXT,
    akreditasi VARCHAR(50) DEFAULT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    alamat TEXT,
    telepon VARCHAR(30) DEFAULT NULL,
    whatsapp VARCHAR(30) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    facebook VARCHAR(150) DEFAULT NULL,
    instagram VARCHAR(150) DEFAULT NULL,
    youtube VARCHAR(150) DEFAULT NULL,
    tiktok VARCHAR(150) DEFAULT NULL,
    maps_embed TEXT,
    jumlah_siswa INT DEFAULT 0,
    jumlah_guru INT DEFAULT 0,
    jumlah_prestasi INT DEFAULT 0,
    jumlah_ekskul INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: slider (Slider Beranda)
-- =====================================================================
CREATE TABLE slider (
    id_slider INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) DEFAULT NULL,
    deskripsi VARCHAR(255) DEFAULT NULL,
    gambar VARCHAR(255) NOT NULL,
    urutan INT DEFAULT 0,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: guru (Data Guru & Tenaga Kependidikan)
-- =====================================================================
CREATE TABLE guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nip VARCHAR(30) DEFAULT NULL,
    jenis ENUM('guru','tendik') NOT NULL DEFAULT 'guru',
    mapel VARCHAR(100) DEFAULT NULL,
    jabatan VARCHAR(100) DEFAULT NULL,
    pendidikan VARCHAR(150) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: siswa (Data Siswa)
-- =====================================================================
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nisn VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) DEFAULT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    tempat_lahir VARCHAR(100) DEFAULT NULL,
    tanggal_lahir DATE DEFAULT NULL,
    alamat TEXT,
    nama_orang_tua VARCHAR(100) DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','lulus','pindah') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: berita (Berita Sekolah)
-- =====================================================================
CREATE TABLE berita (
    id_berita INT AUTO_INCREMENT PRIMARY KEY,
    id_admin INT DEFAULT NULL,
    judul VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    gambar VARCHAR(255) DEFAULT NULL,
    isi TEXT NOT NULL,
    kategori VARCHAR(50) DEFAULT 'Umum',
    penulis VARCHAR(100) DEFAULT NULL,
    dilihat INT DEFAULT 0,
    status ENUM('publish','draft') NOT NULL DEFAULT 'publish',
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_berita_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: agenda (Agenda Sekolah)
-- =====================================================================
CREATE TABLE agenda (
    id_agenda INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    tempat VARCHAR(150) DEFAULT NULL,
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME DEFAULT NULL,
    status ENUM('akan_datang','berlangsung','selesai') NOT NULL DEFAULT 'akan_datang',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: galeri (Galeri Foto & Video)
-- =====================================================================
CREATE TABLE galeri (
    id_galeri INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) DEFAULT NULL,
    tipe ENUM('foto','video') NOT NULL DEFAULT 'foto',
    file VARCHAR(255) DEFAULT NULL COMMENT 'nama file untuk foto',
    url_video VARCHAR(255) DEFAULT NULL COMMENT 'link youtube untuk video',
    kategori VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: ekstrakurikuler
-- =====================================================================
CREATE TABLE ekstrakurikuler (
    id_ekskul INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    pembina VARCHAR(100) DEFAULT NULL,
    jadwal VARCHAR(150) DEFAULT NULL,
    icon VARCHAR(50) DEFAULT 'fa-star' COMMENT 'nama icon font awesome',
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: prestasi
-- =====================================================================
CREATE TABLE prestasi (
    id_prestasi INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT DEFAULT NULL,
    nama_siswa VARCHAR(100) DEFAULT NULL,
    nama_prestasi VARCHAR(200) NOT NULL,
    tingkat ENUM('sekolah','kecamatan','kabupaten','provinsi','nasional','internasional') NOT NULL DEFAULT 'kabupaten',
    peringkat VARCHAR(50) DEFAULT NULL,
    penyelenggara VARCHAR(150) DEFAULT NULL,
    tahun YEAR NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prestasi_siswa FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: ppdb (Pendaftaran Peserta Didik Baru Online)
-- =====================================================================
CREATE TABLE ppdb (
    id_ppdb INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    nisn VARCHAR(20) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(150) NOT NULL,
    nama_orang_tua VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    file_kk VARCHAR(255) DEFAULT NULL,
    file_akta VARCHAR(255) DEFAULT NULL,
    status ENUM('menunggu','diverifikasi','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
    catatan_admin TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: download (Dokumen Unduhan)
-- =====================================================================
CREATE TABLE download (
    id_download INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori ENUM('brosur','kalender','formulir','lainnya') NOT NULL DEFAULT 'lainnya',
    file VARCHAR(255) NOT NULL,
    diunduh INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL: kontak (Pesan Masuk dari Form Kontak)
-- =====================================================================
CREATE TABLE kontak (
    id_kontak INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subjek VARCHAR(150) DEFAULT NULL,
    pesan TEXT NOT NULL,
    status ENUM('belum_dibaca','sudah_dibaca') NOT NULL DEFAULT 'belum_dibaca',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- DATA AWAL (SEED)
-- =====================================================================

-- Admin default (username: admin | password: admin123)
INSERT INTO admin (nama_lengkap, username, password, email, level) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@smpmuh1tuban.sch.id', 'superadmin');
-- NOTE: hash di atas adalah hash bcrypt untuk password "admin123"

-- Profil default
INSERT INTO profil (nama_sekolah, npsn, motto, sejarah, visi, misi, sambutan_kepsek, nama_kepsek, akreditasi, alamat, telepon, whatsapp, email, jumlah_siswa, jumlah_guru, jumlah_prestasi, jumlah_ekskul) VALUES
('SMP Muhammadiyah 1 Tuban', '20500123', 'Unggul dalam Prestasi, Berakhlak Mulia',
'SMP Muhammadiyah 1 Tuban didirikan sebagai wujud kontribusi Persyarikatan Muhammadiyah dalam bidang pendidikan di Kabupaten Tuban, mencetak generasi yang unggul dalam ilmu pengetahuan dan berakhlak mulia.',
'Terwujudnya generasi muslim yang cerdas, terampil, mandiri, dan berakhlak mulia.',
'1. Menyelenggarakan pendidikan berbasis Al-Islam dan Kemuhammadiyahan.\n2. Mengembangkan potensi akademik dan non akademik peserta didik.\n3. Membentuk karakter islami peserta didik.\n4. Meningkatkan kualitas sumber daya pendidik dan tenaga kependidikan.',
'Assalamu\'alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi SMP Muhammadiyah 1 Tuban...',
'Drs. H. Ahmad Fauzi, M.Pd', 'A (Unggul)',
'Jl. KH. Mustain No. 12, Tuban, Jawa Timur 62315', '(0356) 321456', '6281234567890', 'info@smpmuh1tuban.sch.id',
620, 45, 87, 8);

-- Ekstrakurikuler default
INSERT INTO ekstrakurikuler (nama, deskripsi, icon) VALUES
('Hizbul Wathan', 'Kepanduan Muhammadiyah yang membentuk jiwa kepemimpinan dan kemandirian.', 'fa-flag'),
('Tapak Suci', 'Seni bela diri khas Muhammadiyah untuk membentuk fisik dan mental yang kuat.', 'fa-hand-fist'),
('Pramuka', 'Kegiatan kepanduan nasional untuk membentuk karakter dan keterampilan.', 'fa-campground'),
('Futsal', 'Olahraga futsal untuk mengembangkan bakat dan sportivitas siswa.', 'fa-futbol'),
('Bola Voli', 'Olahraga voli untuk melatih kerjasama tim dan kebugaran.', 'fa-volleyball'),
('PMR', 'Palang Merah Remaja, melatih kepedulian dan pertolongan pertama.', 'fa-kit-medical'),
('Drum Band', 'Seni musik marching band untuk mengasah bakat seni dan kekompakan.', 'fa-drum'),
('Tahfidz Qur\'an', 'Program menghafal Al-Qur\'an untuk membentuk generasi Qur\'ani.', 'fa-book-quran');

-- Slider default
INSERT INTO slider (judul, deskripsi, gambar, urutan, status) VALUES
('Selamat Datang di SMP Muhammadiyah 1 Tuban', 'Unggul dalam Prestasi, Berakhlak Mulia', 'slider1.jpg', 1, 'aktif'),
('Pendidikan Berkualitas Berbasis Islam', 'Mencetak generasi cerdas dan berakhlak mulia', 'slider2.jpg', 2, 'aktif'),
('Fasilitas Modern & Lengkap', 'Mendukung proses belajar mengajar yang optimal', 'slider3.jpg', 3, 'aktif');
