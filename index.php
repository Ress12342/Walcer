<?php 
session_start();
include 'koneksi.php'; 

// Proteksi Login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari database
$result_menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
$result_review = mysqli_query($conn, "SELECT * FROM review ORDER BY id DESC LIMIT 3");
$nama_user = $_SESSION['nama_lengkap']; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walcer Digital | Global Premium Kitchen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #000; color: #fff; scroll-behavior: smooth; overflow-x: hidden; }
        [x-cloak] { display: none !important; }
        .glass-card { background: rgba(20, 20, 20, 0.9); border: 1px solid rgba(255,255,255,0.05); }
        .hero-text { background: linear-gradient(to bottom, #fff 30%, #eab308 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .input-request { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); color: white; padding: 10px 15px; border-radius: 1.2rem; font-size: 11px; font-style: italic; width: 100%; outline: none; transition: all 0.3s; }
        .input-request:focus { border-color: #eab308; background: rgba(255, 255, 255, 0.07); }
    </style>
</head>
<body x-data="walcerApp()">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-black/90 border-b border-zinc-900 px-6 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black italic tracking-tighter text-yellow-400">WALCER.</a>
            <div class="hidden md:flex items-center gap-10 text-[9px] font-black uppercase tracking-[0.4em] text-zinc-500">
                <!-- Anchor Link disesuaikan dengan ID section -->
                <a href="#about-quality" class="hover:text-yellow-400 transition">About Quality</a>
                <a href="#menu" class="hover:text-yellow-400 transition">Menu List</a>
                <a href="#feedback" class="hover:text-yellow-400 transition">Reviews</a>
                <!-- Link ke Riwayat Pesanan -->
                <a href="history.php" class="hover:text-yellow-400 transition">Order History</a>
            </div>
            <div class="flex items-center gap-4">
                <a href="profil.php" class="bg-zinc-900 h-11 w-11 rounded-2xl flex items-center justify-center border border-zinc-800 hover:border-yellow-400 transition">
                    <i class="fas fa-user-astronaut text-sm text-zinc-400"></i>
                </a>
                <button @click="cartOpen = true" class="bg-yellow-400 h-11 px-6 rounded-2xl flex items-center gap-3 text-black font-black text-[10px] uppercase tracking-widest hover:scale-105 transition relative shadow-lg">
                    <i class="fas fa-shopping-bag text-sm"></i> 
                    <span x-text="cart.length">0</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Header / Hero Section -->
    <header class="pt-52 pb-32 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-7xl md:text-[9rem] font-black uppercase italic leading-[0.8] tracking-tighter mb-8 hero-text">GLOBAL<br>SELECT.</h1>
                <p class="text-zinc-500 font-bold text-sm max-w-sm italic mb-10 mx-auto lg:mx-0">
                    Membawa cita rasa dunia ke Bekasi. Bahan premium impor dipadukan dengan kemudahan teknologi digital.
                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                    <a href="#menu" class="bg-white text-black px-12 py-5 rounded-2xl font-black uppercase text-[11px] tracking-widest hover:bg-yellow-400 transition shadow-xl">Start Ordering</a>
                    <a href="#about-quality" class="border border-zinc-800 text-white px-12 py-5 rounded-2xl font-black uppercase text-[11px] tracking-widest hover:bg-zinc-900 transition">Our Quality</a>
                </div>
            </div>
            <div class="hidden lg:block relative">
                <div class="absolute -inset-10 bg-yellow-400/10 blur-[100px] rounded-full"></div>
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1000&q=80" class="rounded-[4rem] border-2 border-zinc-800 shadow-2xl relative z-10" loading="lazy">
            </div>
        </div>
    </header>

    <!-- SECTION ABOUT QUALITY (DESAIN PREMIUM REFERENSI) -->
<section id="about-quality" class="py-32 px-6 bg-black overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <!-- SISI KIRI: TEKS -->
            <div class="space-y-10">
                <div class="space-y-4">
                    <p class="text-[9px] font-black uppercase tracking-[0.6em] text-yellow-500">Premium Sourcing</p>
                    <h2 class="text-6xl md:text-7xl font-black italic tracking-tighter uppercase leading-[0.9]">
                        World Class <br>
                        <span class="text-yellow-400">Ingredients.</span>
                    </h2>
                </div>

                <div class="max-w-md space-y-6">
                    <p class="text-zinc-500 text-xs font-bold italic leading-relaxed">
                        Kami bekerja sama dengan supplier global untuk mendatangkan bahan baku terbaik langsung dari asalnya: daging Wagyu Jepang, rempah eksotis Eropa, hingga hasil laut Norwegia.
                    </p>
                    <p class="text-zinc-500 text-xs font-bold italic leading-relaxed">
                        Bukan sekadar steak, Walcer menyajikan hidangan internasional mewah yang diproses dengan standar teknologi presisi.
                    </p>
                </div>

                <!-- STATS / FITUR BAWAH -->
                <div class="grid grid-cols-3 gap-8 pt-10">
                    <div>
                        <p class="text-xl font-black text-white italic tracking-tighter">IMP</p>
                        <p class="text-[7px] font-black uppercase tracking-widest text-zinc-600">Imported</p>
                    </div>
                    <div>
                        <p class="text-xl font-black text-white italic tracking-tighter">VAR</p>
                        <p class="text-[7px] font-black uppercase tracking-widest text-zinc-600">Varied Menu</p>
                    </div>
                    <div>
                        <p class="text-xl font-black text-white italic tracking-tighter">TECH</p>
                        <p class="text-[7px] font-black uppercase tracking-widest text-zinc-600">Digital Order</p>
                    </div>
                </div>
            </div>

            <!-- SISI KANAN: GAMBAR DUAL (GRAYSCALE) -->
            <div class="flex gap-6 items-center">
                <!-- Gambar 1 (Kiri bawah sedikit) -->
                <div class="w-1/2 pt-20">
                    <img src="https://images.unsplash.com/photo-1473093226795-af9932fe5856?auto=format&fit=crop&w=800&q=80" 
                         class="rounded-[3rem] grayscale hover:grayscale-0 transition duration-700 border border-zinc-900 object-cover h-[400px] w-full">
                </div>
                <!-- Gambar 2 (Kanan atas sedikit) -->
                <div class="w-1/2 pb-20">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80" 
                         class="rounded-[3rem] grayscale hover:grayscale-0 transition duration-700 border border-zinc-900 object-cover h-[400px] w-full">
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Section Menu -->
    <section id="menu" class="py-32 px-6 max-w-7xl mx-auto">
        <h2 class="text-4xl font-black italic uppercase tracking-tighter text-yellow-400 mb-20 text-center">Global Signature Menu.</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <?php while($row = mysqli_fetch_assoc($result_menu)): ?>
            <div class="glass-card p-10 rounded-[3.5rem] group hover:border-yellow-400/30 transition-all duration-500" x-data="{ note: '' }">
                <div class="h-64 bg-zinc-800 rounded-[3rem] overflow-hidden mb-8 relative">
                    <img src="img/<?php echo $row['gambar']; ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://via.placeholder.com/500x350/1a1a1a/ffffff?text=Food'">
                </div>
                <h3 class="text-2xl font-black uppercase tracking-tighter mb-3"><?php echo $row['nama_menu']; ?></h3>
                <div class="mb-4">
                    <input type="text" x-model="note" placeholder="Add special request..." class="input-request">
                </div>
                <div class="flex items-center justify-between pt-6 border-t border-zinc-900">
                    <span class="text-yellow-400 font-black text-xl italic">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></span>
                    <button @click="addToCart({nama: '<?php echo $row['nama_menu']; ?>', harga: <?php echo $row['harga']; ?>, catatan: note}); note = ''" class="bg-white text-black w-14 h-14 rounded-2xl flex items-center justify-center hover:bg-yellow-400 transition transform active:scale-90">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Modal Keranjang -->
    <div x-show="cartOpen" class="fixed inset-0 z-[100]" x-cloak>
        <div class="absolute inset-0 bg-black/90" @click="cartOpen = false"></div>
        <div class="absolute inset-y-0 right-0 w-full md:w-[480px] bg-zinc-950 border-l border-zinc-900 p-12 flex flex-col shadow-2xl">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-5xl font-black italic uppercase text-yellow-400 tracking-tighter">Your Bag.</h2>
                <button @click="cartOpen = false" class="text-zinc-800 hover:text-white"><i class="fas fa-times text-2xl"></i></button>
            </div>

            <!-- Table Number Selection -->
            <div class="mb-8 p-6 bg-zinc-900/50 rounded-[2rem] border border-zinc-800">
                <label class="text-[9px] font-black uppercase tracking-[0.3em] text-zinc-500 mb-3 block">Table Number</label>
                <select x-model="tableNumber" class="w-full bg-black border border-zinc-800 rounded-xl px-4 py-3 text-white outline-none focus:border-yellow-400">
                    <option value="">-- Choose Table --</option>
                    <?php for($i=1; $i<=20; $i++): ?>
                        <option value="<?= $i ?>">Table <?= $i ?></option>
                    <?php endfor; ?>
                    <option value="Take Away">Take Away</option>
                </select>
            </div>

            <div class="flex-1 overflow-y-auto space-y-4">
                <template x-for="(item, index) in cart" :key="index">
                    <div class="flex justify-between items-center bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800">
                        <div>
                            <p x-text="item.nama" class="font-black uppercase text-[10px] tracking-widest"></p>
                            <p x-text="'Rp ' + (item.harga * (item.qty || 1)).toLocaleString('id-ID')" class="text-yellow-400 font-bold text-xs mt-2 italic"></p>
                            <p x-show="item.catatan" x-text="'Note: ' + item.catatan" class="text-zinc-600 text-[9px] mt-1 italic"></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button @click="updateQuantity(index, -1)" class="text-zinc-500 hover:text-white transition"><i class="fas fa-minus text-[10px]"></i></button>
                            <span x-text="item.qty || 1" class="text-xs font-black text-yellow-400 w-4 text-center"></span>
                            <button @click="updateQuantity(index, 1)" class="text-zinc-500 hover:text-white transition"><i class="fas fa-plus text-[10px]"></i></button>
                            <button @click="removeFromCart(index)" class="ml-2 text-zinc-800 hover:text-red-500 transition"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="mt-10 pt-10 border-t border-zinc-900" x-show="cart.length > 0">
                <div class="flex justify-between items-end mb-10">
                    <span class="text-zinc-600 font-black uppercase text-[10px] tracking-widest">Total Amount</span>
                    <span x-text="'Rp ' + total().toLocaleString('id-ID')" class="text-5xl font-black italic text-yellow-400 tracking-tighter"></span>
                </div>
                <button @click="goToPayment()" class="w-full bg-yellow-400 text-black py-7 rounded-[2.5rem] font-black uppercase text-[12px] tracking-[0.4em] hover:bg-white transition">Confirm Purchase</button>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div x-show="paymentModal" class="fixed inset-0 z-[110] flex items-center justify-center px-6" x-cloak>
        <div class="absolute inset-0 bg-black/95" @click="paymentModal = false"></div>
        <div class="glass-card w-full max-w-xl p-14 rounded-[4rem] relative border-yellow-400/20 border-2">
            <h2 class="text-4xl font-black italic uppercase text-yellow-400 tracking-tighter text-center mb-12">Global Payment.</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div @click="selectedMethod = 'QRIS'" :class="selectedMethod === 'QRIS' ? 'border-yellow-400 bg-yellow-400/5' : 'border-zinc-800'" class="p-8 rounded-[3rem] border-2 cursor-pointer transition-all text-center">
                    <i class="fas fa-qrcode text-3xl mb-4 text-yellow-400"></i><p class="font-black uppercase text-[10px] tracking-widest">QRIS / E-Wallet</p>
                </div>
                <div @click="selectedMethod = 'Transfer Bank'" :class="selectedMethod === 'Transfer Bank' ? 'border-yellow-400 bg-yellow-400/5' : 'border-zinc-800'" class="p-8 rounded-[3rem] border-2 cursor-pointer transition-all text-center">
                    <i class="fas fa-university text-3xl mb-4 text-yellow-400"></i><p class="font-black uppercase text-[10px] tracking-widest">Bank Transfer</p>
                </div>
            </div>
            <div x-show="selectedMethod === 'QRIS'" class="p-6 bg-white rounded-[2.5rem] text-center mb-8">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=WALCERDIGITAL" class="mx-auto w-32 mb-2">
            </div>
            <div class="flex gap-4">
                <button @click="paymentModal = false" class="flex-1 py-6 font-black uppercase text-[10px] text-zinc-500">Cancel</button>
                <button @click="processCheckout()" class="flex-[2] bg-yellow-400 text-black py-6 rounded-2xl font-black uppercase text-[12px] tracking-[0.3em] hover:bg-white transition">Confirm & Pay</button>
            </div>
        </div>
    </div>

    <!-- Review Section -->
    <section id="feedback" class="py-32 px-6 border-y border-zinc-900 bg-zinc-950/30">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-24">
            <div class="space-y-8">
                <h2 class="text-5xl font-black italic uppercase tracking-tighter text-yellow-400">Voices.</h2>
                <form action="proses_review.php" method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[9px] font-black uppercase tracking-widest text-zinc-600 ml-2">Rating</label>
                        <select name="bintang" required class="w-full bg-zinc-900 border border-zinc-800 rounded-2xl px-6 py-5 text-yellow-400 font-bold outline-none appearance-none">
                            <option value="5">⭐⭐⭐⭐⭐ - mantapp</option>
                            <option value="4">⭐⭐⭐⭐ - bagus</option>
                            <option value="3">⭐⭐⭐ - waduhh</option>
                        </select>
                    </div>
                    <textarea name="pesan" placeholder="Your experience..." required class="w-full bg-zinc-900 border border-zinc-800 rounded-2xl px-6 py-5 text-sm outline-none focus:border-yellow-400 h-32"></textarea>
                    <button type="submit" name="kirim_review" class="bg-white text-black px-12 py-5 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-yellow-400 transition">Post Experience</button>
                </form>
            </div>
            <div class="space-y-8">
                <h3 class="text-xs font-black uppercase tracking-widest text-zinc-800 italic mb-10">Latest Testimonials</h3>
                <?php while($rev = mysqli_fetch_assoc($result_review)): ?>
                <div class="glass-card p-10 rounded-[3rem] border border-zinc-900">
                    <div class="flex gap-1 text-yellow-400 text-[9px] mb-4">
                        <?php for($i=0; $i<$rev['bintang']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                    </div>
                    <p class="text-white font-bold italic text-lg mb-6 leading-relaxed">"<?php echo $rev['pesan']; ?>"</p>
                    <span class="text-zinc-600 font-black uppercase text-[9px] tracking-widest italic">- <?php echo $rev['nama']; ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer class="py-16 text-center">
        <div class="text-3xl font-black italic tracking-tighter text-zinc-900 uppercase mb-4">Walcer Global Kitchen</div>
        <p class="text-[8px] font-black uppercase tracking-[1em] text-zinc-950 italic">Crafted by Restu &copy; 2026</p>
    </footer>

    <script>
        function walcerApp() {
            return {
                cartOpen: false, paymentModal: false, selectedMethod: '', tableNumber: '', cart: [],
                customerName: '<?php echo $nama_user; ?>',
                addToCart(p) { 
                    const existing = this.cart.find(item => item.nama === p.nama && item.catatan === p.catatan);
                    if (existing) { 
                        existing.qty = (existing.qty || 1) + 1; 
                    } else { 
                        this.cart.push({ ...p, qty: 1 }); 
                    }
                },
                updateQuantity(index, delta) {
                    let item = this.cart[index];
                    item.qty = (item.qty || 1) + delta;
                    if (item.qty < 1) this.removeFromCart(index);
                },
                removeFromCart(i) { this.cart.splice(i, 1); },
                total() { return this.cart.reduce((s, i) => s + (i.harga * (i.qty || 1)), 0); },
                goToPayment() {
                    if (this.cart.length === 0) return alert('Keranjang masih kosong!');
                    if (!this.tableNumber) return alert('Pilih nomor meja dulu!');
                    this.cartOpen = false;
                    setTimeout(() => { this.paymentModal = true; }, 150);
                },
                async processCheckout() {
                    if(!this.selectedMethod) return alert('Pilih metode pembayaran!');
                    
                    const fd = new FormData();
                    fd.append('checkout', true); 
                    fd.append('nama_pelanggan', this.customerName);
                    fd.append('no_meja', this.tableNumber);
                    fd.append('total_bayar', this.total());
                    fd.append('payment_method', this.selectedMethod);
                    fd.append('items', JSON.stringify(this.cart));

                    try {
                        const res = await fetch('proses_checkout.php', { method: 'POST', body: fd });
                        const text = await res.text();
                        
                        if(text.includes('Berhasil')) {
                            const parts = text.split(':');
                            const orderId = parts[1] ? parts[1].trim() : '';

                            alert('Order Berhasil Dikirim ke Meja ' + this.tableNumber);
                            
                            if (orderId) {
                                window.location.href = 'invoice.php?id=' + orderId;
                            } else {
                                window.location.href = 'invoice.php'; 
                            }
                        } else {
                            alert('Gagal: ' + text);
                        }
                    } catch (e) {
                        alert('Terjadi kesalahan jaringan.');
                    }
                }
            }
        }
    </script>
</body>
</html>