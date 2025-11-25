<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login admin jika dari admin, atau index jika dari user
if (isset($_GET['from']) && $_GET['from'] == 'admin') {
    header("Location: login_admin.php");
} else {
    header("Location: index.php");
}
exit();
?>