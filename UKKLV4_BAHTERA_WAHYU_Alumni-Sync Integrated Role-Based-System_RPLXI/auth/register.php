<?php
session_start();
include __DIR__ . '/../koneksi.php';

// memeriksa btn registrasi telah di tekan(kirim)
if (isset($_POST['registrasi'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert = mysqli_query($koneksi, "INSERT INTO users (username,password,role) VALUES ('$username','$password','user')");

    // $hash_password = password_hash($password, PASSWORD_DEFAULT);
    if ($insert) {
        // jika insert berhasil , langsung set session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "user";

        header('location: ../user.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Manajemen Data Alumni</title>
    <!-- Font Serif Kekaisaran/Gothic via Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;800&family=Playfair+Display:ital,wght@0,500;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .gothic-font { font-family: 'Cinzel', serif; }
        .gothic-text { font-family: 'Playfair Display', serif; }
    </style>
</head>

<body class="text-zinc-300 min-h-screen flex items-center justify-center antialiased p-4 relative overflow-hidden bg-black gothic-text">

    <!-- Background Slider dengan filter kegelapan (Gothic Tone) -->
    <div class="absolute inset-0 -z-30 filter grayscale contrast-125 brightness-40">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100 scale-105"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 scale-105"></div>
    </div>

    <!-- Kabut Merah Crimson & Hitam Malam -->
    <div class="absolute inset-0 bg-gradient-to-b from-black via-zinc-950/90 to-red-950/40 -z-20 backdrop-blur-[2px]"></div>

    <!-- Aura Merah Mistis Sentral -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-900/15 rounded-full blur-3xl -z-10 pointer-events-none"></div>

    <main class="w-full max-w-md relative z-10 transition-all duration-300">

        <!-- Form: Sudut tajam kaku, border merah tua/vampiric, semi-transparan hitam pekat -->
        <form action="register.php" method="post"
            class="bg-zinc-950/85 backdrop-blur-xl p-8 rounded-md shadow-[0_0_50px_rgba(153,27,27,0.3)] border border-red-900/50 flex flex-col gap-6">

            <div class="flex flex-col items-center text-center gap-3 mb-1">
                <div class="relative group">
                    <!-- Efek kilau merah rahasia -->
                    <div class="absolute inset-0 bg-red-700/30 rounded-none blur-md opacity-70 group-hover:opacity-100 transition-opacity"></div>
                    <img src="../img/logo.png" alt="Logo SMK Telkom" class="relative w-20 h-20 object-contain rounded-none border border-red-800 shadow-lg filter drop-shadow-[0_0_10px_rgba(185,28,28,0.5)]">
                </div>

                <div class="flex flex-col gap-1">
                    <h1 class="text-2xl font-bold tracking-wider text-zinc-100 leading-tight gothic-font drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                        MANAJEMEN DATA ALUMNI
                    </h1>
                    <div>
                        <span class="text-[10px] font-bold tracking-[0.2em] uppercase border border-red-900 bg-red-950/60 text-red-400 px-4 py-1 rounded-none shadow-md gothic-font">
                            SMK Telkom Lampung
                        </span>
                    </div>
                </div>
            </div>

            <!-- Input Username -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-zinc-400 uppercase tracking-widest pl-1 gothic-font">Username</label>
                <div class="relative">
                    <input type="text" name="username" placeholder="Masukkan Username"
                        class="w-full px-4 py-3.5 rounded-none border border-zinc-800 bg-zinc-900/50 text-zinc-100 text-sm placeholder-zinc-600 focus:bg-zinc-900 focus:outline-none focus:border-red-700 focus:ring-2 focus:ring-red-950 transition-all duration-300" required>
                </div>
            </div>

            <!-- Input Password -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-zinc-400 uppercase tracking-widest pl-1 gothic-font">Password</label>
                <div class="relative">
                    <input type="password" name="password" placeholder="Masukkan Password"
                        class="w-full px-4 py-3.5 rounded-none border border-zinc-800 bg-zinc-900/50 text-zinc-100 text-sm placeholder-zinc-600 focus:bg-zinc-900 focus:outline-none focus:border-red-700 focus:ring-2 focus:ring-red-950 transition-all duration-300" required>
                </div>
            </div>

            <!-- Aksi Tombol & Tautan Balik -->
            <div class="flex flex-col gap-5 mt-2">
                <button type="submit" name="registrasi"
                    class="w-full bg-gradient-to-r from-red-950 via-red-800 to-red-950 bg-[size:200%_auto] hover:bg-right text-zinc-100 font-bold py-3.5 px-4 rounded-none shadow-lg border border-red-700/50 active:scale-[0.98] transition-all duration-500 text-sm cursor-pointer text-center tracking-widest gothic-font">
                    DAFTAR SEKARANG
                </button>

                <div class="w-full h-[1px] bg-gradient-to-r from-transparent via-red-900/40 to-transparent"></div>

                <p class="text-xs text-zinc-500 text-center font-medium">
                    Sudah menjadi bagian?
                    <a href="login.php" class="text-red-500 font-bold hover:text-red-400 hover:underline transition-colors duration-200 ml-1 gothic-font">
                        Masuk disini
                    </a>
                </p>
            </div>

        </form>

    </main>

</body>

</html>