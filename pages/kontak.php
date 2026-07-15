<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'Kontak Kami - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Hubungi ' . ($profil['nama_sekolah'] ?? '') . ' melalui form, telepon, atau kunjungi lokasi kami.';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $pesan  = trim($_POST['pesan'] ?? '');

    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($pesan === '') $errors[] = 'Pesan wajib diisi.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO kontak (nama, email, subjek, pesan) VALUES (:nama, :email, :subjek, :pesan)");
        $stmt->execute(['nama' => $nama, 'email' => $email, 'subjek' => $subjek, 'pesan' => $pesan]);
        $success = true;
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
$wa = preg_replace('/[^0-9]/', '', $profil['whatsapp'] ?? '');
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Hubungi Kami</h1>
        <?= breadcrumb('Kontak') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-3" data-aos="fade-up">
                <div class="card-custom p-4 text-center h-100">
                    <i class="fa-solid fa-location-dot text-hijau mb-2" style="font-size:1.8rem;"></i>
                    <h6 class="fw-bold">Alamat</h6>
                    <p class="small text-muted mb-0"><?= clean($profil['alamat'] ?? '-') ?></p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom p-4 text-center h-100">
                    <i class="fa-solid fa-phone text-hijau mb-2" style="font-size:1.8rem;"></i>
                    <h6 class="fw-bold">Telepon</h6>
                    <p class="small text-muted mb-0"><?= clean($profil['telepon'] ?? '-') ?></p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom p-4 text-center h-100">
                    <i class="fa-brands fa-whatsapp text-hijau mb-2" style="font-size:1.8rem;"></i>
                    <h6 class="fw-bold">WhatsApp</h6>
                    <p class="small text-muted mb-0"><a href="https://wa.me/<?= clean($wa) ?>" target="_blank" class="text-muted"><?= clean($profil['whatsapp'] ?? '-') ?></a></p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="card-custom p-4 text-center h-100">
                    <i class="fa-solid fa-envelope text-hijau mb-2" style="font-size:1.8rem;"></i>
                    <h6 class="fw-bold">Email</h6>
                    <p class="small text-muted mb-0"><?= clean($profil['email'] ?? '-') ?></p>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h4 class="mb-3 text-hijau">Lokasi Sekolah</h4>
                <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
                    <?php if (!empty($profil['maps_embed'])): ?>
                        <?= $profil['maps_embed'] // catatan: hanya diisi oleh admin terpercaya melalui panel admin ?>
                    <?php else: ?>
                        <iframe src="https://www.google.com/maps?q=Tuban,Jawa+Timur&output=embed" allowfullscreen loading="lazy"></iframe>
                    <?php endif; ?>
                </div>
                <h5 class="mt-4 mb-2 text-hijau">Media Sosial</h5>
                <div class="social-icons">
                    <a href="<?= clean($profil['facebook'] ?? '#') ?>" target="_blank" style="background:#e8f2ec;color:#0a6b3f;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="<?= clean($profil['instagram'] ?? '#') ?>" target="_blank" style="background:#e8f2ec;color:#0a6b3f;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="<?= clean($profil['youtube'] ?? '#') ?>" target="_blank" style="background:#e8f2ec;color:#0a6b3f;"><i class="fa-brands fa-youtube"></i></a>
                    <a href="<?= clean($profil['tiktok'] ?? '#') ?>" target="_blank" style="background:#e8f2ec;color:#0a6b3f;"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h4 class="mb-3 text-hijau">Kirim Pesan</h4>

                <?php if ($success): ?>
                    <div class="alert alert-success">Pesan Anda berhasil dikirim. Terima kasih!</div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama *</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subjek</label>
                            <input type="text" name="subjek" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pesan *</label>
                            <textarea name="pesan" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-emas rounded-pill px-5"><i class="fa-solid fa-paper-plane"></i> Kirim Pesan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
