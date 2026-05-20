<?php
session_start();
include __DIR__ . '/../koneksi.php';

// Buat variabel penanda error
$error = false; 

if (isset($_POST['login'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    // cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {

        // ambil data user dari db
        $data = mysqli_fetch_assoc($result);

        //verifikasi password
        if (password_verify($password, $data['password'])) {
            // set session
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $data['role'];
            $_SESSION['login'] = true;

            if ($data['role'] == "admin") {
                // jika admin, maka akan diarahkan ke dashboard.php
                header("Location: ../admin/dashboard.php");
                exit();
            } else if ($data['role'] == "user") {
                // jika user, maka akan diarahkan ke user.php
                header("Location: ../user.php");
                exit();
            }
        } else {
            // Jika password SALAH, nyalakan error
            $error = true;
        }
    } else {
        // Jika username TIDAK DITEMUKAN, nyalakan error
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Data Alumni</title>
    <!-- Menggunakan font bergaya Gothic/Serif via Google Fonts -->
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

    <!-- Background Slider dengan overlay kegelapan (Vampiric/Gothic tone) -->
    <div class="absolute inset-0 -z-30 filter grayscale contrast-125 brightness-40">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100 scale-105"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 scale-105"></div>
    </div>

    <!-- Kabut Merah & Hitam (Gothic Aura Overlay) -->
    <div class="absolute inset-0 bg-gradient-to-b from-black via-zinc-950/90 to-red-950/40 -z-20 backdrop-blur-[2px]"></div>

    <!-- Aura Merah Darah di tengah -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-900/15 rounded-full blur-3xl -z-10 pointer-events-none"></div>

    <main class="w-full max-w-md relative z-10 transition-all duration-300">

        <!-- Form: Diubah menjadi sudut tajam (hanya rounded-md), border merah tua (Crimson), semi-transparan hitam -->
        <form action="login.php" method="post"
            class="bg-zinc-950/85 backdrop-blur-xl p-8 rounded-md shadow-[0_0_50px_rgba(153,27,27,0.3)] border border-red-900/50 flex flex-col gap-6">

            <div class="flex flex-col items-center text-center gap-3 mb-1">
                <div class="relative group">
                    <!-- Efek glow merah mistis di belakang logo -->
                    <div class="absolute inset-0 bg-red-700/30 rounded-none blur-md opacity-70 group-hover:opacity-100 transition-opacity"></div>
                    <img src="../img/logo.png" alt="Logo SMK Telkom" class="relative w-20 h-20 object-contain rounded-none border border-red-800 shadow-lg filter drop-shadow-[0_0_10px_rgba(185,28,28,0.5)]">
                </div>

                <div class="flex flex-col gap-1">
                    <!-- Font diubah ke gaya Serif Kerajaan/Gothic kuno -->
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

            <!-- BLOK ERROR MESSAGE TAMPIL DI SINI JIKA LOGIN GAGAL -->
            <?php if (isset($error) && $error === true) : ?>
                <div class="bg-red-950/80 border border-red-700 p-3 rounded-none flex items-start gap-3 shadow-[0_0_15px_rgba(185,28,28,0.2)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-bold text-red-400 gothic-font">Akses Ditolak</h3>
                        <p class="text-[11px] text-zinc-400 font-medium mt-0.5">Identitas atau sandi rahasia yang Anda masukkan tidak selaras.</p>
                    </div>
                </div>
            <?php endif; ?>
            <!-- END BLOK ERROR MESSAGE -->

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

            <!-- Bagian Button & Link -->
            <div class="flex flex-col gap-5 mt-2">
                <button type="submit" name="login"
                    class="w-full bg-gradient-to-r from-red-950 via-red-800 to-red-950 bg-[size:200%_auto] hover:bg-right text-zinc-100 font-bold py-3.5 px-4 rounded-none shadow-lg border border-red-700/50 active:scale-[0.98] transition-all duration-500 text-sm cursor-pointer text-center tracking-widest gothic-font">
                    MASUK KEDALAM
                </button>

                <div class="w-full h-[1px] bg-gradient-to-r from-transparent via-red-900/40 to-transparent"></div>

                <p class="text-xs text-zinc-500 text-center font-medium">
                    Belum menjadi bagian?
                    <a href="register.php" class="text-red-500 font-bold hover:text-red-400 hover:underline transition-colors duration-200 ml-1 gothic-font">
                        Daftar disini
                    </a>
                </p>
            </div>
        </form>
    </main>

</body>
</html>