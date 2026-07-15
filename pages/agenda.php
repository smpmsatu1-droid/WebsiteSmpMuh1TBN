<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Agenda Sekolah - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Jadwal kegiatan dan agenda ' . ($profil['nama_sekolah'] ?? '');

$agenda_list = $pdo->query("SELECT * FROM agenda ORDER BY tanggal_mulai DESC")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';

$status_label = [
    'akan_datang' => ['Akan Datang', 'bg-warning text-dark'],
    'berlangsung' => ['Berlangsung', 'bg-success'],
    'selesai'     => ['Selesai', 'bg-secondary'],
];
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Agenda Sekolah</h1>
        <?= breadcrumb('Agenda') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <?php if (count($agenda_list) === 0): ?>
                    <p class="text-center text-muted">Belum ada agenda.</p>
                <?php endif; ?>
                <?php foreach ($agenda_list as $i => $a): $st = $status_label[$a['status']] ?? ['-', 'bg-secondary']; ?>
                <div class="card-custom p-4 mb-4 d-flex flex-md-row flex-column gap-3 align-items-md-center" data-aos="fade-up" data-aos-delay="<?= ($i%5)*80 ?>">
                    <div class="text-center flex-shrink-0" style="width:90px;">
                        <div class="bg-hijau text-white rounded-3 py-2">
                            <div class="fw-bold fs-4"><?= date('d', strtotime($a['tanggal_mulai'])) ?></div>
                            <div class="small text-uppercase"><?= date('M Y', strtotime($a['tanggal_mulai'])) ?></div>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="badge <?= $st[1] ?> mb-2"><?= $st[0] ?></span>
                        <h5 class="mb-1"><?= clean($a['judul']) ?></h5>
                        <p class="text-muted mb-1"><?= clean($a['deskripsi']) ?></p>
                        <small class="text-hijau"><i class="fa-solid fa-location-dot"></i> <?= clean($a['tempat'] ?: '-') ?> &nbsp;|&nbsp; <i class="fa-regular fa-clock"></i> <?= date('H:i', strtotime($a['tanggal_mulai'])) ?> WIB</small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
