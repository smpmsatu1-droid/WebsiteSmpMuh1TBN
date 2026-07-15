<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Prestasi';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar FROM prestasi WHERE id_prestasi=:id"); $stmt->execute(['id'=>$id]);
    if ($row = $stmt->fetch()) {
        if ($row['gambar'] && file_exists('../assets/uploads/galeri/'.$row['gambar'])) unlink('../assets/uploads/galeri/'.$row['gambar']);
        $pdo->prepare("DELETE FROM prestasi WHERE id_prestasi=:id")->execute(['id'=>$id]);
        $notif = 'Prestasi berhasil dihapus.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_prestasi'] ?? 0);
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $nama_prestasi = trim($_POST['nama_prestasi'] ?? '');
    $tingkat = trim($_POST['tingkat'] ?? 'kabupaten');
    $peringkat = trim($_POST['peringkat'] ?? '');
    $penyelenggara = trim($_POST['penyelenggara'] ?? '');
    $tahun = (int) ($_POST['tahun'] ?? date('Y'));
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    $gambar_name = null;
    try { $gambar_name = handle_upload($_FILES['gambar'] ?? [], '../assets/uploads/galeri', ['jpg','jpeg','png'], 2); }
    catch (RuntimeException $e) { $notif = 'Error: ' . $e->getMessage(); }

    if ($nama_prestasi !== '' && $notif === '') {
        $params = compact('nama_siswa','nama_prestasi','tingkat','peringkat','penyelenggara','tahun','deskripsi');
        if ($id > 0) {
            if ($gambar_name) {
                $stmt = $pdo->prepare("UPDATE prestasi SET nama_siswa=:nama_siswa,nama_prestasi=:nama_prestasi,tingkat=:tingkat,peringkat=:peringkat,penyelenggara=:penyelenggara,tahun=:tahun,deskripsi=:deskripsi,gambar=:gambar WHERE id_prestasi=:id");
                $stmt->execute($params + ['gambar'=>$gambar_name,'id'=>$id]);
            } else {
                $stmt = $pdo->prepare("UPDATE prestasi SET nama_siswa=:nama_siswa,nama_prestasi=:nama_prestasi,tingkat=:tingkat,peringkat=:peringkat,penyelenggara=:penyelenggara,tahun=:tahun,deskripsi=:deskripsi WHERE id_prestasi=:id");
                $stmt->execute($params + ['id'=>$id]);
            }
            $notif = 'Prestasi berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO prestasi (nama_siswa,nama_prestasi,tingkat,peringkat,penyelenggara,tahun,deskripsi,gambar) VALUES (:nama_siswa,:nama_prestasi,:tingkat,:peringkat,:penyelenggara,:tahun,:deskripsi,:gambar)");
            $stmt->execute($params + ['gambar'=>$gambar_name]);
            $notif = 'Prestasi berhasil ditambahkan.';
        }
    } elseif ($notif === '') { $notif = 'Nama prestasi wajib diisi.'; }
}

$list = $pdo->query("SELECT * FROM prestasi ORDER BY tahun DESC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-trophy"></i> Data Prestasi</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalPrestasi" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah Prestasi</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Nama Prestasi</th><th>Siswa</th><th>Tingkat</th><th>Peringkat</th><th>Tahun</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($list as $p): ?>
                <tr>
                    <td><?= clean($p['nama_prestasi']) ?></td>
                    <td><?= clean($p['nama_siswa'] ?: '-') ?></td>
                    <td><?= clean(ucfirst($p['tingkat'])) ?></td>
                    <td><?= clean($p['peringkat'] ?: '-') ?></td>
                    <td><?= clean($p['tahun']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($p, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $p['id_prestasi'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalPrestasi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_prestasi" id="id_prestasi">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Prestasi</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama Prestasi *</label><input type="text" name="nama_prestasi" id="f_nama_prestasi" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Nama Siswa</label><input type="text" name="nama_siswa" id="f_nama_siswa" class="form-control"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Tingkat</label>
                            <select name="tingkat" id="f_tingkat" class="form-select">
                                <option value="sekolah">Sekolah</option><option value="kecamatan">Kecamatan</option>
                                <option value="kabupaten">Kabupaten</option><option value="provinsi">Provinsi</option>
                                <option value="nasional">Nasional</option><option value="internasional">Internasional</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Peringkat</label><input type="text" name="peringkat" id="f_peringkat" class="form-control" placeholder="Juara 1, dst"></div>
                        <div class="col-md-6"><label class="form-label">Penyelenggara</label><input type="text" name="penyelenggara" id="f_penyelenggara" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Tahun</label><input type="number" name="tahun" id="f_tahun" class="form-control" value="<?= date('Y') ?>"></div>
                    </div>
                    <div class="mb-3 mt-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" id="f_deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="form-label">Gambar/Dokumentasi</label><input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Tambah Prestasi';
    ['id_prestasi','f_nama_prestasi','f_nama_siswa','f_peringkat','f_penyelenggara','f_deskripsi'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_tingkat').value = 'kabupaten';
    document.getElementById('f_tahun').value = '<?= date('Y') ?>';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit Prestasi';
    document.getElementById('id_prestasi').value = d.id_prestasi;
    document.getElementById('f_nama_prestasi').value = d.nama_prestasi;
    document.getElementById('f_nama_siswa').value = d.nama_siswa;
    document.getElementById('f_tingkat').value = d.tingkat;
    document.getElementById('f_peringkat').value = d.peringkat;
    document.getElementById('f_penyelenggara').value = d.penyelenggara;
    document.getElementById('f_tahun').value = d.tahun;
    document.getElementById('f_deskripsi').value = d.deskripsi;
    new bootstrap.Modal(document.getElementById('modalPrestasi')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
