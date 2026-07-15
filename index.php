<?php
/**
 * File: index.php
 * Halaman Beranda (Home) - hero banner fullscreen, slider kegiatan, statistik sekolah,
 * berita terbaru, ekstrakurikuler unggulan, dan CTA PPDB.
 */
define('BASE_URL', '.');
require_once 'config/database.php';
require_once 'config/security.php';
require_once 'includes/functions.php';

$profil = get_profil($pdo);
$page_title = ($profil['nama_sekolah'] ?? 'SMP Muhammadiyah 1 Tuban') . ' - Unggul dalam Prestasi, Berakhlak Mulia';
$page_description = $profil['motto'] ?? '';

$sliders = $pdo->query("SELECT * FROM slider WHERE status='aktif' ORDER BY urutan ASC")->fetchAll();
$berita  = $pdo->query("SELECT * FROM berita WHERE status='publish' ORDER BY tanggal DESC LIMIT 3")->fetchAll();
$ekskul  = $pdo->query("SELECT * FROM ekstrakurikuler ORDER BY id_ekskul ASC LIMIT 8")->fetchAll();
$galeri  = $pdo->query("SELECT * FROM galeri WHERE tipe='foto' ORDER BY id_galeri DESC LIMIT 6")->fetchAll();

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-section" id="beranda">
    <div class="container text-center position-relative" style="z-index:2;" data-aos="fade-up">
        <img src="assets/images/logo.png" class="hero-logo" alt="Logo Sekolah" onerror="this.style.display='none'">
        <h1><?= clean($profil['nama_sekolah'] ?? 'SMP Muhammadiyah 1 Tuban') ?></h1>
        <p class="motto">"<?= clean($profil['motto'] ?? 'Unggul dalam Prestasi, Berakhlak Mulia') ?>"</p>
        <div class="hero-btns">
            <a href="pages/ppdb.php" class="btn btn-emas"><i class="fa-solid fa-pen-to-square me-2"></i>Daftar Sekarang</a>
            <a href="pages/profil.php" class="btn btn-outline-putih"><i class="fa-solid fa-school me-2"></i>Profil Sekolah</a>
        </div>
    </div>
    <a href="#statistik" class="scroll-down"><i class="fa-solid fa-chevron-down"></i></a>
</section>

<!-- ================= STATISTIK ================= -->
<section class="stats-section" id="statistik">
    <div class="container">
        <div class="row">
            <div class="col-6 col-lg-3" data-aos="fade-up">
                <div class="stat-box">
                    <i class="fa-solid fa-user-graduate"></i>
                    <h3><?= (int)($profil['jumlah_siswa'] ?? 0) ?>+</h3>
                    <p>Jumlah Siswa</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-box">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <h3><?= (int)($profil['jumlah_guru'] ?? 0) ?>+</h3>
                    <p>Guru & Staf</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-box">
                    <i class="fa-solid fa-trophy"></i>
                    <h3><?= (int)($profil['jumlah_prestasi'] ?? 0) ?>+</h3>
                    <p>Prestasi Diraih</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-box">
                    <i class="fa-solid fa-people-group"></i>
                    <h3><?= (int)($profil['jumlah_ekskul'] ?? 0) ?>+</h3>
                    <p>Ekstrakurikuler</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= SLIDER KEGIATAN ================= -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Galeri Kegiatan</span>
            <h2>Momen & Kegiatan Sekolah</h2>
            <div class="title-underline"></div>
        </div>
        <div id="sliderKegiatan" class="carousel slide rounded-4 overflow-hidden shadow" data-bs-ride="carousel" data-aos="zoom-in">
            <div class="carousel-indicators">
                <?php foreach ($sliders as $i => $s): ?>
                <button type="button" data-bs-target="#sliderKegiatan" data-bs-slide-to="<?= $i ?>" class="<?= $i===0?'active':'' ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner" style="height: 460px;">
                <?php if (count($sliders) > 0): foreach ($sliders as $i => $s): ?>
                <div class="carousel-item <?= $i===0?'active':'' ?>" style="height:100%;">
                    <img src="assets/uploads/slider/<?= clean($s['gambar']) ?>" class="w-100 h-100" style="object-fit:cover;"
                         alt="<?= clean($s['judul']) ?>" onerror="this.src='assets/images/placeholder.jpg'">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 pb-4">
                        <h5><?= clean($s['judul']) ?></h5>
                        <p><?= clean($s['deskripsi']) ?></p>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="carousel-item active" style="height:100%;">
                    <img src="assets/images/placeholder.jpg" class="w-100 h-100" style="object-fit:cover;" alt="Kegiatan Sekolah">
                </div>
                <?php endif; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#sliderKegiatan" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#sliderKegiatan" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<!-- ================= BERITA TERBARU ================= -->
