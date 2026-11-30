
<?php
include('koneksi.php');

// Hapus semua session
session_unset();
session_destroy();

// Kembali ke halaman utama
header("Location: ../index.php");
exit;
?>
