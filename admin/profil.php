<?php
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Kelola Profil Sekolah';
$notif = '';
$profil = get_profil($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $fields = ['nama_sekolah','npsn','motto','sejarah','visi','misi','sambutan_kepsek','nama_kepsek',
               'akreditasi','alamat','telepon','whatsapp','email','facebook','instagram','youtube','tiktok','maps_embed'];
    $data = [];
    foreach ($fields as $f) { $data[$f] = trim($_POST[$f] ?? ''); }
    $data['fasilitas'] = trim($_POST['fasilitas'] ?? '');
    $data['jumlah_siswa'] = (int) ($_POST['jumlah_siswa'] ?? 0);
    $data['jumlah_guru'] = (int) ($_POST['jumlah_guru'] ?? 0);
    $data['jumlah_prestasi'] = (int) ($_POST['jumlah_prestasi'] ?? 0);
    $data['jumlah_ekskul'] = (int) ($_POST['jumlah_ekskul'] ?? 0);

    // Upload opsional
    try {
        $logo = handle_upload($_FILES['logo'] ?? [], '../assets/images', ['jpg','jpeg','png'], 1);
        $foto_kepsek = handle_upload($_FILES['foto_kepsek'] ?? [], '../assets/uploads/guru', ['jpg','jpeg','png'], 2);
        $struktur = handle_upload($_FILES['struktur_organisasi'] ?? [], '../assets/uploads/guru', ['jpg','jpeg','png'], 3);

        $sql = "UPDATE profil SET " . implode(', ', array_map(fn($f) => "$f = :$f", $fields)) . ",
                fasilitas=:fasilitas, jumlah_siswa=:jumlah_siswa, jumlah_guru=:jumlah_guru,
                jumlah_prestasi=:jumlah_prestasi, jumlah_ekskul=:jumlah_ekskul";
        if ($logo) { $sql .= ", logo=:logo"; $data['logo'] = $logo; }
        if ($foto_kepsek) { $sql .= ", foto_kepsek=:foto_kepsek"; $data['foto_kepsek'] = $foto_kepsek; }
        if ($struktur) { $sql .= ", struktur_organisasi=:struktur_organisasi"; $data['struktur_organisasi'] = $struktur; }
        $sql .= " WHERE id_profil = :id";
        $data['id'] = $profil['id_profil'];

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        $notif = 'Profil sekolah berhasil diperbarui.';
        $profil = get_profil($pdo); // refresh (note: static cache di functions.php, jadi query ulang manual)
        $refresh = $pdo->query("SELECT * FROM profil ORDER BY id_profil DESC LIMIT 1")->fetch();
        if ($refresh) $profil = $refresh;
    } catch (RuntimeException $e) {
        $notif = 'Error: ' . $e->getMessage();
    }
}

