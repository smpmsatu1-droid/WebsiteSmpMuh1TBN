<?php
/**
 * File: config/database.php
 * Fungsi: Membuat koneksi ke database MySQL menggunakan PDO (PHP Data Objects)
 * PDO dipilih karena mendukung Prepared Statement secara native (anti SQL Injection)
 */

$DB_HOST = 'localhost';
$DB_NAME = 'db_smpmuh1tuban';
$DB_USER = 'root';
$DB_PASS = '';       // sesuaikan dengan password MySQL Anda (XAMPP default kosong)
$DB_CHARSET = 'utf8mb4';

try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // gunakan native prepared statement
    ];
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
