<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola PPDB';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT foto, file_kk, file_akta FROM ppdb WHERE id_ppdb=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        foreach (['foto','file_kk','file_akta'] as $f) {
            if ($row[$f] && file_exists('../assets/uploads/ppdb/'.$row[$f])) unlink('../assets/uploads/ppdb/'.$row[$f]);
        }
        $pdo->prepare("DELETE FROM ppdb WHERE id_ppdb=:id")->execute(['id'=>$id]);
        $notif = 'Data pendaftar berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_ppdb'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['menunggu','diverifikasi','diterima','ditolak']) ? $_POST['status'] : 'menunggu';
    $catatan = trim($_POST['catatan_admin'] ?? '');
    $stmt = $pdo->prepare("UPDATE ppdb SET status=:status, catatan_admin=:catatan WHERE id_ppdb=:id");
    $stmt->execute(['status'=>$status, 'catatan'=>$catatan, 'id'=>$id]);
    $notif = 'Status pendaftar berhasil diperbarui.';
}

$filter = $_GET['status'] ?? '';
if ($filter && in_array($filter, ['menunggu','diverifikasi','diterima','ditolak'])) {
    $stmt = $pdo->prepare("SELECT * FROM ppdb WHERE status=:s ORDER BY created_at DESC");
    $stmt->execute(['s'=>$filter]);
    $list = $stmt->fetchAll();
} else {
    $list = $pdo->query("SELECT * FROM ppdb ORDER BY created_at DESC")->fetchAll();
}
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="panel-title mb-0"><i class="fa-solid fa-file-signature"></i> Data Pendaftar PPDB</div>
        <div class="btn-group">
            <a href="?status=" class="btn btn-sm btn-outline-secondary <?= $filter==''?'active':'' ?>">Semua</a>
            <a href="?status=menunggu" class="btn btn-sm btn-outline-secondary <?= $filter=='menunggu'?'active':'' ?>">Menunggu</a>
            <a href="?status=diverifikasi" class="btn btn-sm btn-outline-secondary <?= $filter=='diverifikasi'?'active':'' ?>">Diverifikasi</a>
            <a href="?status=diterima" class="btn btn-sm btn-outline-secondary <?= $filter=='diterima'?'active':'' ?>">Diterima</a>
            <a href="?status=ditolak" class="btn btn-sm btn-outline-secondary <?= $filter=='ditolak'?'active':'' ?>">Ditolak</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>No. Pendaftaran</th><th>Nama</th><th>NISN</th><th>Asal Sekolah</th><th>No HP</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada pendaftar.</td></tr><?php endif; ?>
            <?php foreach ($list as $p): ?>
                <tr>
                    <td><?= clean($p['no_pendaftaran']) ?></td>
                    <td><?= clean($p['nama']) ?></td>
                    <td><?= clean($p['nisn']) ?></td>
                    <td><?= clean($p['asal_sekolah']) ?></td>
                    <td><?= clean($p['no_hp']) ?></td>
                    <td><span class="badge-status-<?= $p['status']=='diterima'?'aktif':($p['status']=='ditolak'?'nonaktif':'pending') ?>"><?= clean($p['status']) ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['id_ppdb'] ?>"><i class="fa-solid fa-eye"></i></button>
                        <a href="?hapus=<?= $p['id_ppdb'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data pendaftar ini?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>

                <!-- Modal Detail -->
                <div class="modal fade" id="modalDetail<?= $p['id_ppdb'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_ppdb" value="<?= $p['id_ppdb'] ?>">
                                <div class="modal-header"><h5 class="modal-title">Detail Pendaftar - <?= clean($p['no_pendaftaran']) ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-3 text-center">
                                            <img src="../assets/uploads/ppdb/<?= clean($p['foto'] ?: 'default.jpg') ?>" class="img-fluid rounded-3 mb-2" onerror="this.src='../assets/images/placeholder.jpg'">
                                            <div class="d-flex flex-column gap-1">
                                                <a href="../assets/uploads/ppdb/<?= clean($p['file_kk']) ?>" target="_blank" class="btn btn-sm btn-outline-success">Lihat KK</a>
                                                <a href="../assets/uploads/ppdb/<?= clean($p['file_akta']) ?>" target="_blank" class="btn btn-sm btn-outline-success">Lihat Akta</a>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <table class="table table-borderless table-sm mb-0">
                                                <tr><td class="text-muted">Nama</td><td>: <?= clean($p['nama']) ?></td></tr>
                                                <tr><td class="text-muted">NISN</td><td>: <?= clean($p['nisn']) ?></td></tr>
                                                <tr><td class="text-muted">TTL</td><td>: <?= clean($p['tempat_lahir']) ?>, <?= clean($p['tanggal_lahir']) ?></td></tr>
                                                <tr><td class="text-muted">JK</td><td>: <?= $p['jenis_kelamin']=='L'?'Laki-laki':'Perempuan' ?></td></tr>
                                                <tr><td class="text-muted">Alamat</td><td>: <?= clean($p['alamat']) ?></td></tr>
                                                <tr><td class="text-muted">Asal Sekolah</td><td>: <?= clean($p['asal_sekolah']) ?></td></tr>
                                                <tr><td class="text-muted">Orang Tua</td><td>: <?= clean($p['nama_orang_tua']) ?></td></tr>
                                                <tr><td class="text-muted">No HP</td><td>: <?= clean($p['no_hp']) ?></td></tr>
                                            </table>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label">Status Verifikasi</label>
                                        <select name="status" class="form-select">
                                            <option value="menunggu" <?= $p['status']=='menunggu'?'selected':'' ?>>Menunggu</option>
                                            <option value="diverifikasi" <?= $p['status']=='diverifikasi'?'selected':'' ?>>Diverifikasi</option>
                                            <option value="diterima" <?= $p['status']=='diterima'?'selected':'' ?>>Diterima</option>
                                            <option value="ditolak" <?= $p['status']=='ditolak'?'selected':'' ?>>Ditolak</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Catatan Admin</label>
                                        <textarea name="catatan_admin" class="form-control" rows="2"><?= clean($p['catatan_admin']) ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-emas-admin">Simpan Status</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/admin-footer.php'; ?>
