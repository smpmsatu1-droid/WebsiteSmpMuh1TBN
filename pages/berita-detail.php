<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM berita WHERE slug = :slug AND status='publish' LIMIT 1");
$stmt->execute(['slug' => $slug]);
$berita = $stmt->fetch();

if (!$berita) {
    http_response_code(404);
    $page_title = 'Berita Tidak Ditemukan';
    require_once '../includes/header.php';
    require_once '../includes/navbar.php';
    echo '<div class="section-padding container text-center"><h2>404</h2><p>Berita tidak ditemukan.</p><a href="berita.php" class="btn btn-emas">Kembali ke Berita</a></div>';
    require_once '../includes/footer.php';
    exit;
}

// Tambah jumlah dilihat (prepared statement, aman)
$update = $pdo->prepare("UPDATE berita SET dilihat = dilihat + 1 WHERE id_berita = :id");
$update->execute(['id' => $berita['id_berita']]);

$page_title = $berita['judul'] . ' - ' . ($profil['nama_sekolah'] ?? '');
$page_description = excerpt($berita['isi'], 150);
$page_image = BASE_URL . '/assets/uploads/berita/' . ($berita['gambar'] ?: 'default.jpg');

// Berita terkait
$related = $pdo->prepare("SELECT * FROM berita WHERE status='publish' AND id_berita != :id ORDER BY tanggal DESC LIMIT 3");
$related->execute(['id' => $berita['id_berita']]);
$related = $related->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up"><?= clean($berita['judul']) ?></h1>
        <?= breadcrumb($berita['judul']) ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <img src="../assets/uploads/berita/<?= clean($berita['gambar'] ?: 'default.jpg') ?>" class="img-fluid rounded-4 shadow mb-4 w-100" style="max-height:450px; object-fit:cover;" alt="<?= clean($berita['judul']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                <div class="d-flex flex-wrap gap-3 mb-4 text-muted">
                    <span><i class="fa-regular fa-calendar text-hijau"></i> <?= format_tanggal($berita['tanggal']) ?></span>
                    <span><i class="fa-regular fa-user text-hijau"></i> <?= clean($berita['penulis']) ?></span>
                    <span><i class="fa-regular fa-eye text-hijau"></i> <?= (int)$berita['dilihat'] ?> dilihat</span>
                    <span class="badge-kategori"><?= clean($berita['kategori']) ?></span>
                </div>
                <div class="content" style="line-height: 1.9; font-size: 16px;">
                    <?= nl2br(clean($berita['isi'])) ?>
                </div>
            </div>
        </div>

        <?php if (count($related) > 0): ?>
        <div class="section-title mt-5" data-aos="fade-up">
            <h2>Berita Lainnya</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($related as $r): ?>
            <div class="col-md-4" data-aos="fade-up">
                <div class="card-custom card-berita">
                    <img src="../assets/uploads/berita/<?= clean($r['gambar'] ?: 'default.jpg') ?>" alt="<?= clean($r['judul']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                    <div class="body">
                        <div class="meta"><i class="fa-regular fa-calendar"></i> <?= format_tanggal($r['tanggal']) ?></div>
                        <h5><a href="berita-detail.php?slug=<?= urlencode($r['slug']) ?>"><?= clean($r['judul']) ?></a></h5>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
