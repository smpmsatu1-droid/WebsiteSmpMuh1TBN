<?php
/**
 * File: includes/navbar.php
 * Navbar sticky untuk seluruh halaman publik.
 * Membutuhkan variabel $profil (array data profil sekolah) jika tersedia.
 */
$profil = $profil ?? [];
$nama_sekolah_singkat = 'SMP Muhammadiyah 1';
?>
<nav class="navbar navbar-expand-lg navbar-sekolah fixed-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-sekolah" href="<?= BASE_URL ?>/index.php">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            <span class="brand-text">
                <strong><?= clean($nama_sekolah_singkat) ?></strong>
                <span>TUBAN</span>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pages/profil.php">Profil</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Akademik</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/guru.php">Data Guru</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/tendik.php">Tenaga Kependidikan</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/ekstrakurikuler.php">Ekstrakurikuler</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/prestasi.php">Prestasi</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/pages/agenda.php">Agenda Sekolah</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pages/berita.php">Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pages/galeri.php">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pages/download.php">Download</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pages/kontak.php">Kontak</a></li>
                <li class="nav-item"><a class="nav-link btn-daftar-nav" href="<?= BASE_URL ?>/pages/ppdb.php">Daftar Sekarang</a></li>
                <li class="nav-item"><button id="darkModeToggle" title="Mode Gelap/Terang"><i class="fa-solid fa-moon"></i></button></li>
            </ul>
        </div>
    </div>
</nav>
