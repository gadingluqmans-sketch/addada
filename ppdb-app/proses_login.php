<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_id = mysqli_real_escape_string($koneksi, $_POST['login_id']);
    $password = $_POST['login_password'];

    // Cek apakah login dengan NISN atau email
    $query = "SELECT * FROM pendaftar WHERE nisn='$login_id' OR email='$login_id'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['id_pendaftar'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            header("Location: dashboard.php");
            exit();
        }
    }

    header("Location: index.php?pesan=NISN/Email atau password salah&status=error");
    exit();
}
?>