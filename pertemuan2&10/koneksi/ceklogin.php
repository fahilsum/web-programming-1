<?php
include('koneksi.php');

$username = $_POST['nim'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM anggota 
        WHERE nim = '$username' 
        AND password = '$password'";

$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $anggotaData = $result->fetch_assoc();

    $_SESSION['id'] = $anggotaData['id'];
    $_SESSION['nama'] = $anggotaData['nama'];
    $_SESSION['email'] = $anggotaData['email'];

    header("Location: ../"); // Halaman setelah login
    exit;
} else {
    echo "<script>
            alert('Username atau Password salah!');
            window.location='../index.php';
          </script>";
}

$conn->close();
?>