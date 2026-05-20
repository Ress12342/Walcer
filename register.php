<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Walcer | Digital Food Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #000;
            background-image: 
                radial-gradient(at 0% 0%, rgba(234, 179, 8, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(234, 179, 8, 0.05) 0px, transparent 50%);
            color: #fff; 
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .input-group:focus-within label {
            color: #eab308;
            transform: translateX(5px);
        }

        .styled-input {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .styled-input:focus {
            background: rgba(26, 26, 26, 1);
            box-shadow: 0 0 20px rgba(234, 179, 8, 0.1);
            border-color: #eab308 !important;
        }

        /* Dekorasi Lingkaran Abstrak */
        .blob {
            position: absolute;
            width: 300px;
            height: 300px;
            background: #eab308;
            filter: blur(120px);
            opacity: 0.05;
            border-radius: 50%;
            z-index: -1;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen px-6 py-12 relative">

    <div class="blob top-0 left-0"></div>
    <div class="blob bottom-0 right-0"></div>

    <div class="w-full max-w-md glass-card p-10 rounded-[3.5rem] shadow-2xl relative">
        <div class="flex justify-center mb-6">
            <span class="bg-yellow-400/10 text-yellow-400 border border-yellow-400/20 px-4 py-1 rounded-full text-[9px] font-black uppercase tracking-[0.3em] italic">
                Start Your Journey
            </span>
        </div>

        <div class="text-center mb-10">
            <h1 class="text-4xl font-black italic tracking-tighter text-white">
                JOIN <span class="text-yellow-400">WALCER.</span>
            </h1>
            <p class="text-zinc-500 text-[10px] font-bold uppercase tracking-[0.2em] mt-3 italic">Bekasi Premium Culinary Service</p>
        </div>

        <form action="" method="POST" class="space-y-5">
            <div class="input-group">
                <label class="text-[9px] font-black uppercase tracking-widest text-zinc-600 ml-4 mb-2 block transition-all">Full Name</label>
                <input type="text" name="nama" required placeholder="John Doe" 
                    class="styled-input w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 text-sm outline-none">
            </div>

            <div class="input-group">
                <label class="text-[9px] font-black uppercase tracking-widest text-zinc-600 ml-4 mb-2 block transition-all">Email Address</label>
                <input type="email" name="email" required placeholder="name@example.com" 
                    class="styled-input w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 text-sm outline-none">
            </div>

            <div class="input-group">
                <label class="text-[9px] font-black uppercase tracking-widest text-zinc-600 ml-4 mb-2 block transition-all">Create Password</label>
                <input type="password" name="password" required placeholder="••••••••" 
                    class="styled-input w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 text-sm outline-none">
            </div>

            <div class="pt-4">
                <button type="submit" name="register" 
                    class="w-full bg-yellow-400 text-black py-5 rounded-[2rem] font-black uppercase text-[11px] tracking-[0.3em] hover:bg-white transition-all duration-500 shadow-xl shadow-yellow-400/10 active:scale-95">
                    Create Account
                </button>
            </div>
        </form>

        <div class="mt-10 pt-6 border-t border-zinc-900/50 text-center">
            <p class="text-zinc-500 text-[11px] font-medium">
                Sudah menjadi bagian dari kami? 
                <a href="login.php" class="text-yellow-400 font-black hover:text-white transition-colors ml-1 uppercase italic tracking-tighter">Login Sekarang</a>
            </p>
        </div>
    </div>

    <div class="absolute bottom-6 text-[8px] font-black uppercase tracking-[0.5em] text-zinc-800">
        Walcer Digital System &copy; 2026
    </div>

</body>
</html>