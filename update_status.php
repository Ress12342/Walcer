<?php
include 'koneksi.php';

// Ambil data dari URL
$id = $_GET['id'];
$status = $_GET['status'];

// Pastikan query menggunakan nama kolom 'id' sesuai database kamu
$query = "UPDATE pesanan SET status = '$status' WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    // Jika berhasil, balik lagi ke dashboard
    header("Location: admin_dashboard.php");
} else {
    // Jika gagal, tampilkan errornya apa
    echo "Error updating record: " . mysqli_error($conn);
}
?>