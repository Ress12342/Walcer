<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['kirim_review'])) {
    $nama    = $_SESSION['nama_lengkap']; // Mengambil nama dari session login
    $pesan   = mysqli_real_escape_string($conn, $_POST['pesan']);
    $bintang = mysqli_real_escape_string($conn, $_POST['bintang']);

    // Query sesuai struktur tabel: nama, pesan, bintang
    $sql = "INSERT INTO review (nama, pesan, bintang) VALUES ('$nama', '$pesan', '$bintang')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Review berbintang ' + $bintang + ' berhasil dikirim!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>