<?php
session_start();
include 'koneksi.php';

// Ambil data dari kiriman JavaScript (fetch)
$nama_pelanggan = $_SESSION['nama_lengkap']; // Diambil dari session login
$metode_bayar   = $_POST['payment_method'];
$total_bayar    = $_POST['total_price'];
$items          = $_POST['items'];
$order_id       = "WLC" . date("Ymd") . rand(100, 999);

// Query sesuai struktur tabel: nama_pelanggan, metode_bayar, total_bayar
$query = "INSERT INTO pesanan (order_id, nama_pelanggan, metode_bayar, total_bayar, items, status) 
          VALUES ('$order_id', '$nama_pelanggan', '$metode_bayar', '$total_bayar', '$items', 'Pending')";

if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success', 'order_id' => $order_id]);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}
?>