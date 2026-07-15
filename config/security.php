<?php
/**
 * File: config/security.php
 * Fungsi: Kumpulan helper keamanan
 *  - Session management aman
 *  - CSRF Token generator & validator
 *  - Sanitasi input (proteksi XSS)
 *  - Helper cek login admin
 */

if (session_status() === PHP_SESSION_NONE) {
    // Pengaturan cookie session yang lebih aman
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // cookie tidak bisa diakses javascript (mitigasi XSS)
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Membuat / mengambil CSRF token yang tersimpan di session */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Menampilkan input hidden CSRF token untuk ditaruh di dalam <form> */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/** Validasi CSRF token dari data POST, hentikan proses jika tidak valid */
function csrf_verify(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
    }
}

/** Sanitasi string output agar aman dari XSS */
function clean(?string $data): string {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Cek apakah admin sudah login */
function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

/** Wajibkan login admin, redirect ke halaman login jika belum */
function require_admin_login(): void {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/** Membuat slug dari judul (untuk URL berita) */
function make_slug(string $string): string {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-') . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
}
