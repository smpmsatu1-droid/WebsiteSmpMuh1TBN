<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Slider';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar FROM slider WHERE id_slider=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['gambar'] && file_exists('../assets/uploads/slider/'.$row['gambar'])) unlink('../assets/uploads/slider/'.$row['gambar']);
        $pdo->prepare("DELETE FROM slider WHERE id_slider=:id")->execute(['id'=>$id]);
        $notif = 'Slider berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $urutan = (int) ($_POST['urutan'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['aktif','nonaktif']) ? $_POST['status'] : 'aktif';

    try {
        $gambar_name = handle_upload($_FILES['gambar'] ?? [], '../assets/uploads/slider', ['jpg','jpeg','png','webp'], 3);
        if ($gambar_name) {
            $stmt = $pdo->prepare("INSERT INTO slider (judul, deskripsi, gambar, urutan, status) VALUES (:judul,:deskripsi,:gambar,:urutan,:status)");
            $stmt->execute(compact('judul','deskripsi','urutan','status') + ['gambar'=>$gambar_name]);
            $notif = 'Slider berhasil ditambahkan.';
        } else { $notif = 'Gambar slider wajib diunggah.'; }
    } catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }
}

$list = $pdo->query("SELECT * FROM slider ORDER BY urutan ASC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-images"></i> Data Slider Beranda</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalSlider"><i class="fa-solid fa-plus"></i> Tambah Slider</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Gambar</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada slider.</td></tr><?php endif; ?>
            <?php foreach ($list as $s): ?>
                <tr>
                    <td><img src="../assets/uploads/slider/<?= clean($s['gambar']) ?>" class="thumb" onerror="this.src='../assets/images/placeholder.jpg'"></td>
                    <td><?= clean($s['judul'] ?: '-') ?></td>
                    <td><?= (int)$s['urutan'] ?></td>
                    <td><span class="badge-status-<?= $s['status'] ?>"><?= clean($s['status']) ?></span></td>
                    <td><a href="?hapus=<?= $s['id_slider'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalSlider" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Tambah Slider</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="judul" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="form-label">Urutan Tampil</label><input type="number" name="urutan" class="form-control" value="0"></div>
                    <div class="mb-3"><label class="form-label">Gambar * (disarankan 1600x900px)</label><input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp" required></div>
                    <div class="mb-3"><label class="form-label">Status</label>
                        <select name="status" class="form-select"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/admin-footer.php'; ?>
