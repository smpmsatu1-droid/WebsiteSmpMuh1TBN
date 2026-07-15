<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

if (($_SESSION['admin_level'] ?? '') !== 'superadmin') {
    die('Akses ditolak. Hanya superadmin yang dapat mengakses halaman ini.');
}

$page_title = 'Kelola User Admin';
$notif = '';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($id !== (int) $_SESSION['admin_id']) {
        $pdo->prepare("DELETE FROM admin WHERE id_admin=:id")->execute(['id'=>$id]);
        $notif = 'User admin berhasil dihapus.';
    } else {
        $notif = 'Anda tidak dapat menghapus akun yang sedang digunakan.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id_admin'] ?? 0);
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $level = in_array($_POST['level'] ?? '', ['admin','superadmin']) ? $_POST['level'] : 'admin';
    $status = in_array($_POST['status'] ?? '', ['aktif','nonaktif']) ? $_POST['status'] : 'aktif';
    $password = $_POST['password'] ?? '';

    if ($nama !== '' && $username !== '') {
        try {
            if ($id > 0) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("UPDATE admin SET nama_lengkap=:nama,username=:username,email=:email,level=:level,status=:status,password=:password WHERE id_admin=:id");
                    $stmt->execute(compact('nama','username','email','level','status') + ['password'=>$hash,'id'=>$id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE admin SET nama_lengkap=:nama,username=:username,email=:email,level=:level,status=:status WHERE id_admin=:id");
                    $stmt->execute(compact('nama','username','email','level','status') + ['id'=>$id]);
                }
                $notif = 'User admin berhasil diperbarui.';
            } else {
                if ($password === '') { $notif = 'Password wajib diisi untuk user baru.'; }
                else {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("INSERT INTO admin (nama_lengkap,username,email,level,status,password) VALUES (:nama,:username,:email,:level,:status,:password)");
                    $stmt->execute(compact('nama','username','email','level','status') + ['password'=>$hash]);
                    $notif = 'User admin berhasil ditambahkan.';
                }
            }
        } catch (PDOException $e) {
            $notif = ($e->getCode() == 23000) ? 'Username sudah digunakan.' : 'Terjadi kesalahan database.';
        }
    } else { $notif = 'Nama dan username wajib diisi.'; }
}

$list = $pdo->query("SELECT id_admin, nama_lengkap, username, email, level, status, last_login FROM admin ORDER BY id_admin ASC")->fetchAll();
require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="panel-title mb-0"><i class="fa-solid fa-user-shield"></i> Data User Admin</div>
        <button class="btn btn-emas-admin rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalUser" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Tambah User</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Level</th><th>Status</th><th>Login Terakhir</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($list as $u): ?>
                <tr>
                    <td><?= clean($u['nama_lengkap']) ?></td>
                    <td><?= clean($u['username']) ?></td>
                    <td><?= clean($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= clean($u['level']) ?></span></td>
                    <td><span class="badge-status-<?= $u['status'] ?>"><?= clean($u['status']) ?></span></td>
                    <td><?= clean($u['last_login'] ?: '-') ?></td>
                    <td>
                        <button class="btn btn-sm btn-hijau-admin" onclick='editData(<?= json_encode($u, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <?php if ($u['id_admin'] != $_SESSION['admin_id']): ?>
                        <a href="?hapus=<?= $u['id_admin'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?');"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_admin" id="id_admin">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah User Admin</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" id="f_nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Username *</label><input type="text" name="username" id="f_username" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" id="f_email" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Password <span id="passHint" class="text-muted small">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" class="form-control" minlength="6"></div>
                    <div class="mb-3"><label class="form-label">Level</label>
                        <select name="level" id="f_level" class="form-select"><option value="admin">Admin</option><option value="superadmin">Superadmin</option></select>
                    </div>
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
    document.getElementById('modalTitle').textContent = 'Tambah User Admin';
    ['id_admin','f_nama','f_username','f_email'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f_level').value = 'admin';
    document.getElementById('f_status').value = 'aktif';
}
function editData(d) {
    document.getElementById('modalTitle').textContent = 'Edit User Admin';
    document.getElementById('id_admin').value = d.id_admin;
    document.getElementById('f_nama').value = d.nama_lengkap;
    document.getElementById('f_username').value = d.username;
    document.getElementById('f_email').value = d.email;
    document.getElementById('f_level').value = d.level;
    document.getElementById('f_status').value = d.status;
    new bootstrap.Modal(document.getElementById('modalUser')).show();
}
</script>
<?php require_once 'includes/admin-footer.php'; ?>
