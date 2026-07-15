<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Berita';
$notif = '';

/* ===== HAPUS ===== */
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar FROM berita WHERE id_berita = :id");
    $stmt->execute(['id' => $id]);
    if ($row = $stmt->fetch()) {
        if ($row['gambar'] && file_exists('../assets/uploads/berita/' . $row['gambar'])) {
            unlink('../assets/uploads/berita/' . $row['gambar']);
        }
        $pdo->prepare("DELETE FROM berita WHERE id_berita = :id")->execute(['id' => $id]);
        $notif = 'Berita berhasil dihapus.';
    }
}

/* ===== TAMBAH / EDIT ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id_berita = (int) ($_POST['id_berita'] ?? 0);
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $kategori= trim($_POST['kategori'] ?? 'Umum');
    $penulis = trim($_POST['penulis'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
    $status  = in_array($_POST['status'] ?? '', ['publish','draft']) ? $_POST['status'] : 'publish';

    $gambar_name = null;
    try {
        $gambar_name = handle_upload($_FILES['gambar'] ?? [], '../assets/uploads/berita', ['jpg','jpeg','png','webp'], 3);
    } catch (RuntimeException $e) {
        $notif = 'Error: ' . $e->getMessage();
    }

    if ($judul !== '' && $isi !== '' && $notif === '') {
        if ($id_berita > 0) {
            // EDIT
            if ($gambar_name) {
                $old = $pdo->prepare("SELECT gambar FROM berita WHERE id_berita=:id"); $old->execute(['id'=>$id_berita]); $oldFile = $old->fetchColumn();
                if ($oldFile && file_exists('../assets/uploads/berita/'.$oldFile)) unlink('../assets/uploads/berita/'.$oldFile);
                $stmt = $pdo->prepare("UPDATE berita SET judul=:judul, isi=:isi, kategori=:kategori, penulis=:penulis, tanggal=:tanggal, status=:status, gambar=:gambar WHERE id_berita=:id");
                $stmt->execute(['judul'=>$judul,'isi'=>$isi,'kategori'=>$kategori,'penulis'=>$penulis,'tanggal'=>$tanggal,'status'=>$status,'gambar'=>$gambar_name,'id'=>$id_berita]);
            } else {
                $stmt = $pdo->prepare("UPDATE berita SET judul=:judul, isi=:isi, kategori=:kategori, penulis=:penulis, tanggal=:tanggal, status=:status WHERE id_berita=:id");
                $stmt->execute(['judul'=>$judul,'isi'=>$isi,'kategori'=>$kategori,'penulis'=>$penulis,'tanggal'=>$tanggal,'status'=>$status,'id'=>$id_berita]);
            }
            $notif = 'Berita berhasil diperbarui.';
        } else {
            // TAMBAH
            $slug = make_slug($judul);
            $stmt = $pdo->prepare("INSERT INTO berita (id_admin, judul, slug, gambar, isi, kategori, penulis, status, tanggal) VALUES (:id_admin,:judul,:slug,:gambar,:isi,:kategori,:penulis,:status,:tanggal)");
            $stmt->execute([
                'id_admin'=>$_SESSION['admin_id'], 'judul'=>$judul, 'slug'=>$slug, 'gambar'=>$gambar_name,
                'isi'=>$isi, 'kategori'=>$kategori, 'penulis'=>$penulis, 'status'=>$status, 'tanggal'=>$tanggal,
            ]);
            $notif = 'Berita berhasil ditambahkan.';
        }
    } elseif ($notif === '') {
        $notif = 'Judul dan isi berita wajib diisi.';
    }
}

$berita_list = $pdo->query("SELECT * FROM berita ORDER BY created_at DESC")->fetchAll();

require_once 'includes/admin-header.php';
?>

<?php if ($notif): ?>
<div class="alert alert-info alert-dismissible fade show alert-auto-dismiss" role="alert"><?= clean($notif) ?>
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-newspaper"></i> Daftar Berita</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalBerita" onclick="resetFormBerita()"><i class="fa-solid fa-plus"></i> Tambah Berita</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Dilihat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($berita_list)): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada berita.</td></tr><?php endif; ?>
            <?php foreach ($berita_list as $b): ?>
                <tr>
                    <td><img src="../assets/uploads/berita/<?= clean($b['gambar'] ?: 'default.jpg') ?>" class="thumb" onerror="this.src='../assets/images/placeholder.jpg'"></td>
                    <td><?= clean($b['judul']) ?></td>
                    <td><?= clean($b['kategori']) ?></td>
                    <td><?= format_tanggal($b['tanggal']) ?></td>
                    <td><span class="badge-status-<?= $b['status']=='publish'?'aktif':'nonaktif' ?>"><?= clean($b['status']) ?></span></td>
                    <td><?= (int)$b['dilihat'] ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editBerita(<?= json_encode($b, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a href="?hapus=<?= $b['id_berita'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus berita ini?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH/EDIT -->
<div class="modal fade" id="modalBerita" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_berita" id="id_berita">
                <div class="modal-header"><h5 class="modal-title" id="modalBeritaTitle">Tambah Berita</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul *</label><input type="text" name="judul" id="f_judul" class="form-control" required></div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Kategori</label><input type="text" name="kategori" id="f_kategori" class="form-control" value="Umum"></div>
                        <div class="col-md-4"><label class="form-label">Penulis</label><input type="text" name="penulis" id="f_penulis" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" id="f_tanggal" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                    </div>
                    <div class="mb-3 mt-3"><label class="form-label">Gambar (kosongkan jika tidak diubah)</label><input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
                    <div class="mb-3"><label class="form-label">Isi Berita *</label><textarea name="isi" id="f_isi" class="form-control" rows="6" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Status</label>
                        <select name="status" id="f_status" class="form-select"><option value="publish">Publish</option><option value="draft">Draft</option></select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-emas-admin">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<script>
function resetFormBerita() {
    document.getElementById('modalBeritaTitle').textContent = 'Tambah Berita';
    document.getElementById('id_berita').value = '';
    document.getElementById('f_judul').value = '';
    document.getElementById('f_kategori').value = 'Umum';
    document.getElementById('f_penulis').value = '';
    document.getElementById('f_tanggal').value = '<?= date('Y-m-d') ?>';
    document.getElementById('f_isi').value = '';
    document.getElementById('f_status').value = 'publish';
}
function editBerita(data) {
    document.getElementById('modalBeritaTitle').textContent = 'Edit Berita';
    document.getElementById('id_berita').value = data.id_berita;
    document.getElementById('f_judul').value = data.judul;
    document.getElementById('f_kategori').value = data.kategori;
    document.getElementById('f_penulis').value = data.penulis;
    document.getElementById('f_tanggal').value = data.tanggal;
    document.getElementById('f_isi').value = data.isi;
    document.getElementById('f_status').value = data.status;
    new bootstrap.Modal(document.getElementById('modalBerita')).show();
}
</script>

<?php require_once 'includes/admin-footer.php'; ?>
