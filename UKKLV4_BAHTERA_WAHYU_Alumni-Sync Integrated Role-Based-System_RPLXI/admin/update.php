<?php
session_start();
include __DIR__ . '/../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM alumni WHERE id='$id'"));
if (isset($_POST['update'])) {
    $sql = "UPDATE alumni SET 
    username='$_POST[nama]',
    angkatan='$_POST[angkatan]',
    jurusan='$_POST[jurusan]'
    WHERE id='$id'";

    mysqli_query($koneksi, $sql);
    header("location: ./dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update - Manajemen Data Alumni</title>
    <!-- Font Serif Kuno/Gothic via Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;800&family=Playfair+Display:ital,wght@0,500;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .gothic-font { font-family: 'Cinzel', serif; }
        .gothic-text { font-family: 'Playfair Display', serif; }
    </style>
</head>

<body class="bg-black text-zinc-300 min-h-full antialiased flex flex-col m-0 p-0 gothic-text">
    <main class="container mx-auto max-w-xl pt-16 pb-16 px-4 flex-1 flex flex-col justify-center">

        <!-- Tombol Kembali Bergaya Klasik -->
        <div class="mb-5">
            <a href="./dashboard.php" class="inline-flex items-center gap-2 text-sm font-bold text-zinc-500 hover:text-red-500 transition-colors duration-200 group gothic-font tracking-wide">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:-translate-x-1">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>KEMBALI KE DASHBOARD</span>
            </a>
        </div>

        <!-- Wadah Form: Sudut tajam kaku, bayangan merah redup, pembatas crimson pekat -->
        <div class="bg-zinc-950/85 backdrop-blur-xl p-8 rounded-none shadow-[0_0_50px_rgba(153,27,27,0.25)] border border-zinc-900 relative overflow-hidden">

            <!-- Garis Aksen Atas Merah Darah Khas Gotik -->
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-red-950 via-red-800 to-red-950"></div>

            <h2 class="text-2xl font-bold text-zinc-100 tracking-wider mb-6 gothic-font drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">UPDATE DATA ALUMNI</h2>

            <form action="" method="post" class="flex flex-col gap-5">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
            
                <!-- Input Nama Lengkap -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-zinc-400 uppercase tracking-widest pl-0.5 gothic-font">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $data['nama'] ?>" placeholder="Masukkan nama lengkap" required
                        class="w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 rounded-none text-sm text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-red-800 focus:bg-zinc-900 focus:ring-1 focus:ring-red-950 transition-all duration-200">
                </div>

                <!-- Input Tahun Lulus -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-zinc-400 uppercase tracking-widest pl-0.5 gothic-font">Tahun Lulus</label>
                    <input type="text" name="angkatan" value="<?= $data['angkatan'] ?>" placeholder="Contoh: 2025" required
                        class="w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 rounded-none text-sm text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-red-800 focus:bg-zinc-900 focus:ring-1 focus:ring-red-950 transition-all duration-200">
                </div>

                <!-- Pilihan Jurusan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-zinc-400 uppercase tracking-widest pl-0.5 gothic-font">Jurusan / Program Studi</label>
                    <div class="relative">
                        <select name="jurusan" required
                            class="w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 rounded-none text-sm text-zinc-100 focus:outline-none focus:border-red-800 focus:bg-zinc-900 focus:ring-1 focus:ring-red-950 transition-all duration-200 appearance-none cursor-pointer">
                            <option value="" disabled class="bg-zinc-950 text-zinc-600">Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" <?= ($data['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : '' ?> class="bg-zinc-950 text-zinc-300">Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan" <?= ($data['jurusan'] == 'Teknik Komputer dan Jaringan') ? 'selected' : '' ?> class="bg-zinc-950 text-zinc-300">Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi" <?= ($data['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : '' ?> class="bg-zinc-950 text-zinc-300">Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi" <?= ($data['jurusan'] == 'Animasi') ? 'selected' : '' ?> class="bg-zinc-950 text-zinc-300">Animasi</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-zinc-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit Update -->
                <div class="mt-2">
                    <button type="submit" name="update" class="w-full bg-gradient-to-r from-red-950 via-red-800 to-red-950 bg-[size:200%_auto] hover:bg-right text-zinc-100 font-bold text-sm py-3.5 px-4 rounded-none shadow-lg border border-red-700/40 transition-all duration-500 flex items-center justify-center gap-2 active:scale-[0.98] cursor-pointer tracking-widest gothic-font">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>UPDATE DATA ALUMNI</span>
                    </button>
                </div>

                <div class="empty:hidden [&>p]:mt-2 [&>p]:p-4 [&>p]:bg-red-950/30 [&>p]:border [&>p]:border-red-900/50 [&>p]:rounded-none [&>p]:text-red-400 [&>p]:text-sm [&>p]:font-bold [&>p]:flex [&>p]:items-center [&>p]:justify-between">
                </div>

            </form>
        </div>
    </main>
</body>

</html>