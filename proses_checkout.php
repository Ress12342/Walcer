<?php
include 'koneksi.php';
session_start();

// Cek apakah ada request checkout
if (isset($_POST['checkout'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $meja   = mysqli_real_escape_string($conn, $_POST['no_meja']);
    $total  = mysqli_real_escape_string($conn, $_POST['total_bayar']);
    $method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $waktu  = date('Y-m-d H:i:s');

    // Ambil data items yang dikirim Alpine.js (dalam format JSON)
    $items_json = $_POST['items'];
    $items = json_decode($items_json, true);

    // Validasi jika keranjang beneran kosong di memori browser
    if (empty($items)) {
        echo "Gagal: Keranjang belanja anda kosong.";
        exit;
    }

    // 1. Simpan ke tabel pesanan utama
    $query = "INSERT INTO pesanan (nama_pelanggan, no_meja, total_bayar, status, waktu, metode_bayar) 
              VALUES ('$nama', '$meja', '$total', 'Pending', '$waktu', '$method')";

    if (mysqli_query($conn, $query)) {
        $last_id = mysqli_insert_id($conn);
        
        // 2. Looping data dari JSON untuk dimasukkan ke detail_pesanan
        foreach ($items as $item) {
            $nama_menu = mysqli_real_escape_string($conn, $item['nama']);
            $jumlah    = $item['qty'];
            $harga     = $item['harga'];
            $catatan   = isset($item['catatan']) ? mysqli_real_escape_string($conn, $item['catatan']) : '';

            $query_detail = "INSERT INTO detail_pesanan (id_pesanan, nama_menu, jumlah, harga, catatan) 
                             VALUES ('$last_id', '$nama_menu', '$jumlah', '$harga', '$catatan')";
            mysqli_query($conn, $query_detail);
        }

        // Respon berhasil agar JavaScript bisa pindah ke halaman invoice
        echo "Berhasil:" . $last_id;
        exit;
    } else {
        echo "Gagal database: " . mysqli_error($conn);
        exit;
    }
}
?>