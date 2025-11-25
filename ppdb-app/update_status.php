<?php
session_start();
include 'koneksi.php';
include 'config/fonte.php';
include 'config/wa_templates.php';

// Simple admin authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pendaftar = mysqli_real_escape_string($koneksi, $_POST['id_pendaftar']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    // Update status pembayaran
    $query = "UPDATE pembayaran 
              SET status = '$status' 
              WHERE id_pendaftar = $id_pendaftar 
              AND tanggal = (SELECT MAX(tanggal) FROM pembayaran WHERE id_pendaftar = $id_pendaftar)";
    
    if (mysqli_query($koneksi, $query)) {
        
        // =============================================
        // KIRIM NOTIFIKASI STATUS KE SISWA
        // =============================================
        
        // 1. Dapatkan data siswa
        $query_siswa = "SELECT nama, no_hp FROM pendaftar WHERE id = $id_pendaftar";
        $result_siswa = mysqli_query($koneksi, $query_siswa);
        $siswa = mysqli_fetch_assoc($result_siswa);
        
        // 2. Kirim notifikasi WhatsApp berdasarkan status
        $fonte = new FonteWA();
        
        if (!empty($siswa['no_hp'])) {
            $formatted_phone = $fonte->formatPhone($siswa['no_hp']);
            
            switch ($status) {
                case 'approved':
                    $message = WATemplates::statusApprovedToSiswa($siswa['nama']);
                    break;
                    
                case 'rejected':
                    $message = WATemplates::statusRejectedToSiswa($siswa['nama']);
                    break;
                    
                case 'pending':
                    // Tidak perlu kirim notifikasi untuk status pending
                    $message = null;
                    break;
            }
            
            if ($message) {
                $fonte->sendMessage($formatted_phone, $message);
            }
        }
        
        header("Location: admin.php?pesan=Status berhasil diupdate&status=success");
        
    } else {
        header("Location: admin.php?pesan=Gagal mengupdate status&status=error");
    }
}
?>