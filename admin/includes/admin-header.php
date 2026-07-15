<?php
/**
 * File: admin/includes/admin-header.php
 * Head HTML + sidebar + topbar untuk seluruh halaman admin.
 * Wajib dipanggil setelah require_admin_login() dan setelah $page_title di-set.
 */
$page_title = $page_title ?? 'Dashboard';
$current_file = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($page_title) ?> - Admin Panel</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="../assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">
    <!-- ============ SIDEBAR ============ -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="../assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            <div>
                <strong>Admin Panel</strong>
                <small>SMP Muh 1 Tuban</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="<?= $current_file=='dashboard.php'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="profil.php" class="<?= $current_file=='profil.php'?'active':'' ?>"><i class="fa-solid fa-school"></i> Kelola Profil</a>
            <a href="slider.php" class="<?= $current_file=='slider.php'?'active':'' ?>"><i class="fa-solid fa-images"></i> Kelola Slider</a>
            <a href="berita.php" class="<?= in_array($current_file,['berita.php'])?'active':'' ?>"><i class="fa-solid fa-newspaper"></i> Kelola Berita</a>
            <a href="agenda.php" class="<?= $current_file=='agenda.php'?'active':'' ?>"><i class="fa-solid fa-calendar-days"></i> Kelola Agenda</a>
            <a href="guru.php" class="<?= $current_file=='guru.php'?'active':'' ?>"><i class="fa-solid fa-chalkboard-user"></i> Kelola Guru & Tendik</a>
            <a href="siswa.php" class="<?= $current_file=='siswa.php'?'active':'' ?>"><i class="fa-solid fa-user-graduate"></i> Kelola Siswa</a>
            <a href="prestasi.php" class="<?= $current_file=='prestasi.php'?'active':'' ?>"><i class="fa-solid fa-trophy"></i> Kelola Prestasi</a>
            <a href="ekstrakurikuler.php" class="<?= $current_file=='ekstrakurikuler.php'?'active':'' ?>"><i class="fa-solid fa-people-group"></i> Kelola Ekstrakurikuler</a>
            <a href="galeri.php" class="<?= $current_file=='galeri.php'?'active':'' ?>"><i class="fa-solid fa-photo-film"></i> Kelola Galeri</a>
            <a href="ppdb.php" class="<?= $current_file=='ppdb.php'?'active':'' ?>"><i class="fa-solid fa-file-signature"></i> Kelola PPDB</a>
            <a href="download.php" class="<?= $current_file=='download.php'?'active':'' ?>"><i class="fa-solid fa-download"></i> Kelola Download</a>
            <a href="kontak.php" class="<?= $current_file=='kontak.php'?'active':'' ?>"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a>
            <?php if (($_SESSION['admin_level'] ?? '') === 'superadmin'): ?>
            <a href="users.php" class="<?= $current_file=='users.php'?'active':'' ?>"><i class="fa-solid fa-user-shield"></i> Kelola User Admin</a>
            <?php endif; ?>
            <hr class="text-white-50">
            <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a>
            <a href="logout.php" onclick="return confirm('Yakin ingin keluar?');" class="text-danger-emphasis"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <!-- ============ MAIN CONTENT ============ -->
    <div class="admin-main">
        <header class="admin-topbar">
            <button id="toggleSidebar" class="btn-toggle"><i class="fa-solid fa-bars"></i></button>
            <h5 class="mb-0"><?= clean($page_title) ?></h5>
            <div class="admin-user">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= clean($_SESSION['admin_nama'] ?? 'Admin') ?></span>
            </div>
        </header>
        <main class="admin-content">
