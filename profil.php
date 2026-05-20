<?php
session_start();
include 'koneksi.php';

// Proteksi: Harus login untuk akses profil
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama_user = $_SESSION['nama_lengkap'];

// QUERY FIX: Mencari pesanan berdasarkan nama_pelanggan
$query_history = "SELECT * FROM pesanan WHERE nama_pelanggan = '$nama_user' ORDER BY waktu DESC";
$result_history = mysqli_query($conn, $query_history);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile & Settings | Walcer Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #000; 
            color: #fff;
            background-image: radial-gradient(circle at top right, #111 0%, #000 100%);
        }
        .glass-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); backdrop-filter: blur(10px); }
        .neon-border:hover { border-color: #eab308; box-shadow: 0 0 15px rgba(234, 179, 8, 0.1); }
    </style>
</head>
<body class="min-h-screen pb-20">

    <nav class="p-8 border-b border-zinc-900 mb-16">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="group flex items-center gap-3 text-zinc-500 hover:text-yellow-400 transition font-black uppercase text-[10px] tracking-[0.3em] italic">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Back to Store
            </a>
            <div class="text-xl font-black italic tracking-tighter text-yellow-400">WALCER.</div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-16">
        
        <div class="lg:col-span-4 space-y-8">
            <div class="glass-card p-10 rounded-[3.5rem] text-center border-yellow-400/10 border-2">
                <div class="w-24 h-24 bg-zinc-900 rounded-[2.5rem] mx-auto mb-6 flex items-center justify-center border border-zinc-800 text-3xl text-yellow-400">
                    <i class="fas fa-crown"></i>
                </div>
                <h1 class="text-3xl font-black uppercase italic tracking-tighter mb-2"><?php echo $nama_user; ?></h1>
                <p class="text-zinc-600 text-[9px] font-black uppercase tracking-[0.4em] mb-8">Premium Member</p>
                
                <div class="space-y-3">
                    <a href="logout.php" class="block w-full bg-zinc-900 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-white hover:text-black transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                    </a>
                    <a href="hapus_akun.php" 
                       onclick="return confirm('⚠️ PERINGATAN: Menghapus akun akan menghilangkan semua riwayat pesanan Anda secara permanen. Lanjutkan?')"
                       class="block w-full border border-red-900/30 text-red-500 py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-red-500 hover:text-white transition">
                        <i class="fas fa-trash-alt mr-2"></i> Terminate Account
                    </a>
                </div>
            </div>

            <div class="glass-card p-8 rounded-[3rem] grid grid-cols-2 gap-4">
                <div class="text-center">
                    <p class="text-zinc-600 text-[8px] font-black uppercase tracking-widest mb-1">Total Orders</p>
                    <p class="text-2xl font-black italic text-yellow-400"><?php echo mysqli_num_rows($result_history); ?></p>
                </div>
                <div class="text-center border-l border-zinc-900">
                    <p class="text-zinc-600 text-[8px] font-black uppercase tracking-widest mb-1">Status</p>
                    <p class="text-2xl font-black italic text-green-500">Active</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-8">
            <h2 class="text-xs font-black uppercase tracking-[0.6em] text-zinc-700 italic flex items-center gap-4">
                <span class="bg-zinc-800 h-[1px] flex-1"></span> Order History <span class="bg-zinc-800 h-[1px] flex-1"></span>
            </h2>

            <div class="space-y-6">
                <?php if(mysqli_num_rows($result_history) > 0): ?>
                    <?php while($order = mysqli_fetch_assoc($result_history)): ?>
                    <div class="glass-card p-8 rounded-[3rem] neon-border transition-all flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="flex items-center gap-6 w-full md:w-auto">
                            <div class="w-16 h-16 bg-zinc-900 rounded-2xl flex items-center justify-center text-zinc-700">
                                <i class="fas fa-receipt text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-zinc-700 uppercase tracking-widest">#<?php echo $order['order_id']; ?></p>
                                <h3 class="text-xl font-black italic uppercase">
                                    <?php echo ($order['status'] == 'Pending') ? '<span class="text-yellow-400">Processing</span>' : '<span class="text-green-500">Done</span>'; ?>
                                </h3>
                                <p class="text-[10px] font-bold text-zinc-500 uppercase mt-1 italic"><?php echo date('D, d M Y', strtotime($order['waktu'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between md:justify-end w-full md:w-auto gap-8 border-t md:border-t-0 border-zinc-900 pt-6 md:pt-0">
                            <div class="text-left md:text-right">
                                <p class="text-2xl font-black italic text-white tracking-tighter">Rp <?php echo number_format($order['total_bayar'], 0, ',', '.'); ?></p>
                                <p class="text-[9px] font-black text-zinc-700 uppercase tracking-[0.3em]"><?php echo $order['metode_bayar']; ?></p>
                            </div>
                            <a href="invoice.php?order_id=<?php echo $order['order_id']; ?>" class="bg-white text-black w-12 h-12 rounded-xl flex items-center justify-center hover:bg-yellow-400 transition transform active:scale-95">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="py-40 text-center glass-card rounded-[4rem] border-dashed border-zinc-900">
                        <i class="fas fa-ghost text-4xl text-zinc-900 mb-6"></i>
                        <p class="text-zinc-800 font-black uppercase tracking-[1em] text-[10px]">Empty History</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>