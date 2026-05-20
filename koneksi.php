<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "walcer"; // Pastikan nama DB di phpMyAdmin adalah 'walcer'

// PAKAI CONNECT, BUKAN QUERY
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>