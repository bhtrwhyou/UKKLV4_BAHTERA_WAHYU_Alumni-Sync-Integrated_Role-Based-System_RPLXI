<?php
session_start();
include __DIR__ . '/../koneksi.php';
if ($_SESSION['role'] != "admin") {
    header("Location: ./auth/login.php");
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Data Alumni</title>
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

    <!-- Header / Navbar Kuno nan Elegan -->
    <header>
        <nav class="fixed top-0 left-0 w-full bg-zinc-950/90 text-zinc-100 py-3.5 px-4 shadow-[0_2px_20px_rgba(0,0,0,0.9)] z-50 backdrop-blur-md border-b border-red-950">
            <div class="container mx-auto max-w-7xl flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-xl font-bold tracking-wider gothic-font text-zinc-100">MANAJEMEN DATA ALUMNI</h1>
                    <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-[0.15em] bg-red-950/60 text-red-400 px-2.5 py-0.5 rounded-none border border-red-900/40 gothic-font">Admin Panel</span>
                </div>

                <div class="flex flex-wrap items-center justify-center md:justify-end gap-5 w-full md:w-auto">
                    <div class="flex items-center gap-5 text-xs font-bold tracking-widest gothic-font">
                        <a href="./dashboard.php" class="relative py-1 text-red-500 border-b-2 border-red-800 transition-all">DASHBOARD</a>
                        <a href="./create.php" class="text-zinc-400 hover:text-zinc-100 py-1 transition-colors">TAMBAH</a>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-center">
                        <!-- Indikator Admin Aktif -->
                        <div class="bg-zinc-900 text-zinc-100 py-2 px-4 text-xs font-bold rounded-none flex items-center gap-2 border border-zinc-800 shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-red-500">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <p class="gothic-font tracking-wide"><?= $_SESSION['username'] ?></p>
                        </div>
                        <!-- Tombol Keluar -->
                        <a href="../logout.php" class="border border-red-900 bg-red-950/40 hover:bg-red-900 text-zinc-100 text-xs py-2 px-4 font-bold rounded-none transition-all duration-200 flex items-center gap-2 active:scale-[0.98] gothic-font tracking-wider">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m16 17 5-5-5-5" />
                                <path d="M21 12H9" />
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            </svg>
                            <p>LOGOUT</p>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="container mx-auto max-w-7xl pt-28 pb-12 px-4">

        <div id="content"></div>

        <!-- Bilah Pencarian & Tombol Tambah -->
        <div class="bg-zinc-950/80 backdrop-blur-md p-6 rounded-none shadow-[0_0_30px_rgba(0,0,0,0.5)] border border-zinc-900 mb-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">

            <div class="flex-1 max-w-2xl">
                <!-- Form Pencarian -->
                <form method="GET" class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input type="text" name="cari" placeholder="Cari Nama / Tahun Lulus / Jurusan..."
                            value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>"
                            class="w-full pl-10 pr-4 py-2.5 bg-zinc-900/50 border border-zinc-800 rounded-none text-sm text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-red-800 focus:bg-zinc-900 focus:ring-1 focus:ring-red-950 transition-all duration-200">
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-red-950 to-red-900 hover:from-red-900 hover:to-red-800 text-zinc-100 font-bold text-sm px-6 py-2.5 rounded-none cursor-pointer border border-red-800/40 tracking-wider gothic-font transition-all duration-200">
                        CARI
                    </button>

                    <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                        <a href="dashboard.php" class="bg-zinc-900 hover:bg-zinc-800 text-zinc-400 p-2.5 rounded-none transition-colors border border-zinc-800 flex items-center justify-center" title="Reset Pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Tombol Tambah Data -->
            <div class="flex items-center justify-end">
                <a href="./create.php" class="w-full md:w-auto bg-gradient-to-r from-red-900 via-red-800 to-red-900 hover:from-red-800 hover:to-red-700 text-white font-bold text-sm px-5 py-2.5 rounded-none shadow-lg transition-all duration-200 flex items-center justify-center gap-2 border border-red-700/30 active:scale-[0.98] gothic-font tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>TAMBAH ALUMNI</span>
                </a>
            </div>
        </div>

        <!-- Tabel Dashboard Utama -->
        <div class="bg-zinc-950/80 backdrop-blur-md rounded-none shadow-[0_0_40px_rgba(0,0,0,0.7)] border border-zinc-900 overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-900 border-b border-red-950 text-xs font-bold text-zinc-400 uppercase tracking-widest gothic-font">
                            <th class="px-6 py-4 text-center w-20">No</th>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Tahun Lulus</th>
                            <th class="px-6 py-4">Jurusan/Program Studi</th>
                            <th class="px-6 py-4 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">

                        <?php
                        if (isset($_GET['cari'])) {
                            $cari = $_GET['cari'];
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni
                             WHERE username LIKE '%$cari%'
                             OR angkatan LIKE '%$cari%'
                             OR jurusan LIKE '%$cari%'");
                        } else {
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni");
                        }
                        ?>

                        <?php
                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "<tr class='hover:bg-red-950/10 border-b border-zinc-900/50 transition-colors duration-150 text-sm text-zinc-400 font-medium'>
                                 <td class='px-6 py-4 text-center font-bold text-zinc-600 gothic-font'>{$data['id']}</td>
                                 <td class='px-6 py-4 font-semibold text-zinc-200'>{$data['username']}</td>
                                 <td class='px-6 py-4'>
                                     <span class='inline-flex items-center bg-zinc-900 text-red-400 text-xs px-3 py-1 rounded-none font-bold border border-red-950 gothic-font tracking-wide shadow-sm'>
                                         {$data['angkatan']}
                                     </span>
                                 </td>
                                 <td class='px-6 py-4 text-zinc-400'>{$data['jurusan']}</td>
                                 <td class='px-6 py-4'>
                                     <div class='flex items-center justify-center gap-3 gothic-font text-xs tracking-wider'>
                                         <a href='./update.php?id={$data['id']}' class='font-bold bg-zinc-900 hover:bg-zinc-800 text-zinc-300 py-1.5 px-3 rounded-none transition-colors border border-zinc-800'>
                                             EDIT
                                         </a>
                                         <a href='./delete.php?id={$data['id']}' onclick=\"return confirm('Yakin ingin hapus?')\" class='font-bold bg-red-950/40 hover:bg-red-900 text-red-400 hover:text-zinc-100 py-1.5 px-3 rounded-none transition-all border border-red-900/50'>
                                             HAPUS
                                         </a>
                                     </div>
                                 </td>
                             </tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="p-8 text-center text-zinc-600 text-sm font-medium">
                    <p class="italic">Tidak ada memori atau data alumni yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer Kegelapan Abadi -->
    <footer class="mt-auto shrink-0 w-full bg-zinc-950 text-zinc-400 border-t border-red-950">
        <div class="pt-5 py-1">
            <div class="container mx-auto max-w-7xl flex flex-col justify-center gap-3">
                <h1 class="text-xl text-center font-bold text-zinc-100 tracking-wider gothic-font">MANAJEMEN DATA ALUMNI</h1>
                <p class="text-xs text-center text-zinc-500 max-w-xl mx-auto leading-relaxed">Portal alumni untuk pantau perjalanan karir , <br> Mempererat hubungan alumni dan menjaga kolaborasi aktif antar generasi...</p>
            </div>
        </div>

        <div class="w-full h-[1px] bg-gradient-to-r from-transparent via-red-950 to-transparent mt-6 mb-4 max-w-4xl mx-auto"></div>

        <div class="pb-4 flex-col text-center text-[11px] text-zinc-600 tracking-widest gothic-font">
            <p>&copy; 2026 <span class="text-red-900 font-bold">naikterus.id</span></p>
        </div>
    </footer>

</body>

</html>