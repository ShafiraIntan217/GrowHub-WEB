<?php
session_start();
include 'db_connect.php';

// Proteksi: Harus login dulu
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Ambil data user untuk profil
$query_user = "SELECT * FROM users WHERE user_id = '$user_id'";
$result_user = mysqli_query($conn, $query_user);
$user = mysqli_fetch_assoc($result_user);

// 2. Ambil data UMKM (untuk ditampilkan saat switch aktif)
$query_cek_umkm = "SELECT * FROM umkm WHERE user_id = '$user_id'";
$result_cek = mysqli_query($conn, $query_cek_umkm);
$sudah_punya_umkm = mysqli_num_rows($result_cek) > 0;
$data_umkm = mysqli_fetch_assoc($result_cek);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - GrowHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden text-gray-800">

    <aside class="w-64 bg-[#0d47a1] text-white flex flex-col justify-between shrink-0 transition-all duration-300">
        <div class="flex flex-col">
            <div class="h-20 flex items-center px-6 gap-3">
                <div class="bg-white p-1.5 rounded-lg flex items-center justify-center w-8 h-8 shadow-sm">
                    <img src="../IMAGES/LOGO_GROWHUB-removebg-preview.png" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-xl font-bold">GrowHub</span>
            </div>
            
            <nav class="px-3 mt-4 space-y-1">
                <a href="dashboard_freelancer.php" id="link-dashboard" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-border-all w-5"></i> Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-magnifying-glass w-5"></i> Jelajahi Proyek
                </a>
                
                <a href="project.php" id="menu-buat-proyek" class="hidden flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-circle-plus w-5 text-yellow-400"></i> Buat Proyek
                </a>

                <a href="profil.php" class="flex items-center gap-3 px-3 py-2.5 bg-[#1e60c0] text-white rounded-md text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-user w-5"></i> Profil
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-blue-800/30">
            <a href="logout.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#0d47a1] rounded-md transition-colors text-sm">
                <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-end px-8 shrink-0">
            <div class="flex items-center gap-3">
                <div class="text-sm text-right">
                    <div class="font-semibold text-gray-900"><?php echo $user['full_name']; ?></div>
                    <div id="header-role-text" class="text-[11px] text-gray-500 uppercase">Freelancer</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#0d47a1] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 bg-[#f8fafc]">
            <div class="max-w-4xl mx-auto space-y-6">
                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="h-32 bg-[#0d47a1] relative">
                        <button class="absolute top-4 right-4 bg-white/20 hover:bg-white/30 text-white px-4 py-1.5 rounded-lg text-xs font-medium backdrop-blur-md transition">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </button>
                    </div>
                    <div class="px-8 pb-8 flex items-end -mt-12 gap-6">
                        <div class="w-24 h-24 bg-white rounded-2xl shadow-md p-1.5 relative z-10">
                            <div class="w-full h-full bg-blue-50 rounded-xl flex items-center justify-center text-[#0d47a1] text-3xl font-bold border border-blue-100">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                        </div>
                        <div class="flex-1 pt-14">
                            <h2 class="text-xl font-bold text-gray-900 leading-none"><?php echo $user['full_name']; ?></h2>
                            <p class="text-sm text-gray-500 mt-2">Mahasiswa - Sistem Informasi</p>
                            <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                                <span><i class="fa-solid fa-location-dot mr-1 text-blue-500"></i> Surabaya</span>
                                <span><i class="fa-solid fa-envelope mr-1 text-blue-500"></i> <?php echo $user['email_address']; ?></span>
                                <span class="text-yellow-500 font-bold"><i class="fa-solid fa-star mr-1"></i> 4.8/5.0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($sudah_punya_umkm): ?>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-gray-900 leading-tight">Mode Profil</h3>
                                <p class="text-xs text-gray-500 mt-1">Anda sedang melihat sebagai <span id="text-role-active" class="text-[#0d47a1] font-semibold">Freelancer</span></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-medium text-gray-400">Freelancer</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="role-switcher" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#0b51b7] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                                </label>
                                <span class="text-xs font-medium text-gray-400">UMKM</span>
                            </div>
                        </div>
                    </div>

                    <div id="section-umkm" class="hidden bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="font-bold text-sm text-gray-900 uppercase tracking-wider">Info UMKM</h3>
                            <a href="project.php" class="bg-[#0d47a1] text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-blue-800 transition">Buat Proyek Baru →</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-solid fa-shop"></i></div>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Nama Bisnis</p>
                                    <p class="text-sm font-semibold"><?php echo $data_umkm['business_name']; ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-solid fa-tag"></i></div>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Kategori</p>
                                    <p class="text-sm font-semibold capitalize"><?php echo $data_umkm['category']; ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-solid fa-location-arrow"></i></div>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Alamat UMKM</p>
                                    <p class="text-sm font-semibold"><?php echo $data_umkm['address']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div id="section-freelancer" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-sm text-gray-900 mb-6 uppercase tracking-wider">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Nomor Telepon</p>
                                <p class="text-sm font-semibold text-gray-800">0812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-regular fa-calendar-days"></i></div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Tanggal Lahir</p>
                                <p class="text-sm font-semibold text-gray-800">15 May 1999</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-blue-50 text-[#0d47a1] rounded-xl flex items-center justify-center"><i class="fa-solid fa-house"></i></div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Alamat Rumah</p>
                                <p class="text-sm font-semibold text-gray-800">Nganjuk, Jawa Timur</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!$sudah_punya_umkm): ?>
                    <div class="bg-blue-50 rounded-2xl border border-blue-100 p-6 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-[#0d47a1] shadow-sm">
                                <i class="fa-solid fa-shop text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">Punya UMKM?</h3>
                                <p class="text-xs text-gray-600">Daftarkan bisnis Anda untuk mulai membuat proyek.</p>
                            </div>
                        </div>
                        <a href="umkm_register.php" class="bg-[#0d47a1] hover:bg-blue-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition flex items-center gap-2 shadow-lg shadow-blue-200">
                            Daftarkan UMKM <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-3 gap-6">
                    <div class="col-span-1 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <h4 class="font-bold text-sm mb-6 uppercase tracking-wider text-gray-400 text-[10px]">Statistik</h4>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div><p class="text-xl font-bold">12</p><p class="text-[9px] text-gray-400 uppercase">Proyek</p></div>
                            <div><p class="text-xl font-bold">8</p><p class="text-[9px] text-gray-400 uppercase">Sertifikat</p></div>
                            <div><p class="text-xl font-bold">4.8</p><p class="text-[9px] text-gray-400 uppercase">Rating</p></div>
                        </div>
                    </div>

                    <div class="col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <h4 class="font-bold text-sm mb-4 uppercase tracking-wider text-gray-400 text-[10px]">Keahlian</h4>
                        <div class="flex flex-wrap gap-2">
                            <?php 
                            $skills = ["Desain Grafis", "Figma", "UI/UX Design", "PHP", "MySQL"];
                            foreach($skills as $skill): ?>
                            <span class="px-3 py-1 bg-blue-50 text-[#0d47a1] text-xs font-medium rounded-full border border-blue-100"><?php echo $skill; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-sm mb-6 uppercase tracking-wider text-gray-400 text-[10px]">Proyek Selesai</h4>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-xl transition">
                            <div><p class="text-sm font-bold text-gray-800">Logo Toko Roti Makmur</p><p class="text-[10px] text-gray-400 mt-0.5">Mar 2026</p></div>
                            <div class="text-yellow-400 text-xs"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                        </div>
                        <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-xl transition border-t border-gray-50">
                            <div><p class="text-sm font-bold text-gray-800">Konten IG Warung Seblak</p><p class="text-[10px] text-gray-400 mt-0.5">Feb 2026</p></div>
                            <div class="text-yellow-400 text-xs"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star text-gray-300"></i></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        const switcher = document.getElementById('role-switcher');
        const linkDashboard = document.getElementById('link-dashboard');
        const menuBuatProyek = document.getElementById('menu-buat-proyek');
        const sectionFreelancer = document.getElementById('section-freelancer');
        const sectionUmkm = document.getElementById('section-umkm');
        const textRoleActive = document.getElementById('text-role-active');
        const headerRoleText = document.getElementById('header-role-text');

        if(switcher) {
            switcher.addEventListener('change', function() {
                if (this.checked) {
                    // --- AKTIFKAN MODE UMKM ---
                    linkDashboard.href = "dashboard_umkm.php"; 
                    menuBuatProyek.classList.remove('hidden');
                    sectionFreelancer.classList.add('hidden');
                    sectionUmkm.classList.remove('hidden');
                    textRoleActive.innerText = "UMKM";
                    if(headerRoleText) headerRoleText.innerText = "UMKM";
                } else {
                    // --- AKTIFKAN MODE FREELANCER ---
                    linkDashboard.href = "dashboard_freelancer.php";
                    menuBuatProyek.classList.add('hidden');
                    sectionFreelancer.classList.remove('hidden');
                    sectionUmkm.classList.add('hidden');
                    textRoleActive.innerText = "Freelancer";
                    if(headerRoleText) headerRoleText.innerText = "Freelancer";
                }
            });
        }
    </script>
</body>
</html>