<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Pesan Masuk';
$notif = '';

if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM kontak WHERE id_kontak=:id")->execute(['id'=>(int)$_GET['hapus']]);
    $notif = 'Pesan berhasil dihapus.';
}
if (isset($_GET['baca'])) {
    $pdo->prepare("UPDATE kontak SET status='sudah_dibaca' WHERE id_kontak=:id")->execute(['id'=>(int)$_GET['baca']]);
}

$list = $pdo->query("SELECT * FROM kontak ORDER BY created_at DESC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="panel-title"><i class="fa-solid fa-envelope"></i> Pesan Masuk dari Pengunjung</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Status</th><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesan.</td></tr><?php endif; ?>
            <?php foreach ($list as $k): ?>
                <tr>
                    <td><span class="badge-status-<?= $k['status']=='belum_dibaca'?'pending':'aktif' ?>"><?= $k['status']=='belum_dibaca'?'Baru':'Dibaca' ?></span></td>
                    <td><?= clean($k['nama']) ?></td>
                    <td><?= clean($k['email']) ?></td>
                    <td><?= clean($k['subjek'] ?: '-') ?></td>
                    <td><?= clean($k['created_at']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" data-bs-toggle="modal" data-bs-target="#modalPesan<?= $k['id_kontak'] ?>" onclick="location.href='?baca=<?= $k['id_kontak'] ?>#'"><i class="fa-solid fa-eye"></i></button>
                        <a href="?hapus=<?= $k['id_kontak'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <div class="modal fade" id="modalPesan<?= $k['id_kontak'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title"><?= clean($k['subjek'] ?: 'Pesan') ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <p><strong>Dari:</strong> <?= clean($k['nama']) ?> (<?= clean($k['email']) ?>)</p>
                                <p><?= nl2br(clean($k['pesan'])) ?></p>
                            </div>
                            <div class="modal-footer"><a href="mailto:<?= clean($k['email']) ?>" class="btn btn-emas-admin">Balas via Email</a></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/admin-footer.php'; ?>
