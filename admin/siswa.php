<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Siswa';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT foto FROM siswa WHERE id_siswa=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['foto'] && file_exists('../assets/uploads/siswa/'.$row['foto'])) unlink('../assets/uploads/siswa/'.$row['foto']);
        $pdo->prepare("DELETE FROM siswa WHERE id_siswa=:id")->execute(['id'=>$id]);
        $notif = 'Data siswa berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_siswa'] ?? 0);
    $nisn = trim($_POST['nisn'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $jk = in_array($_POST['jenis_kelamin'] ?? '', ['L','P']) ? $_POST['jenis_kelamin'] : 'L';
    $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? null) ?: null;
    $alamat = trim($_POST['alamat'] ?? '');
    $nama_ortu = trim($_POST['nama_orang_tua'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['aktif','lulus','pindah']) ? $_POST['status'] : 'aktif';

    $foto_name = null;
    try { $foto_name = handle_upload($_FILES['foto'] ?? [], '../assets/uploads/siswa', ['jpg','jpeg','png'], 2); }
    catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }

    if ($nama !== '' && $nisn !== '' && $notif === '') {
        $params = compact('nisn','nama','kelas','tempat_lahir','tanggal_lahir','alamat','no_hp','status');
        $params['jenis_kelamin'] = $jk;
        $params['nama_orang_tua'] = $nama_ortu;
        try {
            if ($id > 0) {
                if ($foto_name) {
                    $old = $pdo->prepare("SELECT foto FROM siswa WHERE id_siswa=:id"); $old->execute(['id'=>$id]); $of = $old->fetchColumn();
                    if ($of && file_exists('../assets/uploads/siswa/'.$of)) unlink('../assets/uploads/siswa/'.$of);
                    $stmt = $pdo->prepare("UPDATE siswa SET nisn=:nisn,nama=:nama,kelas=:kelas,jenis_kelamin=:jenis_kelamin,tempat_lahir=:tempat_lahir,tanggal_lahir=:tanggal_lahir,alamat=:alamat,nama_orang_tua=:nama_orang_tua,no_hp=:no_hp,status=:status,foto=:foto WHERE id_siswa=:id");
                    $stmt->execute($params + ['foto'=>$foto_name,'id'=>$id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE siswa SET nisn=:nisn,nama=:nama,kelas=:kelas,jenis_kelamin=:jenis_kelamin,tempat_lahir=:tempat_lahir,tanggal_lahir=:tanggal_lahir,alamat=:alamat,nama_orang_tua=:nama_orang_tua,no_hp=:no_hp,status=:status WHERE id_siswa=:id");
                    $stmt->execute($params + ['id'=>$id]);
                }
                $notif = 'Data siswa berhasil diperbarui.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO siswa (nisn,nama,kelas,jenis_kelamin,tempat_lahir,tanggal_lahir,alamat,nama_orang_tua,no_hp,foto,status) VALUES (:nisn,:nama,:kelas,:jenis_kelamin,:tempat_lahir,:tanggal_lahir,:alamat,:nama_orang_tua,:no_hp,:foto,:status)");
                $stmt->execute($params + ['foto'=>$foto_name]);
                $notif = 'Data siswa berhasil ditambahkan.';
            }
        } catch (PDOException $e) {
            $notif = ($e->getCode() == 23000) ? 'NISN sudah terdaftar sebelumnya.' : 'Terjadi kesalahan database.';
        }
    } elseif ($notif === '') { $notif = 'Nama dan NISN wajib diisi.'; }
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE nama LIKE :q OR nisn LIKE :q ORDER BY nama ASC");
    $stmt->execute(['q' => "%$search%"]);
    $list = $stmt->fetchAll();
} else {
    $list = $pdo->query("SELECT * FROM siswa ORDER BY nama ASC")->fetchAll();
}
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="panel-title mb-0"><i class="fa-solid fa-user-graduate"></i> Data Siswa</div>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama/NISN..." value="<?= clean($search) ?>">
            <button class="btn btn-sm btn-hijau-admin"><i class="fa-solid fa-search"></i></button>
        </form>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalSiswa" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah Siswa</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Foto</th><th>NISN</th><th>Nama</th><th>Kelas</th><th>JK</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data siswa.</td></tr><?php endif; ?>
            <?php foreach ($list as $s): ?>
                <tr>
                    <td><img src="../assets/uploads/siswa/<?= clean($s['foto'] ?: 'default.jpg') ?>" class="thumb" onerror="this.src='../assets/images/placeholder.jpg'"></td>
                    <td><?= clean($s['nisn']) ?></td>
                    <td><?= clean($s['nama']) ?></td>
                    <td><?= clean($s['kelas']) ?></td>
                    <td><?= clean($s['jenis_kelamin']) ?></td>
                    <td><span class="badge-status-<?= $s['status']=='aktif'?'aktif':'nonaktif' ?>"><?= clean($s['status']) ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($s, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $s['id_siswa'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalSiswa" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_siswa" id="id_siswa">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Siswa</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">NISN *</label><input type="text" name="nisn" id="f_nisn" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Nama *</label><input type="text" name="nama" id="f_nama" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Kelas</label><input type="text" name="kelas" id="f_kelas" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="f_jk" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Status</label>
                            <select name="status" id="f_status" class="form-select"><option value="aktif">Aktif</option><option value="lulus">Lulus</option><option value="pindah">Pindah</option></select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" id="f_tempat" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" id="f_tgl" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" id="f_alamat" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="form-label">Nama Orang Tua</label><input type="text" name="nama_orang_tua" id="f_ortu" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">No HP</label><input type="text" name="no_hp" id="f_hp" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Foto</label><input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Tambah Siswa';
    ['id_siswa','f_nisn','f_nama','f_kelas','f_tempat','f_tgl','f_alamat','f_ortu','f_hp'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_jk').value = 'L';
    document.getElementById('f_status').value = 'aktif';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit Siswa';
    document.getElementById('id_siswa').value = d.id_siswa;
    document.getElementById('f_nisn').value = d.nisn;
    document.getElementById('f_nama').value = d.nama;
    document.getElementById('f_kelas').value = d.kelas;
    document.getElementById('f_jk').value = d.jenis_kelamin;
    document.getElementById('f_status').value = d.status;
    document.getElementById('f_tempat').value = d.tempat_lahir;
    document.getElementById('f_tgl').value = d.tanggal_lahir;
    document.getElementById('f_alamat').value = d.alamat;
    document.getElementById('f_ortu').value = d.nama_orang_tua;
    document.getElementById('f_hp').value = d.no_hp;
    new bootstrap.Modal(document.getElementById('modalSiswa')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
