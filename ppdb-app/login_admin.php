<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    
    // Debug: Tampilkan input yang diterima
    error_log("Login attempt - Username: $username, Password: $password");
    
    // Kredensial hardcoded untuk testing
    $valid_username = "admin";
    $valid_password = "admin123";

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        error_log("Login SUCCESS for user: $username");
        header("Location: admin.php");
        exit();
    } else {
        $error = "Username atau password salah!";
        error_log("Login FAILED for user: $username");
        
        // Debug: Tampilkan apa yang sebenarnya dibandingkan
        error_log("Expected: $valid_username / $valid_password");
        error_log("Received: $username / $password");
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
    .debug-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin: 10px 0;
        font-family: monospace;
        font-size: 12px;
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>Login Admin</h1>

        <!-- Debug Info -->
        <div class="debug-info">
            <strong>Info Login Testing:</strong><br>
            Username: <code>admin</code><br>
            Password: <code>admin123</code>
        </div>

        <?php if (isset($error)): ?>
        <div class="pesan error">
            <?php echo $error; ?>
            <br><small>Gunakan: username: <strong>admin</strong>, password: <strong>admin123</strong></small>
        </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn">Login Admin</button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php">Kembali ke Halaman Utama</a>
            |
            <a href="admin_bypass.php" style="color: #e74c3c;">Emergency Bypass</a>
        </div>
    </div>
</body>

</html>