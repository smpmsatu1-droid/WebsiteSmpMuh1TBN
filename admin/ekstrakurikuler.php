<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Ekstrakurikuler';
$notif = '';

if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM ekstrakurikuler WHERE id_ekskul=:id")->execute(['id'=>(int)$_GET['hapus']]);
    $notif = 'Ekstrakurikuler berhasil dihapus.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_ekskul'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $pembina = trim($_POST['pembina'] ?? '');
    $jadwal = trim($_POST['jadwal'] ?? '');
    $icon = trim($_POST['icon'] ?? 'fa-star');

    if ($nama !== '') {
        $params = compact('nama','deskripsi','pembina','jadwal','icon');
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE ekstrakurikuler SET nama=:nama,deskripsi=:deskripsi,pembina=:pembina,jadwal=:jadwal,icon=:icon WHERE id_ekskul=:id");
            $stmt->execute($params + ['id'=>$id]);
            $notif = 'Ekstrakurikuler berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO ekstrakurikuler (nama,deskripsi,pembina,jadwal,icon) VALUES (:nama,:deskripsi,:pembina,:jadwal,:icon)");
            $stmt->execute($params);
            $notif = 'Ekstrakurikuler berhasil ditambahkan.';
        }
    } else { $notif = 'Nama ekstrakurikuler wajib diisi.'; }
}

$list = $pdo->query("SELECT * FROM ekstrakurikuler ORDER BY nama ASC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-people-group"></i> Data Ekstrakurikuler</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalEkskul" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah Ekskul</button>
    </div>
    <p class="small text-muted">Gunakan nama icon dari <a href="https://fontawesome.com/search?s=solid" target="_blank">Font Awesome Solid</a>, contoh: <code>fa-flag</code>, <code>fa-futbol</code>, <code>fa-drum</code>.</p>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Icon</th><th>Nama</th><th>Pembina</th><th>Jadwal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($list as $e): ?>
                <tr>
                    <td><i class="fa-solid <?= clean($e['icon']) ?> fa-lg text-hijau"></i></td>
                    <td><?= clean($e['nama']) ?></td>
                    <td><?= clean($e['pembina'] ?: '-') ?></td>
                    <td><?= clean($e['jadwal'] ?: '-') ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($e, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $e['id_ekskul'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEkskul" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_ekskul" id="id_ekskul">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Ekskul</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama *</label><input type="text" name="nama" id="f_nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" id="f_deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="form-label">Pembina</label><input type="text" name="pembina" id="f_pembina" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Jadwal</label><input type="text" name="jadwal" id="f_jadwal" class="form-control" placeholder="Setiap Sabtu, 08:00 WIB"></div>
                    <div class="mb-3"><label class="form-label">Icon (Font Awesome)</label><input type="text" name="icon" id="f_icon" class="form-control" value="fa-star"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Tambah Ekskul';
    ['id_ekskul','f_nama','f_deskripsi','f_pembina','f_jadwal'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_icon').value = 'fa-star';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit Ekskul';
    document.getElementById('id_ekskul').value = d.id_ekskul;
    document.getElementById('f_nama').value = d.nama;
    document.getElementById('f_deskripsi').value = d.deskripsi;
    document.getElementById('f_pembina').value = d.pembina;
    document.getElementById('f_jadwal').value = d.jadwal;
    document.getElementById('f_icon').value = d.icon;
    new bootstrap.Modal(document.getElementById('modalEkskul')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
