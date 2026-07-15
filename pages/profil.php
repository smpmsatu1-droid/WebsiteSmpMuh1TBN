<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Profil Sekolah - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Sejarah, visi misi, sambutan kepala sekolah, dan fasilitas ' . ($profil['nama_sekolah'] ?? '');

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Profil Sekolah</h1>
        <?= breadcrumb('Profil Sekolah') ?>
    </div>
</header>

<!-- SAMBUTAN KEPALA SEKOLAH -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 text-center" data-aos="fade-right">
                <img src="../assets/uploads/guru/<?= clean($profil['foto_kepsek'] ?: 'default.jpg') ?>" class="rounded-4 shadow w-100" style="max-width:320px; aspect-ratio:3/4; object-fit:cover;" alt="Kepala Sekolah" onerror="this.src='../assets/images/placeholder.jpg'">
                <h5 class="mt-3 mb-0 fw-bold"><?= clean($profil['nama_kepsek'] ?? '-') ?></h5>
                <p class="text-hijau fw-semibold">Kepala Sekolah</p>
            </div>
            <div class="col-lg-8" data-aos="fade-left">
                <span class="badge-label">Sambutan</span>
                <h2 class="mb-3">Sambutan Kepala Sekolah</h2>
                <p style="white-space: pre-line;"><?= nl2br(clean($profil['sambutan_kepsek'] ?? '-')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- SEJARAH -->
<section class="section-padding bg-abu-section">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Perjalanan Kami</span>
            <h2>Sejarah Singkat</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <p style="white-space: pre-line;"><?= nl2br(clean($profil['sejarah'] ?? '-')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- VISI MISI -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card-custom p-4 h-100">
                    <div class="icon-box mb-3" style="width:60px;height:60px;"><i class="fa-solid fa-eye"></i></div>
                    <h4 class="text-hijau">Visi</h4>
                    <p><?= nl2br(clean($profil['visi'] ?? '-')) ?></p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom p-4 h-100">
                    <div class="icon-box mb-3" style="width:60px;height:60px;"><i class="fa-solid fa-bullseye"></i></div>
                    <h4 class="text-hijau">Misi</h4>
                    <p style="white-space: pre-line;"><?= nl2br(clean($profil['misi'] ?? '-')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STRUKTUR ORGANISASI -->
<section class="section-padding bg-abu-section">
    <div class="container text-center">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Kepengurusan</span>
            <h2>Struktur Organisasi</h2>
            <div class="title-underline"></div>
        </div>
        <img src="../assets/uploads/guru/<?= clean($profil['struktur_organisasi'] ?: 'struktur.jpg') ?>" class="img-fluid rounded-4 shadow" alt="Struktur Organisasi" data-aos="zoom-in" onerror="this.src='../assets/images/placeholder.jpg'">
    </div>
</section>

<!-- FASILITAS & AKREDITASI -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="badge-label">Sarana & Prasarana</span>
                <h2 class="mb-3">Fasilitas Sekolah</h2>
                <ul class="list-check">
                    <?php
                    $fasilitas_list = array_filter(array_map('trim', explode("\n", $profil['fasilitas'] ?? '')));
                    if (empty($fasilitas_list)) $fasilitas_list = ['Ruang Kelas Ber-AC', 'Laboratorium Komputer', 'Laboratorium IPA', 'Perpustakaan', 'Masjid', 'Lapangan Olahraga', 'UKS'];
                    foreach ($fasilitas_list as $f): ?>
                    <li><i class="fa-solid fa-circle-check"></i> <?= clean($f) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="card-custom p-4 text-center h-100 d-flex flex-column justify-content-center">
                    <i class="fa-solid fa-award text-emas" style="font-size:3.5rem;"></i>
                    <h3 class="mt-3 mb-1">Akreditasi <?= clean($profil['akreditasi'] ?? '-') ?></h3>
                    <p class="text-muted">Terakreditasi resmi oleh Badan Akreditasi Nasional Sekolah/Madrasah (BAN-S/M)</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
