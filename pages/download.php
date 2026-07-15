<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Download - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Unduh brosur, kalender akademik, dan formulir ' . ($profil['nama_sekolah'] ?? '');

$download_list = $pdo->query("SELECT * FROM download ORDER BY created_at DESC")->fetchAll();
$kategori_icon = ['brosur' => 'fa-book-open', 'kalender' => 'fa-calendar-days', 'formulir' => 'fa-file-lines', 'lainnya' => 'fa-file'];
$kategori_label = ['brosur' => 'Brosur', 'kalender' => 'Kalender Akademik', 'formulir' => 'Formulir', 'lainnya' => 'Lainnya'];

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Pusat Unduhan</h1>
        <?= breadcrumb('Download') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php if (count($download_list) === 0): ?><p class="text-center text-muted">Belum ada file unduhan.</p><?php endif; ?>
            <?php foreach ($download_list as $i => $d): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i%3)*100 ?>">
                <div class="card-custom p-4 d-flex flex-row align-items-center gap-3">
                    <div class="icon-box flex-shrink-0" style="width:60px;height:60px;"><i class="fa-solid <?= $kategori_icon[$d['kategori']] ?? 'fa-file' ?>"></i></div>
                    <div class="flex-grow-1">
                        <span class="badge-kategori mb-1 d-inline-block"><?= $kategori_label[$d['kategori']] ?? '-' ?></span>
                        <h6 class="fw-bold mb-2"><?= clean($d['judul']) ?></h6>
                        <a href="../assets/uploads/download/<?= clean($d['file']) ?>" class="btn btn-sm btn-outline-success rounded-pill" download><i class="fa-solid fa-download"></i> Unduh File</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
