<?php 
include 'koneksi.php'; 

// 1. STATISTIK UTAMA
// Total pendapatan (Status Paid)
$res_duit = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM pesanan WHERE status = 'Paid'");
$total_duit = mysqli_fetch_assoc($res_duit)['total'] ?? 0;

// Pendapatan Mingguan (7 Hari Terakhir)
$res_mingguan = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM pesanan 
                                     WHERE status = 'Paid' 
                                     AND waktu >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$pendapatan_mingguan = mysqli_fetch_assoc($res_mingguan)['total'] ?? 0;

// Total semua pesanan masuk
$total_order = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pesanan"));

// 2. DAFTAR PESANAN (Rincian Item + 10 Terbaru)
// Pastikan tabel detail_pesanan memiliki kolom id_pesanan dan nama_menu
$orders = mysqli_query($conn, "
    SELECT p.*, GROUP_CONCAT(CONCAT(dp.nama_menu, ' (', dp.jumlah, ')') SEPARATOR '<br>') AS rincian_item
    FROM pesanan p
    LEFT JOIN detail_pesanan dp ON p.id = dp.id_pesanan
    GROUP BY p.id
    ORDER BY p.waktu DESC LIMIT 10
");

// 3. DAFTAR MENU & STOK
$menus = mysqli_query($conn, "SELECT * FROM menu ORDER BY stok ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walcer Admin | Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #050505; color: #fff; }
        .glass { background: rgba(18, 18, 18, 0.8); border: 1px solid rgba(255,255,255,0.05); }
        .stat-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { transform: translateY(-5px); border-color: rgba(250, 204, 21, 0.3); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #222; border-radius: 10px; }
    </style>
</head>
<body class="p-6 md:p-10 max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-4">
        <div>
            <h1 class="text-4xl font-black italic tracking-tighter uppercase text-white">Walcer <span class="text-yellow-400">Command.</span></h1>
            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-600 mt-1">Operational Control Center Bekasi</p>
        </div>
        <div class="flex gap-3">
            <a href="index.php" class="bg-zinc-900 border border-zinc-800 px-5 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-white hover:text-black transition">View Site</a>
            <a href="logout.php" class="bg-red-500/10 border border-red-500/20 text-red-500 px-5 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition">Logout</a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="glass stat-card p-8 rounded-[2.5rem] border-l-4 border-l-yellow-400 relative overflow-hidden group">
            <p class="text-zinc-500 text-[9px] font-black uppercase tracking-widest mb-2 italic">Weekly Revenue (7D)</p>
            <h2 class="text-4xl font-black italic text-yellow-400">Rp <?php echo number_format($pendapatan_mingguan, 0, ',', '.'); ?></h2>
            <i class="fas fa-chart-line absolute -right-4 -bottom-4 text-8xl opacity-5"></i>
        </div>
        <div class="glass stat-card p-8 rounded-[2.5rem] relative overflow-hidden group">
            <p class="text-zinc-500 text-[9px] font-black uppercase tracking-widest mb-2 italic">Total Success Revenue</p>
            <h2 class="text-4xl font-black italic text-white">Rp <?php echo number_format($total_duit, 0, ',', '.'); ?></h2>
            <i class="fas fa-wallet absolute -right-4 -bottom-4 text-8xl opacity-5"></i>
        </div>
        <div class="glass stat-card p-8 rounded-[2.5rem] relative overflow-hidden group">
            <p class="text-zinc-500 text-[9px] font-black uppercase tracking-widest mb-2 italic">Lifetime Orders</p>
            <h2 class="text-4xl font-black italic text-white"><?php echo $total_order; ?></h2>
            <i class="fas fa-shopping-basket absolute -right-4 -bottom-4 text-8xl opacity-5"></i>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        <!-- Live Order Monitor -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-xl font-black italic uppercase tracking-tighter flex items-center gap-3 text-white">
                <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span> Live Order Monitor
            </h3>
            <div class="glass rounded-[2.5rem] overflow-hidden overflow-x-auto">
                <table class="w-full text-left min-w-[600px]">
                    <thead class="bg-zinc-900/50 border-b border-zinc-800 text-[10px] text-zinc-500 font-black uppercase tracking-widest">
                        <tr>
                            <th class="p-6">Order ID</th>
                            <th class="p-6">Customer & Table</th>
                            <th class="p-6">Items</th>
                            <th class="p-6 text-center">Status</th>
                            <th class="p-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        <?php while($o = mysqli_fetch_assoc($orders)): ?>
                        <tr class="hover:bg-zinc-800/20 transition">
                            <td class="p-6">
                                <div class="font-black text-yellow-400 italic text-xs">#<?php echo $o['id']; ?></div>
                                <div class="text-[10px] font-bold text-white mt-1 italic">Rp <?php echo number_format($o['total_bayar'], 0, ',', '.'); ?></div>
                            </td>
                            <td class="p-6">
                                <div class="font-bold text-white text-xs uppercase"><?php echo ($o['nama_pelanggan'] != '') ? $o['nama_pelanggan'] : 'Guest'; ?></div>
                                <div class="text-[9px] text-zinc-500 font-bold mt-1 uppercase">Table <?php echo $o['no_meja']; ?> • <?php echo date('H:i', strtotime($o['waktu'])); ?></div>
                            </td>
                            <td class="p-6">
                                <div class="text-[10px] text-zinc-400 font-medium leading-relaxed">
                                    <?php echo $o['rincian_item'] ?: '<span class="italic text-zinc-600 underline">No items found</span>'; ?>
                                </div>
                            </td>
                            <td class="p-6 text-center">
                                <?php if($o['status'] == 'Paid'): ?>
                                    <span class="px-3 py-1 rounded-full text-[9px] font-black border border-green-500/30 text-green-500 bg-green-500/5 uppercase">PAID</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 rounded-full text-[9px] font-black border border-yellow-500/30 text-yellow-500 bg-yellow-500/5 animate-pulse uppercase">PENDING</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <?php if($o['status'] == 'Pending'): ?>
                                        <a href="update_status.php?id=<?php echo $o['id']; ?>&status=Paid" class="h-8 w-8 glass rounded-lg flex items-center justify-center hover:bg-green-500 hover:text-white transition shadow-lg shadow-green-500/10">
                                            <i class="fas fa-check text-[10px]"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="update_status.php?id=<?php echo $o['id']; ?>&status=Failed" onclick="return confirm('Batalkan?')" class="h-8 w-8 glass rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition">
                                        <i class="fas fa-times text-[10px]"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Sidebar -->
        <div class="space-y-6">
            <h3 class="text-xl font-black italic uppercase tracking-tighter text-yellow-400">Inventory Control</h3>
            
            <div class="glass p-6 rounded-[2.5rem]">
                <p class="text-[10px] font-black uppercase text-zinc-500 mb-6 tracking-widest italic">+ New Item</p>
                <form action="proses_menu.php" method="POST" enctype="multipart/form-data" class="space-y-3">
                    <input type="text" name="nama_menu" placeholder="Name" required class="w-full bg-black/50 border border-zinc-800 rounded-xl px-4 py-3 text-[10px] font-bold uppercase outline-none focus:border-yellow-400 transition">
                    <div class="flex gap-2">
                        <input type="number" name="harga" placeholder="Price" required class="w-1/2 bg-black/50 border border-zinc-800 rounded-xl px-4 py-3 text-[10px] font-bold outline-none focus:border-yellow-400 transition">
                        <input type="number" name="stok" placeholder="Stock" required class="w-1/2 bg-black/50 border border-zinc-800 rounded-xl px-4 py-3 text-[10px] font-bold outline-none focus:border-yellow-400 transition">
                    </div>
                    <input type="file" name="gambar" required class="text-[9px] text-zinc-600 block w-full py-2">
                    <button type="submit" name="tambah" class="w-full bg-white text-black py-4 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-yellow-400 transition">Update DB</button>
                </form>
            </div>

            <div class="glass rounded-[2.5rem] overflow-hidden">
                <div class="max-h-[400px] overflow-y-auto divide-y divide-zinc-900">
                    <?php while($m = mysqli_fetch_assoc($menus)): ?>
                    <div class="p-5 flex items-center justify-between hover:bg-zinc-800/20 transition group">
                        <div class="flex items-center gap-4">
                            <img src="img/<?php echo $m['gambar']; ?>" class="w-10 h-10 rounded-xl object-cover grayscale group-hover:grayscale-0 transition duration-500">
                            <div>
                                <h4 class="text-[10px] font-black uppercase text-white tracking-tighter"><?php echo $m['nama_menu']; ?></h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <p class="text-[9px] text-yellow-400 font-bold italic uppercase">Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></p>
                                    
                                    <!-- Edit Stok Quick Form -->
                                    <form action="proses_menu.php" method="POST" class="flex items-center">
                                        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                        <span class="text-[8px] px-2 py-0.5 rounded bg-zinc-900 text-zinc-400 font-black flex items-center">
                                            S: <input type="number" name="stok" value="<?php echo $m['stok']; ?>" class="bg-transparent w-7 text-center outline-none <?php echo ($m['stok'] < 10) ? 'text-red-500' : 'text-zinc-200'; ?>">
                                            <button type="submit" name="update_stok" class="ml-1 hover:text-white transition"><i class="fas fa-save"></i></button>
                                        </span>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <a href="proses_menu.php?hapus=<?php echo $m['id']; ?>" onclick="return confirm('Hapus?')" class="text-zinc-800 hover:text-red-500 transition p-2"><i class="fas fa-trash-alt text-xs"></i></a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-20 text-center opacity-20">
        <p class="text-[9px] font-black uppercase tracking-[0.5em] italic">Walcer Engine v2.5 Command Center</p>
    </footer>

</body>
</html>