<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Halaman: Pastikan hanya user yang login yang bisa memberi review
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Cek apakah data telah dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil nama dari session user yang sedang aktif
    $nama = mysqli_real_escape_string($conn, $_SESSION['nama']);
    
    // Ambil data bintang dan pesan dari form
    $bintang = mysqli_real_escape_string($conn, $_POST['bintang']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    // Validasi sederhana agar pesan tidak kosong
    if (!empty($pesan)) {
        // 3. Query Insert ke tabel review
        // Pastikan nama tabel Anda adalah 'review' dengan kolom: nama, bintang, pesan
        $query = "INSERT INTO review (nama, bintang, pesan) VALUES ('$nama', '$bintang', '$pesan')";

        if (mysqli_query($conn, $query)) {
            // Berhasil: Alihkan kembali ke halaman utama dengan tanda sukses
            header("Location: index.php?status=review_oke#ulasan");
        } else {
            // Gagal: Tampilkan error database
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        header("Location: index.php#ulasan");
    }
} else {
    // Jika diakses langsung tanpa POST, kembalikan ke index
    header("Location: index.php");
}
?>