<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Galeri';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT file FROM galeri WHERE id_galeri=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['file'] && file_exists('../assets/uploads/galeri/'.$row['file'])) unlink('../assets/uploads/galeri/'.$row['file']);
        $pdo->prepare("DELETE FROM galeri WHERE id_galeri=:id")->execute(['id'=>$id]);
        $notif = 'Item galeri berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $judul = trim($_POST['judul'] ?? '');
    $tipe = in_array($_POST['tipe'] ?? '', ['foto','video']) ? $_POST['tipe'] : 'foto';
    $kategori = trim($_POST['kategori'] ?? '');
    $url_video = trim($_POST['url_video'] ?? '');

    if ($tipe === 'video') {
        if ($url_video !== '') {
            $stmt = $pdo->prepare("INSERT INTO galeri (judul, tipe, url_video, kategori) VALUES (:judul,'video',:url_video,:kategori)");
            $stmt->execute(compact('judul','url_video','kategori'));
            $notif = 'Video berhasil ditambahkan.';
        } else { $notif = 'URL video (embed) wajib diisi.'; }
    } else {
        try {
            $file_name = handle_upload($_FILES['file'] ?? [], '../assets/uploads/galeri', ['jpg','jpeg','png','webp'], 3);
            if ($file_name) {
                $stmt = $pdo->prepare("INSERT INTO galeri (judul, tipe, file, kategori) VALUES (:judul,'foto',:file,:kategori)");
                $stmt->execute(compact('judul','file_name','kategori') + ['file' => $file_name]);
                $notif = 'Foto berhasil ditambahkan.';
            } else { $notif = 'File foto wajib diunggah.'; }
        } catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }
    }
}

$list = $pdo->query("SELECT * FROM galeri ORDER BY id_galeri DESC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-photo-film"></i> Data Galeri</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalGaleri"><i class="fa-solid fa-plus"></i> Tambah Item</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Preview</th><th>Judul</th><th>Tipe</th><th>Kategori</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada item galeri.</td></tr><?php endif; ?>
            <?php foreach ($list as $g): ?>
                <tr>
                    <td><?php if ($g['tipe']=='foto'): ?><img src="../assets/uploads/galeri/<?= clean($g['file']) ?>" class="thumb" onerror="this.src='../assets/images/placeholder.jpg'"><?php else: ?><i class="fa-solid fa-circle-play fa-2x text-hijau"></i><?php endif; ?></td>
                    <td><?= clean($g['judul'] ?: '-') ?></td>
                    <td><?= ucfirst($g['tipe']) ?></td>
                    <td><?= clean($g['kategori'] ?: '-') ?></td>
                    <td><a href="?hapus=<?= $g['id_galeri'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalGaleri" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Tambah Item Galeri</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="judul" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Kategori</label><input type="text" name="kategori" class="form-control" placeholder="Kegiatan, Fasilitas, dll"></div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="tipe" id="tipeSelect" class="form-select" onchange="toggleTipe()">
                            <option value="foto">Foto</option><option value="video">Video (Embed URL)</option>
                        </select>
                    </div>
                    <div id="fotoField" class="mb-3"><label class="form-label">File Foto</label><input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
                    <div id="videoField" class="mb-3" style="display:none;"><label class="form-label">URL Embed Video (YouTube)</label><input type="text" name="url_video" class="form-control" placeholder="https://www.youtube.com/embed/xxxxx"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function toggleTipe() {
    const tipe = document.getElementById('tipeSelect').value;
    document.getElementById('fotoField').style.display = tipe === 'foto' ? 'block' : 'none';
    document.getElementById('videoField').style.display = tipe === 'video' ? 'block' : 'none';
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
