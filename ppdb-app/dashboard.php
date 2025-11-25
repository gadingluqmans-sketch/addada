<?php
session_start();
include 'koneksi.php';

// Redirect jika belum login
if (!isset($_SESSION['id_pendaftar'])) {
    header("Location: index.php");
    exit();
}

$id_pendaftar = $_SESSION['id_pendaftar'];

// Ambil data pendaftar
$query_pendaftar = "SELECT * FROM pendaftar WHERE id = $id_pendaftar";
$result_pendaftar = mysqli_query($koneksi, $query_pendaftar);
$pendaftar = mysqli_fetch_assoc($result_pendaftar);

// Ambil data pembayaran terbaru
$query_pembayaran = "SELECT * FROM pembayaran WHERE id_pendaftar = $id_pendaftar ORDER BY tanggal DESC LIMIT 1";
$result_pembayaran = mysqli_query($koneksi, $query_pembayaran);
$pembayaran = mysqli_fetch_assoc($result_pembayaran);

// Tentukan status pembayaran
$status_pembayaran = "Belum Dibayar";
if ($pembayaran) {
    switch ($pembayaran['status']) {
        case 'pending':
            $status_pembayaran = "Menunggu Verifikasi";
            break;
        case 'approved':
            $status_pembayaran = "Lunas";
            break;
        case 'rejected':
            $status_pembayaran = "Ditolak / Upload ulang";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Dashboard Siswa</h1>
            <div class="user-info">
                <span>Halo, <?php echo htmlspecialchars($pendaftar['nama']); ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>

        <?php if (isset($_GET['pesan'])): ?>
        <div class="pesan <?php echo $_GET['status'] ?? ''; ?>">
            <?php echo htmlspecialchars($_GET['pesan']); ?>
        </div>
        <?php endif; ?>

        <div class="dashboard-content">
            <div class="card">
                <h2>Data Diri</h2>
                <div class="data-diri">
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($pendaftar['nama']); ?></p>
                    <p><strong>NISN:</strong> <?php echo htmlspecialchars($pendaftar['nisn']); ?></p>
                    <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></p>
                    <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($pendaftar['email']); ?></p>
                    <p><strong>No HP:</strong> <?php echo htmlspecialchars($pendaftar['no_hp']); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($pendaftar['alamat']); ?></p>
                </div>
            </div>

            <div class="card">
                <h2>Status Pembayaran</h2>
                <div class="status-pembayaran <?php echo strtolower(str_replace(' ', '-', $status_pembayaran)); ?>">
                    <?php echo $status_pembayaran; ?>
                </div>

                <?php if ($status_pembayaran == "Belum Dibayar" || $status_pembayaran == "Ditolak / Upload ulang"): ?>
                <div class="upload-section">
                    <h3>Upload Bukti Pembayaran</h3>
                    <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="bukti">Pilih File (JPG/PNG/PDF, maks. 2MB)</label>
                            <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>
                        <button type="submit" class="btn">Upload Bukti</button>
                    </form>
                </div>
                <?php elseif ($pembayaran && $pembayaran['bukti']): ?>
                <div class="bukti-section">
                    <h3>Bukti Pembayaran</h3>
                    <p>Tanggal Upload: <?php echo date('d-m-Y H:i', strtotime($pembayaran['tanggal'])); ?></p>
                    <a href="uploads/<?php echo $pembayaran['bukti']; ?>" target="_blank" class="btn">Lihat Bukti</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>