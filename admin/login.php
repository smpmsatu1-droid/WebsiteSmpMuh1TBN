<?php
/**
 * File: admin/login.php
 * Login admin dengan verifikasi password_hash(), proteksi CSRF, dan
 * pembatasan percobaan login (mitigasi brute force sederhana berbasis session).
 */
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/security.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
$_SESSION['login_last_attempt'] = $_SESSION['login_last_attempt'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // Batasi maksimal 5x percobaan dalam 60 detik terakhir
    if ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['login_last_attempt']) < 60) {
        $error = 'Terlalu banyak percobaan login. Silakan coba lagi dalam beberapa saat.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = :u AND status = 'aktif' LIMIT 1");
        $stmt->execute(['u' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true); // cegah session fixation
            $_SESSION['admin_id']    = $admin['id_admin'];
            $_SESSION['admin_nama']  = $admin['nama_lengkap'];
            $_SESSION['admin_level'] = $admin['level'];
            $_SESSION['login_attempts'] = 0;

            $upd = $pdo->prepare("UPDATE admin SET last_login = NOW() WHERE id_admin = :id");
            $upd->execute(['id' => $admin['id_admin']]);

            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['login_attempts']++;
            $_SESSION['login_last_attempt'] = time();
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMP Muhammadiyah 1 Tuban</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="../assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { font-family:'Poppins',sans-serif; min-height:100vh; display:flex; align-items:center;
               background: linear-gradient(135deg,#04482d,#0a6b3f); }
        .login-card { max-width: 420px; margin: auto; background:#fff; border-radius:18px; padding:45px 35px; box-shadow:0 25px 60px rgba(0,0,0,0.3); }
        .login-card img { width:70px; margin-bottom:14px; }
        .btn-login { background:linear-gradient(135deg,#d4af37,#f0d264); border:none; color:#04482d; font-weight:700; padding:11px; border-radius:10px; width:100%; }
        .btn-login:hover { opacity:0.9; color:#04482d; }
        .form-control { border-radius:10px; padding:11px 14px; }
        .form-control:focus { border-color:#0a6b3f; box-shadow:0 0 0 3px rgba(10,107,63,0.15); }
    </style>
</head>
<body>
<div class="container">
    <div class="login-card text-center">
        <img src="../assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
        <h4 class="fw-bold mb-1" style="color:#04482d;">Admin Panel</h4>
        <p class="text-muted small mb-4">SMP Muhammadiyah 1 Tuban</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= clean($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="text-start">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-login"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
        </form>
        <a href="../index.php" class="d-block mt-4 small text-muted"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a>
    </div>
</div>
</body>
</html>
