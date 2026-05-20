<?php
include 'koneksi.php';
session_start();

// Tangkap ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if (empty($id)) {
    header("Location: history.php");
    exit;
}

// Mengambil data pesanan
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { 
    echo "Order tidak ditemukan"; 
    exit; 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $id ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { 
            background-color: #000; 
            color: #fff; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .receipt-container {
            background-color: #121212;
            border: 1px solid rgba(234, 179, 8, 0.2);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="receipt-container p-10 rounded-[3rem] w-full max-w-sm text-center shadow-2xl">
        <h1 class="text-3xl font-black italic text-yellow-400 mb-8 tracking-tighter">WALCER.</h1>
        
        <div class="text-left text-[11px] space-y-3 mb-8 text-zinc-400 uppercase font-bold tracking-widest">
            <div class="flex justify-between">
                <span>Order ID</span>
                <span class="text-white">#<?= $id ?></span>
            </div>
            <div class="flex justify-between">
                <span>Customer</span>
                <span class="text-white"><?= strtoupper($data['nama_pelanggan']) ?></span>
            </div>
            <!-- Menampilkan No Meja -->
            <div class="flex justify-between">
                <span>Table No</span>
                <span class="text-yellow-400 italic"><?= $data['no_meja'] ?></span>
            </div>
            <hr class="border-zinc-800 my-2">
            <!-- Menampilkan Tanggal dan Waktu -->
            <div class="flex justify-between">
                <span>Date</span>
                <span class="text-white"><?= date('d M Y', strtotime($data['waktu'])) ?></span>
            </div>
            <div class="flex justify-between">
                <span>Time</span>
                <span class="text-white"><?= date('H:i', strtotime($data['waktu'])) ?> WIB</span>
            </div>
        </div>
        
        <div class="bg-black/40 p-6 rounded-[2rem] border border-zinc-800 mb-8">
            <p class="text-[9px] text-zinc-500 uppercase font-black mb-1 tracking-widest">Total Amount</p>
            <p class="text-3xl font-black text-white italic">Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?></p>
            
            <div class="mt-4 pt-4 border-t border-zinc-800/50">
                <?php if(strtoupper($data['status']) == 'PAID'): ?>
                    <span class="text-[10px] font-black uppercase text-green-500 tracking-widest">
                        <i class="fas fa-check-circle mr-1"></i> Payment Confirmed
                    </span>
                <?php else: ?>
                    <span class="text-[10px] font-black uppercase text-yellow-500 tracking-widest animate-pulse">
                        <i class="fas fa-clock mr-1"></i> Waiting Confirmation
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="space-y-3">
            <button onclick="window.print()" class="w-full bg-white text-black py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-yellow-400 transition">
                <i class="fas fa-print mr-2"></i> Print Receipt
            </button>
            <a href="history.php" class="block text-[9px] text-zinc-600 uppercase font-black tracking-[0.2em] hover:text-zinc-400 transition pt-2">
                Back to History
            </a>
        </div>
    </div>
</body>
</html>