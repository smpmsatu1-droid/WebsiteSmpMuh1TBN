<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Galeri - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Galeri foto dan video kegiatan ' . ($profil['nama_sekolah'] ?? '');

$foto_list  = $pdo->query("SELECT * FROM galeri WHERE tipe='foto' ORDER BY id_galeri DESC")->fetchAll();
$video_list = $pdo->query("SELECT * FROM galeri WHERE tipe='video' ORDER BY id_galeri DESC")->fetchAll();
$kategori_list = $pdo->query("SELECT DISTINCT kategori FROM galeri WHERE kategori IS NOT NULL AND kategori != ''")->fetchAll(PDO::FETCH_COLUMN);

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Galeri Sekolah</h1>
        <?= breadcrumb('Galeri') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <ul class="nav nav-pills justify-content-center mb-4" id="galeriTab" role="tablist" data-aos="fade-up">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabFoto">Foto</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabVideo">Video</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabFoto">
                <div class="galeri-filter text-center mb-4">
                    <button class="btn btn-success" data-filter="all">Semua</button>
                    <?php foreach ($kategori_list as $k): ?>
                    <button class="btn btn-outline-success" data-filter="<?= clean($k) ?>"><?= clean($k) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="row g-3">
                    <?php if (count($foto_list) === 0): ?><p class="text-center text-muted">Belum ada foto.</p><?php endif; ?>
                    <?php foreach ($foto_list as $i => $f): ?>
                    <div class="col-6 col-md-4" data-aos="zoom-in" data-aos-delay="<?= ($i%6)*80 ?>">
                        <div class="galeri-item" data-category="<?= clean($f['kategori']) ?>" data-bs-toggle="modal" data-bs-target="#modalFoto<?= $f['id_galeri'] ?>">
                            <img src="../assets/uploads/galeri/<?= clean($f['file']) ?>" alt="<?= clean($f['judul']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                            <div class="overlay"><?= clean($f['judul']) ?></div>
                        </div>
                    </div>
                    <!-- Modal Lightbox -->
                    <div class="modal fade" id="modalFoto<?= $f['id_galeri'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header border-0"><h5 class="modal-title"><?= clean($f['judul']) ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <img src="../assets/uploads/galeri/<?= clean($f['file']) ?>" class="img-fluid" alt="<?= clean($f['judul']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="tabVideo">
                <div class="row g-4">
                    <?php if (count($video_list) === 0): ?><p class="text-center text-muted">Belum ada video.</p><?php endif; ?>
                    <?php foreach ($video_list as $v): ?>
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow">
                            <iframe src="<?= clean($v['url_video']) ?>" title="<?= clean($v['judul']) ?>" allowfullscreen></iframe>
                        </div>
                        <h6 class="mt-2 fw-semibold"><?= clean($v['judul']) ?></h6>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
