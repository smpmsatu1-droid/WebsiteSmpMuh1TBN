<?php
/**
 * File: includes/header.php
 * Berisi tag <head> lengkap dengan SEO meta tags, favicon, Open Graph, dan CSS.
 * Variabel yang bisa di-set sebelum include file ini:
 *   $page_title       -> judul halaman
 *   $page_description -> meta description
 *   $page_image       -> gambar untuk og:image (opsional)
 */
if (!defined('BASE_URL')) define('BASE_URL', '');
$page_title       = $page_title ?? 'SMP Muhammadiyah 1 Tuban';
$page_description = $page_description ?? 'Website resmi SMP Muhammadiyah 1 Tuban - Unggul dalam Prestasi, Berakhlak Mulia.';
$page_image       = $page_image ?? BASE_URL . '/assets/images/logo.png';
$current_url      = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ===== SEO META TAGS ===== -->
    <title><?= clean($page_title) ?></title>
    <meta name="description" content="<?= clean($page_description) ?>">
    <meta name="keywords" content="SMP Muhammadiyah 1 Tuban, sekolah muhammadiyah tuban, ppdb tuban, smp swasta tuban">
    <meta name="author" content="SMP Muhammadiyah 1 Tuban">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= clean($current_url) ?>">

    <!-- ===== OPEN GRAPH / SOCIAL SHARE ===== -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= clean($page_title) ?>">
    <meta property="og:description" content="<?= clean($page_description) ?>">
    <meta property="og:image" content="<?= clean($page_image) ?>">
    <meta property="og:url" content="<?= clean($current_url) ?>">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= clean($page_title) ?>">
    <meta name="twitter:description" content="<?= clean($page_description) ?>">
    <meta name="twitter:image" content="<?= clean($page_image) ?>">

    <!-- ===== FAVICON ===== -->
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/assets/images/favicon.png">

    <!-- ===== FONTS ===== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- ===== BOOTSTRAP 5 ===== -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ===== FONT AWESOME ===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- ===== AOS ANIMATION ===== -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- ===== CUSTOM STYLE ===== -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- ===== LOADING SCREEN ===== -->
<div id="loading-screen">
    <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo SMP Muhammadiyah 1 Tuban" onerror="this.style.display='none'">
    <div class="spinner-border" role="status"><span class="visually-hidden">Memuat...</span></div>
</div>
