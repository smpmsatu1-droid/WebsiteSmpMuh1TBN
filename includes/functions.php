<?php
/**
 * File: includes/functions.php
 * Fungsi umum yang dipakai berulang kali di halaman publik.
 * Wajib di-include SETELAH config/database.php & config/security.php
 */

/** Ambil satu baris data profil sekolah (row tunggal) */
function get_profil(PDO $pdo): array {
    static $profil = null;
    if ($profil === null) {
        $stmt = $pdo->query("SELECT * FROM profil ORDER BY id_profil DESC LIMIT 1");
        $profil = $stmt->fetch() ?: [];
    }
    return $profil;
}

/** Format tanggal Indonesia, contoh: 14 Juli 2026 */
function format_tanggal(string $tanggal): string {
    $bulan = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
              '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[date('m', $ts)] . ' ' . date('Y', $ts);
}

/** Potong teks sepanjang $limit karakter, tambahkan elipsis */
function excerpt(string $text, int $limit = 150): string {
    $text = strip_tags($text);
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . '...';
}

/** Pagination sederhana: hitung total halaman */
function total_halaman(int $total_data, int $per_halaman): int {
    return (int) ceil($total_data / max($per_halaman, 1));
}

/** Upload file dengan validasi tipe & ukuran, mengembalikan nama file baru atau null jika gagal/kosong */
function handle_upload(array $file, string $target_dir, array $allowed_ext, int $max_size_mb = 2): ?string {
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Terjadi kesalahan saat mengunggah file.');
    }
    if ($file['size'] > $max_size_mb * 1024 * 1024) {
        throw new RuntimeException("Ukuran file melebihi batas maksimal {$max_size_mb}MB.");
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan. Ekstensi yang diizinkan: ' . implode(', ', $allowed_ext));
    }
    // Validasi MIME asli file (bukan hanya ekstensi) untuk gambar
    $imageExts = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $imageExts, true)) {
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            throw new RuntimeException('File yang diunggah bukan gambar yang valid.');
        }
    }
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = rtrim($target_dir, '/') . '/' . $newName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Gagal memindahkan file yang diunggah.');
    }
    return $newName;
}

/** Hasilkan breadcrumb HTML sederhana */
function breadcrumb(string $current, string $current_url = '#'): string {
    $base = BASE_URL;
    return '
    <nav aria-label="breadcrumb" class="breadcrumb-nav" data-aos="fade-up">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="' . $base . '/index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">' . clean($current) . '</li>
        </ol>
    </nav>';
}
