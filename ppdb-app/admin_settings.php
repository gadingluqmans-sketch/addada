<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login_admin.php");
    exit();
}

// Update nomor admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_wa_number'])) {
    $admin_wa_number = mysqli_real_escape_string($koneksi, $_POST['admin_wa_number']);
    
    $query = "INSERT INTO config (config_key, config_value) 
              VALUES ('admin_wa_number', '$admin_wa_number')
              ON DUPLICATE KEY UPDATE config_value = '$admin_wa_number'";
    
    if (mysqli_query($koneksi, $query)) {
        $success = "Nomor WhatsApp admin berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate nomor WhatsApp admin.";
    }
}

// Get current admin WA number
$query = "SELECT config_value FROM config WHERE config_key = 'admin_wa_number'";
$result = mysqli_query($koneksi, $query);
$current_number = '6281234567890'; // default

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $current_number = $row['config_value'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Settings Admin</h1>
            <div>
                <a href="admin.php" class="btn">Kembali ke Admin</a>
                <a href="logout.php?from=admin" class="btn-logout">Logout</a>
            </div>
        </header>

        <?php if (isset($success)): ?>
        <div class="pesan success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
        <div class="pesan error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>WhatsApp Notification Settings</h2>

            <form method="POST">
                <div class="form-group">
                    <label for="admin_wa_number">Nomor WhatsApp Admin</label>
                    <input type="text" id="admin_wa_number" name="admin_wa_number"
                        value="<?php echo htmlspecialchars($current_number); ?>" placeholder="6281234567890" required>
                    <small>Format: 62xxxxxxxxxxx (tanpa + dan spasi)</small>
                </div>

                <button type="submit" class="btn">Simpan Settings</button>
            </form>
        </div>

        <div class="card">
            <h2>Test WhatsApp Notification</h2>
            <p>Kirim pesan test ke nomor admin:</p>
            <a href="test_wa.php" class="btn">Test WhatsApp</a>
        </div>
    </div>
</body>

</html>