<section class="section-padding bg-abu-section">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Informasi Terkini</span>
            <h2>Berita & Kegiatan Terbaru</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php if (count($berita) === 0): ?>
                <p class="text-center text-muted">Belum ada berita.</p>
            <?php endif; ?>
            <?php foreach ($berita as $i => $b): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i*100 ?>">
                <div class="card-custom card-berita">
                    <img src="assets/uploads/berita/<?= clean($b['gambar'] ?: 'default.jpg') ?>" alt="<?= clean($b['judul']) ?>" onerror="this.src='assets/images/placeholder.jpg'">
                    <div class="body">
                        <span class="badge-kategori"><?= clean($b['kategori']) ?></span>
                        <div class="meta mt-2"><i class="fa-regular fa-calendar"></i> <?= format_tanggal($b['tanggal']) ?> &nbsp; <i class="fa-regular fa-user"></i> <?= clean($b['penulis']) ?></div>
                        <h5><a href="pages/berita-detail.php?slug=<?= urlencode($b['slug']) ?>"><?= clean($b['judul']) ?></a></h5>
                        <p><?= clean(excerpt($b['isi'], 90)) ?></p>
                        <a href="pages/berita-detail.php?slug=<?= urlencode($b['slug']) ?>" class="fw-semibold text-hijau">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="pages/berita.php" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Berita</a>
        </div>
    </div>
</section>

<!-- ================= EKSTRAKURIKULER ================= -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Kembangkan Bakat</span>
            <h2>Ekstrakurikuler Unggulan</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($ekskul as $i => $e): ?>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= ($i%4)*100 ?>">
                <div class="card-custom card-ekskul">
                    <div class="icon-box"><i class="fa-solid <?= clean($e['icon']) ?>"></i></div>
                    <h6 class="fw-bold mb-0"><?= clean($e['nama']) ?></h6>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= GALERI PREVIEW ================= -->
<?php if (count($galeri) > 0): ?>
<section class="section-padding bg-abu-section">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge-label">Dokumentasi</span>
            <h2>Galeri Sekolah</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-3">
            <?php foreach ($galeri as $i => $g): ?>
            <div class="col-6 col-md-4" data-aos="zoom-in" data-aos-delay="<?= ($i%3)*100 ?>">
                <div class="galeri-item">
                    <img src="assets/uploads/galeri/<?= clean($g['file']) ?>" alt="<?= clean($g['judul']) ?>" onerror="this.src='assets/images/placeholder.jpg'">
                    <div class="overlay"><?= clean($g['judul']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3" data-aos="fade-up">
            <a href="pages/galeri.php" class="btn btn-outline-success rounded-pill px-4">Lihat Galeri Lengkap</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ================= CTA PPDB ================= -->
<section class="section-padding" style="background: linear-gradient(135deg, var(--hijau-tua), var(--hijau));">
    <div class="container text-center text-white" data-aos="zoom-in">
        <h2 class="fw-bold mb-3">Bergabunglah Bersama Kami!</h2>
        <p class="mb-4 col-lg-6 mx-auto">Pendaftaran Peserta Didik Baru (PPDB) <?= date('Y') ?> telah dibuka. Wujudkan pendidikan berkualitas berbasis Islam untuk putra-putri Anda.</p>
        <a href="pages/ppdb.php" class="btn btn-emas btn-lg rounded-pill px-5"><i class="fa-solid fa-pen-to-square me-2"></i>Daftar Sekarang</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
