<?php
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';

$profil = get_profil($pdo);
$page_title = 'PPDB Online - ' . ($profil['nama_sekolah'] ?? '');
$page_description = 'Pendaftaran Peserta Didik Baru (PPDB) online ' . ($profil['nama_sekolah'] ?? '');

$errors = [];
$success = false;
$no_pendaftaran = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify(); // proteksi CSRF

    // ==== Validasi & sanitasi input ====
    $nama            = trim($_POST['nama'] ?? '');
    $nisn            = trim($_POST['nisn'] ?? '');
    $tempat_lahir    = trim($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir   = trim($_POST['tanggal_lahir'] ?? '');
    $jenis_kelamin   = trim($_POST['jenis_kelamin'] ?? '');
    $alamat          = trim($_POST['alamat'] ?? '');
    $asal_sekolah    = trim($_POST['asal_sekolah'] ?? '');
    $nama_orang_tua  = trim($_POST['nama_orang_tua'] ?? '');
    $no_hp           = trim($_POST['no_hp'] ?? '');

    if ($nama === '') $errors[] = 'Nama lengkap wajib diisi.';
    if (!preg_match('/^\d{10}$/', $nisn)) $errors[] = 'NISN harus terdiri dari 10 digit angka.';
    if ($tempat_lahir === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($tanggal_lahir === '' || !strtotime($tanggal_lahir)) $errors[] = 'Tanggal lahir tidak valid.';
    if (!in_array($jenis_kelamin, ['L', 'P'], true)) $errors[] = 'Jenis kelamin wajib dipilih.';
    if ($alamat === '') $errors[] = 'Alamat wajib diisi.';
    if ($asal_sekolah === '') $errors[] = 'Asal sekolah wajib diisi.';
    if ($nama_orang_tua === '') $errors[] = 'Nama orang tua/wali wajib diisi.';
    if (!preg_match('/^[0-9+]{9,15}$/', $no_hp)) $errors[] = 'Nomor HP tidak valid.';

    $foto_name = $kk_name = $akta_name = null;
    if (empty($errors)) {
        try {
            $upload_dir = '../assets/uploads/ppdb';
            $foto_name = handle_upload($_FILES['foto'] ?? [], $upload_dir, ['jpg', 'jpeg', 'png'], 2);
            $kk_name   = handle_upload($_FILES['file_kk'] ?? [], $upload_dir, ['jpg', 'jpeg', 'png', 'pdf'], 2);
            $akta_name = handle_upload($_FILES['file_akta'] ?? [], $upload_dir, ['jpg', 'jpeg', 'png', 'pdf'], 2);
            if (!$foto_name) $errors[] = 'Foto wajib diunggah.';
            if (!$kk_name) $errors[] = 'Kartu Keluarga wajib diunggah.';
            if (!$akta_name) $errors[] = 'Akta Kelahiran wajib diunggah.';
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (empty($errors)) {
        $no_pendaftaran = 'PPDB-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $stmt = $pdo->prepare("INSERT INTO ppdb
            (no_pendaftaran, nama, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, nama_orang_tua, no_hp, foto, file_kk, file_akta)
            VALUES (:no_pendaftaran, :nama, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :nama_orang_tua, :no_hp, :foto, :file_kk, :file_akta)");
        $stmt->execute([
            'no_pendaftaran' => $no_pendaftaran,
            'nama' => $nama, 'nisn' => $nisn, 'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => date('Y-m-d', strtotime($tanggal_lahir)), 'jenis_kelamin' => $jenis_kelamin,
            'alamat' => $alamat, 'asal_sekolah' => $asal_sekolah, 'nama_orang_tua' => $nama_orang_tua,
            'no_hp' => $no_hp, 'foto' => $foto_name, 'file_kk' => $kk_name, 'file_akta' => $akta_name,
        ]);
        $success = true;
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>
<header class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">PPDB Online</h1>
        <?= breadcrumb('PPDB Online') ?>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <?php if ($success): ?>
                <div class="card-custom p-5 text-center" data-aos="zoom-in">
                    <i class="fa-solid fa-circle-check text-hijau mb-3" style="font-size:4rem;"></i>
                    <h3 class="mb-2">Pendaftaran Berhasil!</h3>
                    <p class="text-muted">Terima kasih, pendaftaran Anda telah kami terima. Simpan nomor pendaftaran Anda di bawah ini untuk keperluan verifikasi.</p>
                    <div class="bg-abu-section rounded-3 p-3 my-3 fw-bold fs-4 text-hijau"><?= clean($no_pendaftaran) ?></div>
                    <p class="small text-muted">Tim kami akan menghubungi Anda melalui nomor HP yang terdaftar untuk proses selanjutnya.</p>
                    <a href="ppdb.php" class="btn btn-emas rounded-pill px-4 mt-2">Daftar Lagi</a>
                </div>

                <?php else: ?>

                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" data-aos="fade-up">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="ppdb-wrap" data-aos="fade-up">
                    <div class="step-indicator">
                        <div class="step"><div class="num">1</div><small>Data Siswa</small></div>
                        <div class="step"><div class="num">2</div><small>Data Orang Tua</small></div>
                        <div class="step"><div class="num">3</div><small>Berkas</small></div>
                    </div>

                    <form id="formPPDB" class="needs-validation" method="POST" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>

                        <!-- STEP 1: DATA SISWA -->
                        <div class="form-step">
                            <h5 class="mb-4 text-hijau"><i class="fa-solid fa-user"></i> Data Calon Siswa</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" name="nama" class="form-control" required value="<?= clean($_POST['nama'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NISN *</label>
                                    <input type="text" name="nisn" class="form-control" required pattern="\d{10}" title="10 digit angka" value="<?= clean($_POST['nisn'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tempat Lahir *</label>
                                    <input type="text" name="tempat_lahir" class="form-control" required value="<?= clean($_POST['tempat_lahir'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="date" name="tanggal_lahir" class="form-control" required value="<?= clean($_POST['tanggal_lahir'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jenis Kelamin *</label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" <?= (($_POST['jenis_kelamin'] ?? '')=='L')?'selected':'' ?>>Laki-laki</option>
                                        <option value="P" <?= (($_POST['jenis_kelamin'] ?? '')=='P')?'selected':'' ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Asal Sekolah *</label>
                                    <input type="text" name="asal_sekolah" class="form-control" required value="<?= clean($_POST['asal_sekolah'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat *</label>
                                    <textarea name="alamat" class="form-control" rows="3" required><?= clean($_POST['alamat'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="text-end mt-4"><button type="button" class="btn btn-emas rounded-pill px-4 btn-next-step">Selanjutnya <i class="fa-solid fa-arrow-right"></i></button></div>
                        </div>

                        <!-- STEP 2: DATA ORANG TUA -->
                        <div class="form-step" style="display:none;">
                            <h5 class="mb-4 text-hijau"><i class="fa-solid fa-people-roof"></i> Data Orang Tua / Wali</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Orang Tua / Wali *</label>
                                    <input type="text" name="nama_orang_tua" class="form-control" required value="<?= clean($_POST['nama_orang_tua'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP / WhatsApp Aktif *</label>
                                    <input type="text" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx" value="<?= clean($_POST['no_hp'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-success rounded-pill px-4 btn-prev-step"><i class="fa-solid fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-emas rounded-pill px-4 btn-next-step">Selanjutnya <i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- STEP 3: UPLOAD BERKAS -->
                        <div class="form-step" style="display:none;">
                            <h5 class="mb-4 text-hijau"><i class="fa-solid fa-file-arrow-up"></i> Upload Berkas Persyaratan</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Foto (JPG/PNG, max 2MB) *</label>
                                    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kartu Keluarga (max 2MB) *</label>
                                    <input type="file" name="file_kk" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Akta Kelahiran (max 2MB) *</label>
                                    <input type="file" name="file_akta" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                            </div>
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" required id="konfirmasi">
                                <label class="form-check-label small" for="konfirmasi">Saya menyatakan data yang diisikan adalah benar dan dapat dipertanggungjawabkan.</label>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-success rounded-pill px-4 btn-prev-step"><i class="fa-solid fa-arrow-left"></i> Kembali</button>
                                <button type="submit" class="btn btn-emas rounded-pill px-5"><i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
