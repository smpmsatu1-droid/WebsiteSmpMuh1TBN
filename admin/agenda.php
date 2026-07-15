<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Agenda';
$notif = '';

if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM agenda WHERE id_agenda=:id")->execute(['id'=>(int)$_GET['hapus']]);
    $notif = 'Agenda berhasil dihapus.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_agenda'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tempat = trim($_POST['tempat'] ?? '');
    $mulai = trim($_POST['tanggal_mulai'] ?? '');
    $selesai = trim($_POST['tanggal_selesai'] ?? '') ?: null;
    $status = in_array($_POST['status'] ?? '', ['akan_datang','berlangsung','selesai']) ? $_POST['status'] : 'akan_datang';

    if ($judul !== '' && $mulai !== '') {
        $params = compact('judul','deskripsi','tempat','status') + ['tanggal_mulai'=>$mulai, 'tanggal_selesai'=>$selesai];
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE agenda SET judul=:judul,deskripsi=:deskripsi,tempat=:tempat,tanggal_mulai=:tanggal_mulai,tanggal_selesai=:tanggal_selesai,status=:status WHERE id_agenda=:id");
            $stmt->execute($params + ['id'=>$id]);
            $notif = 'Agenda berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO agenda (judul,deskripsi,tempat,tanggal_mulai,tanggal_selesai,status) VALUES (:judul,:deskripsi,:tempat,:tanggal_mulai,:tanggal_selesai,:status)");
            $stmt->execute($params);
            $notif = 'Agenda berhasil ditambahkan.';
        }
    } else { $notif = 'Judul dan tanggal mulai wajib diisi.'; }
}

$list = $pdo->query("SELECT * FROM agenda ORDER BY tanggal_mulai DESC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-calendar-days"></i> Data Agenda</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalAgenda" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah Agenda</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Judul</th><th>Tempat</th><th>Mulai</th><th>Selesai</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada agenda.</td></tr><?php endif; ?>
            <?php foreach ($list as $a): ?>
                <tr>
                    <td><?= clean($a['judul']) ?></td>
                    <td><?= clean($a['tempat'] ?: '-') ?></td>
                    <td><?= clean($a['tanggal_mulai']) ?></td>
                    <td><?= clean($a['tanggal_selesai'] ?: '-') ?></td>
                    <td><?= clean($a['status']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($a, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $a['id_agenda'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAgenda" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_agenda" id="id_agenda">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Agenda</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul *</label><input type="text" name="judul" id="f_judul" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" id="f_deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="form-label">Tempat</label><input type="text" name="tempat" id="f_tempat" class="form-control"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Tanggal Mulai *</label><input type="datetime-local" name="tanggal_mulai" id="f_mulai" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Tanggal Selesai</label><input type="datetime-local" name="tanggal_selesai" id="f_selesai" class="form-control"></div>
                    </div>
                    <div class="mb-3 mt-3"><label class="form-label">Status</label>
                        <select name="status" id="f_status" class="form-select"><option value="akan_datang">Akan Datang</option><option value="berlangsung">Berlangsung</option><option value="selesai">Selesai</option></select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Tambah Agenda';
    ['id_agenda','f_judul','f_deskripsi','f_tempat','f_mulai','f_selesai'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_status').value = 'akan_datang';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit Agenda';
    document.getElementById('id_agenda').value = d.id_agenda;
    document.getElementById('f_judul').value = d.judul;
    document.getElementById('f_deskripsi').value = d.deskripsi;
    document.getElementById('f_tempat').value = d.tempat;
    document.getElementById('f_mulai').value = d.tanggal_mulai.replace(' ', 'T').substring(0,16);
    document.getElementById('f_selesai').value = d.tanggal_selesai ? d.tanggal_selesai.replace(' ', 'T').substring(0,16) : '';
    document.getElementById('f_status').value = d.status;
    new bootstrap.Modal(document.getElementById('modalAgenda')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
