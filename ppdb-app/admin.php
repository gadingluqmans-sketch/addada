<?php
session_start();
include 'koneksi.php';

// Debug session
error_log("Admin access attempt - Session: " . print_r($_SESSION, true));

// Simple admin authentication
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    error_log("Admin access DENIED - Redirecting to login");
    header("Location: login_admin.php");
    exit();
}

error_log("Admin access GRANTED for: " . ($_SESSION['admin_username'] ?? 'unknown'));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PPDB</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Admin PPDB</h1>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                <a href="admin_settings.php" class="btn">Settings</a>
                <a href="logout.php?from=admin" class="btn-logout">Logout</a>
            </div>
        </header>

        <!-- Debug info (hapus di production) -->
        <div style="background: #fff3cd; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <strong>Debug Info:</strong> Session working correctly |
            <a href="admin_bypass.php" style="color: #856404;">Reset Session</a>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
        <div class="pesan <?php echo $_GET['status'] ?? ''; ?>">
            <?php echo htmlspecialchars($_GET['pesan']); ?>
        </div>
        <?php endif; ?>

        <!-- Konten admin selanjutnya... -->
        <?php
        // Ambil semua data pendaftar beserta status pembayaran terbaru
        $query = "SELECT p.*, 
                  (SELECT status FROM pembayaran WHERE id_pendaftar = p.id ORDER BY tanggal DESC LIMIT 1) as status_pembayaran,
                  (SELECT bukti FROM pembayaran WHERE id_pendaftar = p.id ORDER BY tanggal DESC LIMIT 1) as bukti_pembayaran
                  FROM pendaftar p ORDER BY p.id DESC";
        $result = mysqli_query($koneksi, $query);
        
        if (!$result) {
            echo "<div class='pesan error'>Error: " . mysqli_error($koneksi) . "</div>";
        }
        ?>

        <div class="admin-content">
            <h2>Daftar Pendaftar (Total: <?php echo mysqli_num_rows($result); ?>)</h2>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Status Pembayaran</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                            <td>
                                <?php 
                                $status_text = "Belum Bayar";
                                $status_class = "belum-dibayar";
                                if ($row['status_pembayaran']) {
                                    switch ($row['status_pembayaran']) {
                                        case 'pending':
                                            $status_text = "Menunggu Verifikasi";
                                            $status_class = "menunggu-verifikasi";
                                            break;
                                        case 'approved':
                                            $status_text = "Lunas";
                                            $status_class = "lunas";
                                            break;
                                        case 'rejected':
                                            $status_text = "Ditolak";
                                            $status_class = "ditolak";
                                            break;
                                    }
                                }
                                ?>
                                <span class="status-pembayaran <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($row['bukti_pembayaran'])): ?>
                                <a href="uploads/<?php echo $row['bukti_pembayaran']; ?>" target="_blank"
                                    class="btn-small">Lihat Bukti</a>
                                <?php else: ?>
                                <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status_pembayaran']): ?>
                                <form action="update_status.php" method="POST" class="status-form">
                                    <input type="hidden" name="id_pendaftar" value="<?php echo $row['id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pending"
                                            <?php echo $row['status_pembayaran'] == 'pending' ? 'selected' : ''; ?>>
                                            Pending</option>
                                        <option value="approved"
                                            <?php echo $row['status_pembayaran'] == 'approved' ? 'selected' : ''; ?>>
                                            Approved</option>
                                        <option value="rejected"
                                            <?php echo $row['status_pembayaran'] == 'rejected' ? 'selected' : ''; ?>>
                                            Rejected</option>
                                    </select>
                                </form>
                                <?php else: ?>
                                <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="pesan">Belum ada data pendaftar.</div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>