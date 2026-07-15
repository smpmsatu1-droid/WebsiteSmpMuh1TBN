<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Guru & Tendik';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT foto FROM guru WHERE id_guru=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['foto'] && file_exists('../assets/uploads/guru/'.$row['foto'])) unlink('../assets/uploads/guru/'.$row['foto']);
        $pdo->prepare("DELETE FROM guru WHERE id_guru=:id")->execute(['id'=>$id]);
        $notif = 'Data berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_guru'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $nip = trim($_POST['nip'] ?? '');
    $jenis = in_array($_POST['jenis'] ?? '', ['guru','tendik']) ? $_POST['jenis'] : 'guru';
    $mapel = trim($_POST['mapel'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $pendidikan = trim($_POST['pendidikan'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['aktif','nonaktif']) ? $_POST['status'] : 'aktif';

    $foto_name = null;
    try { $foto_name = handle_upload($_FILES['foto'] ?? [], '../assets/uploads/guru', ['jpg','jpeg','png'], 2); }
    catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }

    if ($nama !== '' && $notif === '') {
        if ($id > 0) {
            if ($foto_name) {
                $old = $pdo->prepare("SELECT foto FROM guru WHERE id_guru=:id"); $old->execute(['id'=>$id]); $of = $old->fetchColumn();
                if ($of && file_exists('../assets/uploads/guru/'.$of)) unlink('../assets/uploads/guru/'.$of);
                $stmt = $pdo->prepare("UPDATE guru SET nama=:nama,nip=:nip,jenis=:jenis,mapel=:mapel,jabatan=:jabatan,pendidikan=:pendidikan,status=:status,foto=:foto WHERE id_guru=:id");
                $stmt->execute(compact('nama','nip','jenis','mapel','jabatan','pendidikan','status') + ['foto'=>$foto_name,'id'=>$id]);
            } else {
                $stmt = $pdo->prepare("UPDATE guru SET nama=:nama,nip=:nip,jenis=:jenis,mapel=:mapel,jabatan=:jabatan,pendidikan=:pendidikan,status=:status WHERE id_guru=:id");
                $stmt->execute(compact('nama','nip','jenis','mapel','jabatan','pendidikan','status') + ['id'=>$id]);
            }
            $notif = 'Data berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO guru (nama,nip,jenis,mapel,jabatan,pendidikan,foto,status) VALUES (:nama,:nip,:jenis,:mapel,:jabatan,:pendidikan,:foto,:status)");
            $stmt->execute(compact('nama','nip','jenis','mapel','jabatan','pendidikan','status') + ['foto'=>$foto_name]);
            $notif = 'Data berhasil ditambahkan.';
        }
    } elseif ($notif === '') { $notif = 'Nama wajib diisi.'; }
}

$list = $pdo->query("SELECT * FROM guru ORDER BY jenis ASC, nama ASC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-chalkboard-user"></i> Data Guru & Tenaga Kependidikan</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalGuru" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah Data</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Foto</th><th>Nama</th><th>Jenis</th><th>Mapel/Jabatan</th><th>Pendidikan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($list as $g): ?>
                <tr>
                    <td><img src="../assets/uploads/guru/<?= clean($g['foto'] ?: 'default.jpg') ?>" class="thumb" onerror="this.src='../assets/images/placeholder.jpg'"></td>
                    <td><?= clean($g['nama']) ?></td>
                    <td><?= $g['jenis']=='guru'?'Guru':'Tendik' ?></td>
                    <td><?= clean($g['jenis']=='guru' ? $g['mapel'] : $g['jabatan']) ?></td>
                    <td><?= clean($g['pendidikan']) ?></td>
                    <td><span class="badge-status-<?= $g['status'] ?>"><?= clean($g['status']) ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($g, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $g['id_guru'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalGuru" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_guru" id="id_guru">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama *</label><input type="text" name="nama" id="f_nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="nip" id="f_nip" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Jenis</label>
                        <select name="jenis" id="f_jenis" class="form-select"><option value="guru">Guru</option><option value="tendik">Tenaga Kependidikan</option></select>
                    </div>
                    <div class="mb-3"><label class="form-label">Mata Pelajaran (untuk guru)</label><input type="text" name="mapel" id="f_mapel" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Jabatan (untuk tendik)</label><input type="text" name="jabatan" id="f_jabatan" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Pendidikan Terakhir</label><input type="text" name="pendidikan" id="f_pendidikan" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Foto</label><input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png"></div>
                    <div class="mb-3"><label class="form-label">Status</label>
                        <select name="status" id="f_status" class="form-select"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Tambah Data';
    ['id_guru','f_nip','f_mapel','f_jabatan','f_pendidikan'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_nama').value = '';
    document.getElementById('f_jenis').value = 'guru';
    document.getElementById('f_status').value = 'aktif';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit Data';
    document.getElementById('id_guru').value = d.id_guru;
    document.getElementById('f_nama').value = d.nama;
    document.getElementById('f_nip').value = d.nip;
    document.getElementById('f_jenis').value = d.jenis;
    document.getElementById('f_mapel').value = d.mapel;
    document.getElementById('f_jabatan').value = d.jabatan;
    document.getElementById('f_pendidikan').value = d.pendidikan;
    document.getElementById('f_status').value = d.status;
    new bootstrap.Modal(document.getElementById('modalGuru')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
