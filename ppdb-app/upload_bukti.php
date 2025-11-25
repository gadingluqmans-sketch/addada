<?php
session_start();
include 'koneksi.php';
include 'config/fonte.php';
include 'config/wa_templates.php';

// Redirect jika belum login
if (!isset($_SESSION['id_pendaftar'])) {
    header("Location: index.php");
    exit();
}

$id_pendaftar = $_SESSION['id_pendaftar'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug: Cek apakah file terupload
    error_log("Upload attempt - Files: " . print_r($_FILES, true));
    
    // Validasi file
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    // Cek apakah file diupload
    if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] != UPLOAD_ERR_OK) {
        $error_msg = "Terjadi kesalahan saat upload file. Error code: " . $_FILES['bukti']['error'];
        error_log($error_msg);
        header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
        exit();
    }
    
    $file_type = $_FILES['bukti']['type'];
    $file_size = $_FILES['bukti']['size'];
    $file_name = $_FILES['bukti']['name'];
    
    // Validasi tipe file
    if (!in_array($file_type, $allowed_types)) {
        $error_msg = "Format file tidak didukung. Gunakan JPG, PNG, atau PDF. File yang diupload: " . $file_type;
        error_log($error_msg);
        header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
        exit();
    }
    
    // Validasi ukuran file
    if ($file_size > $max_size) {
        $error_msg = "Ukuran file terlalu besar. Maksimal 2MB. File yang diupload: " . round($file_size/1024/1024, 2) . "MB";
        error_log($error_msg);
        header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
        exit();
    }
    
    // Generate nama file unik
    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
    $new_filename = uniqid() . '_' . $id_pendaftar . '.' . $file_extension;
    $upload_dir = 'uploads/';
    $upload_path = $upload_dir . $new_filename;
    
    // Debug: Cek path
    error_log("Upload path: " . $upload_path);
    error_log("Upload dir exists: " . (is_dir($upload_dir) ? 'YES' : 'NO'));
    error_log("Upload dir writable: " . (is_writable($upload_dir) ? 'YES' : 'NO'));
    
    // Pastikan folder uploads ada dan writable
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            $error_msg = "Gagal membuat folder uploads";
            error_log($error_msg);
            header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
            exit();
        }
    }
    
    // Cek jika folder writable
    if (!is_writable($upload_dir)) {
        // Coba set permission
        if (!chmod($upload_dir, 0755)) {
            $error_msg = "Folder uploads tidak writable";
            error_log($error_msg);
            header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
            exit();
        }
    }
    
    // Upload file
    if (move_uploaded_file($_FILES['bukti']['tmp_name'], $upload_path)) {
        error_log("File successfully moved to: " . $upload_path);
        
        // Simpan data pembayaran
        $tanggal = date('Y-m-d H:i:s');
        $jumlah = 250000; // Contoh nominal biaya pendaftaran
        
        $query = "INSERT INTO pembayaran (id_pendaftar, tanggal, jumlah, bukti, status) 
                  VALUES ($id_pendaftar, '$tanggal', $jumlah, '$new_filename', 'pending')";
        
        if (mysqli_query($koneksi, $query)) {
            error_log("Payment record inserted successfully");
            
            // =============================================
            // KIRIM NOTIFIKASI WHATSAPP
            // =============================================
            
            try {
                // 1. Dapatkan data siswa
                $query_siswa = "SELECT nama, nisn, no_hp FROM pendaftar WHERE id = $id_pendaftar";
                $result_siswa = mysqli_query($koneksi, $query_siswa);
                
                if ($result_siswa && mysqli_num_rows($result_siswa) > 0) {
                    $siswa = mysqli_fetch_assoc($result_siswa);
                    
                    // 2. Kirim notifikasi ke ADMIN
                    $fonte = new FonteWA();
                    $admin_phone = $fonte->getAdminNumber();
                    
                    $message_to_admin = WATemplates::uploadNotificationToAdmin(
                        $siswa['nama'], 
                        $siswa['nisn']
                    );
                    
                    $wa_sent_admin = $fonte->sendMessage($admin_phone, $message_to_admin);
                    error_log("WA to admin: " . ($wa_sent_admin ? 'SUCCESS' : 'FAILED'));
                    
                    // 3. Kirim konfirmasi ke SISWA
                    if (!empty($siswa['no_hp'])) {
                        $formatted_phone = $fonte->formatPhone($siswa['no_hp']);
                        $message_to_siswa = WATemplates::uploadSuccessToSiswa($siswa['nama']);
                        
                        $wa_sent_siswa = $fonte->sendMessage($formatted_phone, $message_to_siswa);
                        error_log("WA to student: " . ($wa_sent_siswa ? 'SUCCESS' : 'FAILED'));
                    }
                } else {
                    error_log("Student data not found for ID: " . $id_pendaftar);
                }
            } catch (Exception $e) {
                error_log("Error sending WA notification: " . $e->getMessage());
                // Jangan gagalkan upload karena error WA
            }
            
            header("Location: dashboard.php?pesan=Bukti pembayaran berhasil diupload&status=success");
            
        } else {
            $error_msg = "Gagal menyimpan data ke database: " . mysqli_error($koneksi);
            error_log($error_msg);
            // Hapus file jika gagal menyimpan ke database
            if (file_exists($upload_path)) {
                unlink($upload_path);
            }
            header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
        }
    } else {
        $error_msg = "Gagal mengupload file. Pastikan folder uploads ada dan writable.";
        error_log($error_msg);
        error_log("Tmp file: " . $_FILES['bukti']['tmp_name']);
        error_log("Target path: " . $upload_path);
        header("Location: dashboard.php?pesan=" . urlencode($error_msg) . "&status=error");
    }
} else {
    header("Location: dashboard.php");
}
?>