<?php
session_start();
include 'koneksi.php'; // Langsung panggil

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil info foto untuk dihapus dari folder
    $cari = mysqli_query($conn, "SELECT foto FROM menu WHERE id = '$id'");
    $data = mysqli_fetch_assoc($cari);
    
    if ($data['foto'] && file_exists("img/" . $data['foto'])) {
        unlink("img/" . $data['foto']);
    }

    // Hapus dari DB
    mysqli_query($conn, "DELETE FROM menu WHERE id = '$id'");
    
    header("Location: admin_dashboard.php");
    exit;
}
?>