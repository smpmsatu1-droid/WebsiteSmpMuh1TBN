<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Download';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT file FROM download WHERE id_download=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['file'] && file_exists('../assets/uploads/download/'.$row['file'])) unlink('../assets/uploads/download/'.$row['file']);
        $pdo->prepare("DELETE FROM download WHERE id_download=:id")->execute(['id'=>$id]);
        $notif = 'File berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $judul = trim($_POST['judul'] ?? '');
    $kategori = in_array($_POST['kategori'] ?? '', ['brosur','kalender','formulir','lainnya']) ? $_POST['kategori'] : 'lainnya';

    try {
        $file_name = handle_upload($_FILES['file'] ?? [], '../assets/uploads/download', ['pdf','doc','docx','jpg','jpeg','png'], 5);
        if ($judul !== '' && $file_name) {
            $stmt = $pdo->prepare("INSERT INTO download (judul, kategori, file) VALUES (:judul,:kategori,:file)");
            $stmt->execute(compact('judul','kategori') + ['file' => $file_name]);
            $notif = 'File berhasil ditambahkan.';
        } else { $notif = 'Judul dan file wajib diisi.'; }
    } catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }
}

$list = $pdo->query("SELECT * FROM download ORDER BY created_at DESC")->fetchAll();
$kategori_label = ['brosur'=>'Brosur','kalender'=>'Kalender Akademik','formulir'=>'Formulir','lainnya'=>'Lainnya'];
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-download"></i> Data File Unduhan</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDownload"><i class="fa-solid fa-plus"></i> Tambah File</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Diunduh</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada file.</td></tr><?php endif; ?>
            <?php foreach ($list as $d): ?>
                <tr>
                    <td><?= clean($d['judul']) ?></td>
                    <td><?= $kategori_label[$d['kategori']] ?? '-' ?></td>
                    <td><?= (int)$d['diunduh'] ?>x</td>
                    <td>
                        <a href="../assets/uploads/download/<?= clean($d['file']) ?>" target="_blank" class="btn btn-sm btn-hijau-admin"><i class="fa-solid fa-eye"></i></a>
                        <a href="?hapus=<?= $d['id_download'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalDownload" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Tambah File Unduhan</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul *</label><input type="text" name="judul" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="brosur">Brosur</option><option value="kalender">Kalender Akademik</option>
                            <option value="formulir">Formulir</option><option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">File (PDF/DOC/Gambar, max 5MB) *</label><input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/admin-footer.php'; ?>
