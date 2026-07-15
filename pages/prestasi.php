<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Prestasi - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Daftar prestasi siswa dan sekolah ' . ($profil['nama_sekolah'] ?? '');

$prestasi_list = $pdo->query("SELECT * FROM prestasi ORDER BY tahun DESC, id_prestasi DESC")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';

$tingkat_label = [
    'sekolah' => 'Sekolah', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten',
    'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional',
];
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Prestasi</h1>
        <?= breadcrumb('Prestasi') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php if (count($prestasi_list) === 0): ?><p class="text-center text-muted">Belum ada data prestasi.</p><?php endif; ?>
            <?php foreach ($prestasi_list as $i => $p): ?>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i%4)*80 ?>">
                <div class="card-custom card-prestasi">
                    <div class="icon-medali"><i class="fa-solid fa-medal"></i></div>
                    <div>
                        <span class="badge-tingkat"><?= $tingkat_label[$p['tingkat']] ?? '-' ?> <?= $p['peringkat'] ? '- ' . clean($p['peringkat']) : '' ?></span>
                        <h6 class="fw-bold mt-2 mb-1"><?= clean($p['nama_prestasi']) ?></h6>
                        <p class="small text-muted mb-1"><?= clean($p['nama_siswa'] ?: '-') ?> &middot; <?= clean($p['penyelenggara'] ?: '-') ?></p>
                        <small class="text-hijau fw-semibold">Tahun <?= clean($p['tahun']) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
