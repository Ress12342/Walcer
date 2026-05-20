<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Walcer Digital Bekasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            /* BUMBU 1: Background Bertekstur & Pola Titik */
            background-color: #000;
            background-image: 
                radial-gradient(#1a1a1a 1px, transparent 1px),
                radial-gradient(circle at center, #111 0%, #000 100%);
            background-size: 20px 20px, 100% 100%;
            background-attachment: fixed;
            color: #fff; 
        }
        
        /* BUMBU 2: Cahaya Neon di Belakang Box */
        .neon-glow {
            position: absolute;
            inset: -20px;
            background: radial-gradient(circle at center, rgba(234, 179, 8, 0.08) 0%, transparent 70%);
            border-radius: 4rem;
            filter: blur(20px);
            opacity: 0.8;
            z-index: -1;
        }

        /* BUMBU 3: Animasi Transisi Halus pada Kolom Input */
        .styled-input {
            transition: all 0.3s ease;
        }
        .styled-input:focus {
            box-shadow: 0 0 15px rgba(234, 179, 8, 0.2);
            border-color: rgba(234, 179, 8, 0.5) !important;
        }

        /* BUMBU 4: Efek Hover pada Tombol */
        .styled-button {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .styled-button:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 10px 30px rgba(234, 179, 8, 0.3);
            background-color: #fff !important;
        }

        /* BUMBU 5: Cahaya Masakan Samar */
        .steak-overlay {
            position: fixed;
            top: -10%;
            left: -10%;
            width: 40%;
            height: 40%;
            background-image: url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&w=800&q=20');
            background-size: cover;
            filter: grayscale(100%) opacity(3%);
            pointer-events: none;
            z-index: -2;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen px-6 relative overflow-hidden">
    
    <div class="steak-overlay"></div>

    <div class="w-full max-w-md bg-zinc-950 p-10 rounded-[3rem] border border-zinc-900 shadow-2xl relative">
        
        <div class="neon-glow"></div>

        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-black italic tracking-tighter text-yellow-400">WALCER.</h1>
            <p class="text-zinc-600 text-[10px] font-black uppercase tracking-[0.4em] mt-2 italic">Premium Taste Digital</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-500/5 text-red-500 text-[10px] font-black uppercase p-4 rounded-xl mb-6 text-center border border-red-500/10 italic animate-pulse">
                Email atau Password Salah!
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-700 ml-4 mb-1.5 block">Email Address</label>
                <input type="email" name="email" required placeholder="name@email.com" class="styled-input w-full bg-zinc-900 border border-zinc-800 rounded-2xl px-6 py-4 text-sm placeholder:text-zinc-700 outline-none">
            </div>
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-700 ml-4 mb-1.5 block">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="styled-input w-full bg-zinc-900 border border-zinc-800 rounded-2xl px-6 py-4 text-sm placeholder:text-zinc-700 outline-none">
            </div>
            
            <button type="submit" name="login" class="styled-button w-full bg-yellow-400 text-black py-5 rounded-2xl font-black uppercase text-[11px] tracking-[0.3em] shadow-lg shadow-yellow-400/5">
                Sign In
            </button>
        </form>

        <p class="text-center mt-8 text-zinc-600 text-xs font-medium">
            Belum punya akun? <a href="register.php" class="text-yellow-400 font-bold hover:underline">Daftar</a>
        </p>
    </div>
</body>
</html>