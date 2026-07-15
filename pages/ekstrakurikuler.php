<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Ekstrakurikuler - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Daftar ekstrakurikuler ' . ($profil['nama_sekolah'] ?? '');

$ekskul_list = $pdo->query("SELECT * FROM ekstrakurikuler ORDER BY nama ASC")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Ekstrakurikuler</h1>
        <?= breadcrumb('Ekstrakurikuler') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($ekskul_list as $i => $e): ?>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i%4)*100 ?>">
                <div class="card-custom card-ekskul h-100">
                    <div class="icon-box"><i class="fa-solid <?= clean($e['icon']) ?>"></i></div>
                    <h5 class="fw-bold"><?= clean($e['nama']) ?></h5>
                    <p class="text-muted small"><?= clean($e['deskripsi']) ?></p>
                    <?php if ($e['pembina']): ?><p class="small mb-1"><i class="fa-solid fa-user-tie text-hijau"></i> Pembina: <?= clean($e['pembina']) ?></p><?php endif; ?>
                    <?php if ($e['jadwal']): ?><p class="small mb-0"><i class="fa-regular fa-clock text-hijau"></i> <?= clean($e['jadwal']) ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
