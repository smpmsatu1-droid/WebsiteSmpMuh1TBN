<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Berita Sekolah - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Kumpulan berita dan kegiatan terbaru ' . ($profil['nama_sekolah'] ?? '');

/* ===== SEARCH ===== */
$keyword = trim($_GET['q'] ?? '');

/* ===== PAGINATION ===== */
$per_halaman = 6;
$halaman = max(1, (int)($_GET['halaman'] ?? 1));
$offset = ($halaman - 1) * $per_halaman;

if ($keyword !== '') {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM berita WHERE status='publish' AND (judul LIKE :kw OR isi LIKE :kw)");
    $countStmt->execute(['kw' => "%$keyword%"]);
    $total = (int) $countStmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM berita WHERE status='publish' AND (judul LIKE :kw OR isi LIKE :kw) ORDER BY tanggal DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':kw', "%$keyword%");
} else {
    $total = (int) $pdo->query("SELECT COUNT(*) FROM berita WHERE status='publish'")->fetchColumn();
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE status='publish' ORDER BY tanggal DESC LIMIT :limit OFFSET :offset");
}
$stmt->bindValue(':limit', $per_halaman, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$berita_list = $stmt->fetchAll();
$total_page = total_halaman($total, $per_halaman);

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Berita Sekolah</h1>
        <?= breadcrumb('Berita') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <form method="GET" class="search-box" data-aos="fade-up">
            <input type="text" name="q" class="form-control" placeholder="Cari berita..." value="<?= clean($keyword) ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <div class="row g-4">
            <?php if (count($berita_list) === 0): ?>
                <p class="text-center text-muted">Tidak ada berita ditemukan.</p>
            <?php endif; ?>
            <?php foreach ($berita_list as $i => $b): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i%3)*100 ?>">
                <div class="card-custom card-berita">
                    <img src="../assets/uploads/berita/<?= clean($b['gambar'] ?: 'default.jpg') ?>" alt="<?= clean($b['judul']) ?>" onerror="this.src='../assets/images/placeholder.jpg'">
                    <div class="body">
                        <span class="badge-kategori"><?= clean($b['kategori']) ?></span>
                        <div class="meta mt-2"><i class="fa-regular fa-calendar"></i> <?= format_tanggal($b['tanggal']) ?> &nbsp; <i class="fa-regular fa-user"></i> <?= clean($b['penulis']) ?></div>
                        <h5><a href="berita-detail.php?slug=<?= urlencode($b['slug']) ?>"><?= clean($b['judul']) ?></a></h5>
                        <p><?= clean(excerpt($b['isi'], 90)) ?></p>
                        <a href="berita-detail.php?slug=<?= urlencode($b['slug']) ?>" class="fw-semibold text-hijau">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_page > 1): ?>
        <nav class="mt-5" data-aos="fade-up">
            <ul class="pagination justify-content-center">
                <?php for ($p = 1; $p <= $total_page; $p++): ?>
                <li class="page-item <?= $p == $halaman ? 'active' : '' ?>">
                    <a class="page-link" href="?q=<?= urlencode($keyword) ?>&halaman=<?= $p ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
