<?php
session_start();
include 'koneksi.php';

// Cek apakah ada user yang sedang login di session
if (isset($_SESSION['nama_user'])) {
    $user_login = $_SESSION['nama_user'];

    // Hapus data pesanan berdasarkan user yang sedang login
    $query = "DELETE FROM pesanan WHERE nama_pelanggan = '$user_login'";

    if (mysqli_query($conn, $query)) {
        // Hapus session agar user otomatis ter-logout setelah akun dihapus
        session_destroy();
        echo "<script>
                alert('Akun dan riwayat pesanan Anda berhasil dihapus.');
                window.location.href='register.php';
              </script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada session (belum login), tendang ke home
    header("Location: register.php");
}
?>