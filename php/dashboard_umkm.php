<?php
session_start();
include 'db_connect.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['full_name'];

// 2. Ambil data UMKM milik user ini
$query_umkm = mysqli_query($conn, "SELECT * FROM umkm WHERE user_id = '$user_id'");
$data_umkm = mysqli_fetch_assoc($query_umkm);

// Jika belum punya UMKM, lempar ke registrasi
if (!$data_umkm) {
    header("Location: umkm_register.php");
    exit;
}

$umkm_id = $data_umkm['umkm_id'];
$nama_bisnis = $data_umkm['business_name'];

// 3. Ambil data Proyek milik UMKM ini
$query_proyek_anda = "SELECT * FROM project WHERE umkm_id = '$umkm_id' ORDER BY project_id DESC LIMIT 4";
$result_proyek = mysqli_query($conn, $query_proyek_anda);

// 4. Hitung Statistik (Contoh sederhana, bisa dikembangkan dengan COUNT SQL)
$total_proyek = mysqli_num_rows(mysqli_query($conn, "SELECT project_id FROM project WHERE umkm_id = '$umkm_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard UMKM - GrowHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden text-gray-800">

    <aside class="w-64 bg-[#0b51b7] text-white flex flex-col justify-between shrink-0">
        <div class="flex flex-col">
            <div class="h-20 flex items-center px-6 gap-3">
                <div class="bg-white p-1.5 rounded-lg flex items-center justify-center w-8 h-8">
                    <img src="../IMAGES/LOGO_GROWHUB-removebg-preview.png" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-xl font-bold">GrowHub</span>
            </div>

            <div class="px-6 mb-6">
                <div class="bg-[#1e60c0] rounded-xl p-3 flex items-center gap-3">
                    <div class="text-blue-200"><i class="fa-solid fa-shop"></i></div>
                    <div>
                        <p class="text-[10px] text-blue-200 uppercase leading-none mb-1">UMKM</p>
                        <p class="font-semibold text-sm leading-none"><?php echo $nama_bisnis; ?></p>
                    </div>
                </div>
            </div>

            <nav class="px-3 space-y-1">
                <a href="dashboard_umkm.php" class="flex items-center gap-3 px-3 py-2.5 bg-[#1e60c0] text-white rounded-lg text-sm font-medium">
                    <i class="fa-solid fa-border-all w-5"></i> Dashboard
                </a>
                <a href="project.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-circle-plus w-5"></i> Buat Proyek
                </a>
                <a href="profil.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-user w-5"></i> Profil
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-blue-800/30">
            <a href="logout.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-end px-8 shrink-0">
            <div class="flex items-center gap-3">
                <div class="text-sm text-right">
                    <div class="font-semibold text-gray-900"><?php echo $nama_user; ?></div>
                    <div class="text-[11px] text-gray-500 uppercase">UMKM Admin</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#0b51b7] text-white flex items-center justify-center font-bold text-sm">
                    <?php echo strtoupper(substr($nama_user, 0, 1)); ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 bg-[#f8fafc]">
            <div class="max-w-6xl mx-auto">
                
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard <?php echo $nama_bisnis; ?></h1>
                    <p class="text-gray-500 text-sm mt-1">Kelola proyek dan temukan freelancer terbaik untuk bisnis Anda.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <a href="project.php" class="bg-white p-6 rounded-2xl border border-gray-100 flex items-center gap-4 shadow-sm hover:shadow-md transition cursor-pointer">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-[#0b51b7]">
                            <i class="fa-solid fa-plus-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">Buat Proyek</p>
                            <p class="text-xs text-gray-500">Publikasikan kebutuhan baru</p>
                        </div>
                    </a>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 flex items-center gap-4 shadow-sm hover:shadow-md transition cursor-pointer">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-[#0b51b7]">
                            <i class="fa-solid fa-chart-line text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">Lihat Proyek</p>
                            <p class="text-xs text-gray-500">Kelola proyek Anda</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mb-1">Total Proyek</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $total_proyek; ?></p>
                            <p class="text-[10px] text-gray-400 mt-1">+2 bulan ini</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center"><i class="fa-solid fa-briefcase"></i></div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mb-1">Sedang Dikerjakan</p>
                            <p class="text-2xl font-bold text-gray-900">2</p>
                            <p class="text-[10px] text-gray-400 mt-1">1 mendekati deadline</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center"><i class="fa-regular fa-clock"></i></div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mb-1">Selesai</p>
                            <p class="text-2xl font-bold text-gray-900">4</p>
                            <p class="text-[10px] text-gray-400 mt-1">+1 bulan ini</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center"><i class="fa-regular fa-circle-check"></i></div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mb-1">Pelamar Masuk</p>
                            <p class="text-2xl font-bold text-gray-900">23</p>
                            <p class="text-[10px] text-gray-400 mt-1">+5 minggu ini</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center"><i class="fa-solid fa-users"></i></div>
                    </div>
                </div>

                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Proyek Anda</h3>
                    <a href="#" class="text-sm font-semibold text-[#0b51b7] hover:underline">Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i></a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php while($p = mysqli_fetch_assoc($result_proyek)): ?>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-gray-900 leading-tight"><?php echo $p['project_title']; ?></h4>
                                <p class="text-xs text-gray-400 mt-1"><?php echo $nama_bisnis; ?></p>
                            </div>
                            <span class="px-3 py-1 bg-blue-600 text-white text-[10px] font-bold rounded-full uppercase"><?php echo $p['status']; ?></span>
                        </div>
                        <div class="flex justify-between items-center mt-6">
                            <p class="font-bold text-[#0b51b7]">Rp <?php echo number_format($p['project_budget'], 0, ',', '.'); ?></p>
                            <p class="text-[10px] text-gray-400"><?php echo date('d M Y', strtotime($p['deadline'])); ?></p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

            </div>
        </div>
    </main>

</body>
</html>