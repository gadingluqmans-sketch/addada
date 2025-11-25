<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "ppdb_db";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Buat folder uploads jika belum ada
$upload_dir = __DIR__ . '/uploads';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        die('Gagal membuat folder uploads');
    }
}

// Cek apakah folder writable
if (!is_writable($upload_dir)) {
    // Coba set permission
    if (!chmod($upload_dir, 0755)) {
        // Jika tidak bisa set permission, tampilkan pesan error
        error_log('Folder uploads tidak writable. Silakan atur permission folder uploads menjadi 755 atau 777.');
    }
}
?>