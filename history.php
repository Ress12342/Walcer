<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama_user = $_SESSION['nama_lengkap'];
$query = "SELECT * FROM pesanan WHERE nama_pelanggan = '$nama_user' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>History | Walcer Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #000; color: #fff; }
    </style>
</head>
<body class="p-6">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-4xl font-black italic text-yellow-400">HISTORY.</h1>
            <a href="index.php" class="bg-zinc-900 text-white px-6 py-2 rounded-xl text-xs font-bold">BACK</a>
        </div>

        <div class="space-y-4">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="bg-zinc-900/50 p-6 rounded-[2rem] border border-zinc-800 flex justify-between items-center">
                <div>
                    <h3 class="font-black text-white uppercase">Order #<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></h3>
                    <p class="text-zinc-500 text-[10px]"><?= $row['waktu'] ?></p>
                </div>
                <div class="font-black text-white italic">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></div>
                <div class="flex items-center gap-3">
                    <span class="text-[9px] font-black uppercase px-3 py-1 rounded-full <?= strtoupper($row['status']) == 'PAID' ? 'bg-green-500/10 text-green-500' : 'bg-yellow-500/10 text-yellow-500' ?>">
                        <?= $row['status'] ?>
                    </span>
                    <!-- TOMBOL INI HARUS KE INVOICE.PHP -->
                    <a href="invoice.php?id=<?= $row['id'] ?>" class="bg-white text-black px-4 py-2 rounded-lg font-black text-[10px] uppercase">Receipt</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>