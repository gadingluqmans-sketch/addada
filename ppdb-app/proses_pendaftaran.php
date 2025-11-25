<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah NISN atau email sudah terdaftar
    $cek = "SELECT * FROM pendaftar WHERE nisn='$nisn' OR email='$email'";
    $result = mysqli_query($koneksi, $cek);

    if (mysqli_num_rows($result) > 0) {
        header("Location: index.php?pesan=NISN atau Email sudah terdaftar&status=error");
        exit();
    }

    // Simpan data pendaftar
    $query = "INSERT INTO pendaftar (nama, nisn, jenis_kelamin, asal_sekolah, email, no_hp, alamat, password) 
              VALUES ('$nama', '$nisn', '$jenis_kelamin', '$asal_sekolah', '$email', '$no_hp', '$alamat', '$password')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=Pendaftaran berhasil! Silakan login&status=success");
    } else {
        header("Location: index.php?pesan=Terjadi kesalahan. Silakan coba lagi&status=error");
    }
}
?>