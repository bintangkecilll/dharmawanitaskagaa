<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah konstanta sudah didefinisikan sebelumnya
if (!defined('DB_HOST')) {
    // Konfigurasi Database
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'dharmawanita_db');
    
    // Konfigurasi Admin
    define('ADMIN_USERNAME', 'admin');
    define('ADMIN_PASSWORD', 'admin123');
    
    // Membuat koneksi
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
}
?>