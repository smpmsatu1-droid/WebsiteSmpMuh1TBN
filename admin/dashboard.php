<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Dashboard';

$total_siswa   = (int) $pdo->query("SELECT COUNT(*) FROM siswa WHERE status='aktif'")->fetchColumn();
$total_guru    = (int) $pdo->query("SELECT COUNT(*) FROM guru WHERE jenis='guru' AND status='aktif'")->fetchColumn();
$total_berita  = (int) $pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn();
$total_ppdb    = (int) $pdo->query("SELECT COUNT(*) FROM ppdb")->fetchColumn();
$ppdb_pending  = (int) $pdo->query("SELECT COUNT(*) FROM ppdb WHERE status='menunggu'")->fetchColumn();
$pesan_baru    = (int) $pdo->query("SELECT COUNT(*) FROM kontak WHERE status='belum_dibaca'")->fetchColumn();

$berita_terbaru = $pdo->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 5")->fetchAll();
$ppdb_terbaru   = $pdo->query("SELECT * FROM ppdb ORDER BY created_at DESC LIMIT 5")->fetchAll();
$pesan_terbaru  = $pdo->query("SELECT * FROM kontak ORDER BY created_at DESC LIMIT 5")->fetchAll();

require_once 'includes/admin-header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon" style="background:#0a6b3f;"><i class="fa-solid fa-user-graduate"></i></div>
            <div><h3><?= $total_siswa ?></h3><p>Siswa Aktif</p></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon" style="background:#d4af37;"><i class="fa-solid fa-chalkboard-user"></i></div>
            <div><h3><?= $total_guru ?></h3><p>Guru Aktif</p></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon" style="background:#0d6efd;"><i class="fa-solid fa-newspaper"></i></div>
            <div><h3><?= $total_berita ?></h3><p>Total Berita</p></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon" style="background:#dc3545;"><i class="fa-solid fa-file-signature"></i></div>
            <div><h3><?= $total_ppdb ?></h3><p>Pendaftar PPDB (<?= $ppdb_pending ?> menunggu)</p></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-title"><i class="fa-solid fa-newspaper"></i> Berita Terbaru</div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Judul</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if (empty($berita_terbaru)): ?><tr><td colspan="2" class="text-center text-muted">Belum ada berita</td></tr><?php endif; ?>
                    <?php foreach ($berita_terbaru as $b): ?>
                        <tr><td><?= clean($b['judul']) ?></td><td><?= format_tanggal($b['tanggal']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-title"><i class="fa-solid fa-file-signature"></i> Pendaftar PPDB Terbaru</div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Nama</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($ppdb_terbaru)): ?><tr><td colspan="2" class="text-center text-muted">Belum ada pendaftar</td></tr><?php endif; ?>
                    <?php foreach ($ppdb_terbaru as $p): ?>
                        <tr><td><?= clean($p['nama']) ?></td><td><span class="badge-status-pending"><?= clean($p['status']) ?></span></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="panel">
            <div class="panel-title"><i class="fa-solid fa-envelope"></i> Pesan Masuk Terbaru (<?= $pesan_baru ?> belum dibaca)</div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if (empty($pesan_terbaru)): ?><tr><td colspan="4" class="text-center text-muted">Belum ada pesan</td></tr><?php endif; ?>
                    <?php foreach ($pesan_terbaru as $p): ?>
                        <tr><td><?= clean($p['nama']) ?></td><td><?= clean($p['email']) ?></td><td><?= clean($p['subjek'] ?: '-') ?></td><td><?= clean($p['created_at']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