require_once 'includes/admin-header.php';
?>
<?php if ($notif): ?><div class="alert alert-info alert-dismissible fade show alert-auto-dismiss"><?= clean($notif) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-school"></i> Informasi Umum</div>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Nama Sekolah</label><input type="text" name="nama_sekolah" class="form-control" value="<?= clean($profil['nama_sekolah'] ?? '') ?>"></div>
                    <div class="col-md-4"><label class="form-label">NPSN</label><input type="text" name="npsn" class="form-control" value="<?= clean($profil['npsn'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label">Motto</label><input type="text" name="motto" class="form-control" value="<?= clean($profil['motto'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label">Akreditasi</label><input type="text" name="akreditasi" class="form-control" value="<?= clean($profil['akreditasi'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label">Nama Kepala Sekolah</label><input type="text" name="nama_kepsek" class="form-control" value="<?= clean($profil['nama_kepsek'] ?? '') ?>"></div>
                </div>
            </div>

            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-book"></i> Sejarah, Visi & Misi</div>
                <div class="mb-3"><label class="form-label">Sejarah</label><textarea name="sejarah" class="form-control" rows="4"><?= clean($profil['sejarah'] ?? '') ?></textarea></div>
                <div class="mb-3"><label class="form-label">Visi</label><textarea name="visi" class="form-control" rows="2"><?= clean($profil['visi'] ?? '') ?></textarea></div>
                <div class="mb-0"><label class="form-label">Misi (satu poin per baris)</label><textarea name="misi" class="form-control" rows="4"><?= clean($profil['misi'] ?? '') ?></textarea></div>
            </div>

            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-comment"></i> Sambutan Kepala Sekolah</div>
                <textarea name="sambutan_kepsek" class="form-control" rows="5"><?= clean($profil['sambutan_kepsek'] ?? '') ?></textarea>
                <label class="form-label mt-3">Foto Kepala Sekolah</label>
                <input type="file" name="foto_kepsek" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-building-columns"></i> Fasilitas & Struktur Organisasi</div>
                <div class="mb-3"><label class="form-label">Fasilitas (satu item per baris)</label><textarea name="fasilitas" class="form-control" rows="5"><?= clean($profil['fasilitas'] ?? '') ?></textarea></div>
                <label class="form-label">Gambar Struktur Organisasi</label>
                <input type="file" name="struktur_organisasi" class="form-control" accept=".jpg,.jpeg,.png">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-image"></i> Logo Sekolah</div>
                <img src="../assets/images/<?= clean($profil['logo'] ?: 'logo.png') ?>" class="img-fluid mb-3 rounded" style="max-height:120px;" onerror="this.src='../assets/images/placeholder.jpg'">
                <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-chart-simple"></i> Statistik Beranda</div>
                <div class="row g-3">
                    <div class="col-6"><label class="form-label">Jumlah Siswa</label><input type="number" name="jumlah_siswa" class="form-control" value="<?= (int)($profil['jumlah_siswa'] ?? 0) ?>"></div>
                    <div class="col-6"><label class="form-label">Jumlah Guru</label><input type="number" name="jumlah_guru" class="form-control" value="<?= (int)($profil['jumlah_guru'] ?? 0) ?>"></div>
                    <div class="col-6"><label class="form-label">Jumlah Prestasi</label><input type="number" name="jumlah_prestasi" class="form-control" value="<?= (int)($profil['jumlah_prestasi'] ?? 0) ?>"></div>
                    <div class="col-6"><label class="form-label">Jumlah Ekskul</label><input type="number" name="jumlah_ekskul" class="form-control" value="<?= (int)($profil['jumlah_ekskul'] ?? 0) ?>"></div>
                </div>
            </div>

            <div class="panel mb-4">
                <div class="panel-title"><i class="fa-solid fa-address-book"></i> Kontak & Sosial Media</div>
                <div class="mb-2"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= clean($profil['alamat'] ?? '') ?></textarea></div>
                <div class="mb-2"><label class="form-label">Telepon</label><input type="text" name="telepon" class="form-control" value="<?= clean($profil['telepon'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">WhatsApp (format 62...)</label><input type="text" name="whatsapp" class="form-control" value="<?= clean($profil['whatsapp'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= clean($profil['email'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">Facebook</label><input type="text" name="facebook" class="form-control" value="<?= clean($profil['facebook'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">Instagram</label><input type="text" name="instagram" class="form-control" value="<?= clean($profil['instagram'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">YouTube</label><input type="text" name="youtube" class="form-control" value="<?= clean($profil['youtube'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label">TikTok</label><input type="text" name="tiktok" class="form-control" value="<?= clean($profil['tiktok'] ?? '') ?>"></div>
                <div class="mb-0"><label class="form-label">Google Maps Embed (iframe)</label><textarea name="maps_embed" class="form-control" rows="2" placeholder="<iframe src=...></iframe>"><?= clean($profil['maps_embed'] ?? '') ?></textarea></div>
            </div>

            <button type="submit" class="btn btn-emas-admin w-100 py-2"><i class="fa-solid fa-floppy-disk"></i> Simpan Semua Perubahan</button>
        </div>
    </div>
</form>
<?php require_once 'includes/admin-footer.php'; ?>
