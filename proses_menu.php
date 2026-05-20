<?php
include 'koneksi.php';

// --- PROSES TAMBAH MENU ---
if (isset($_POST['tambah'])) {
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $harga = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Urusan Upload Gambar
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Pindahkan gambar ke folder img/
    if (move_uploaded_file($tmp_name, 'img/' . $nama_gambar)) {
        $query = "INSERT INTO menu (nama_menu, harga, deskripsi, gambar) 
                  VALUES ('$nama_menu', '$harga', '$deskripsi', '$nama_gambar')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_dashboard.php?status=success");
        } else {
            echo "Gagal input database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload gambar! Pastikan folder 'img' sudah ada.";
    }
}

// --- PROSES HAPUS MENU ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // 1. Ambil nama file gambar dulu supaya bisa dihapus dari folder
    $ambil_gambar = mysqli_query($conn, "SELECT gambar FROM menu WHERE id = '$id'");
    $data = mysqli_fetch_assoc($ambil_gambar);
    $file_gambar = 'img/' . $data['gambar'];

    // 2. Hapus file gambar dari folder (biar htdocs nggak penuh)
    if (file_exists($file_gambar)) {
        unlink($file_gambar);
    }

    // 3. Hapus data dari database
    $query = "DELETE FROM menu WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?status=deleted");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>