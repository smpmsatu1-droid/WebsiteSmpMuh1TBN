<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Data Guru - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Daftar guru pengajar di ' . ($profil['nama_sekolah'] ?? '');

$guru_list = $pdo->prepare("SELECT * FROM guru WHERE jenis='guru' AND status='aktif' ORDER BY nama ASC");
$guru_list->execute();
$guru_list = $guru_list->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Data Guru</h1>
        <?= breadcrumb('Data Guru') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Tenaga Pendidik</span>
            <h2>Guru & Pengajar Profesional</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php if (count($guru_list) === 0): ?>
                <p class="text-center text-muted">Data guru belum tersedia.</p>
            <?php endif; ?>
            <?php foreach ($guru_list as $i => $g): ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i%4)*100 ?>">
                <div class="card-custom card-guru">
                    <div class="foto-wrap">
                        <img src="../assets/uploads/guru/<?= clean($g['foto'] ?: 'default.jpg') ?>" alt="<?= clean($g['nama']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                    </div>
                    <h5><?= clean($g['nama']) ?></h5>
                    <div class="mapel"><?= clean($g['mapel'] ?: '-') ?></div>
                    <div class="pendidikan"><i class="fa-solid fa-graduation-cap"></i> <?= clean($g['pendidikan'] ?: '-') ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
