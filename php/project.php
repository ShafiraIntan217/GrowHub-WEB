<?php
session_start();
include 'db_connect.php'; 

// Proteksi: Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['full_name'];

// Ambil data UMKM milik user yang sedang login secara otomatis
$query_umkm = mysqli_query($conn, "SELECT umkm_id, business_name FROM umkm WHERE user_id = '$user_id'");
$data_umkm = mysqli_fetch_assoc($query_umkm);

// Jika user belum punya UMKM, lempar ke halaman registrasi
if (!$data_umkm) {
    echo "<script>alert('Anda harus mendaftarkan UMKM terlebih dahulu!'); window.location.href='umkm_register.php';</script>";
    exit;
}

$auto_umkm_id = $data_umkm['umkm_id'];
$nama_bisnis  = $data_umkm['business_name'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title        = mysqli_real_escape_string($conn, $_POST['judul_proyek']);
    $category     = mysqli_real_escape_string($conn, $_POST['kategori']);
    $description  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $budget       = mysqli_real_escape_string($conn, $_POST['budget']);
    $deadline     = mysqli_real_escape_string($conn, $_POST['deadline']);
    $address      = mysqli_real_escape_string($conn, $_POST['alamat']); 
    $requirements = mysqli_real_escape_string($conn, $_POST['persyaratan']); 
    
    $file_name = "";
    if (isset($_FILES['file_referensi']) && $_FILES['file_referensi']['error'] == 0) {
        $file_name = time() . "_" . $_FILES['file_referensi']['name']; 
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        move_uploaded_file($_FILES['file_referensi']['tmp_name'], $upload_dir . $file_name);
    }

    $sql = "INSERT INTO project (umkm_id, project_title, category, description, project_budget, deadline, project_address, requirements, reference_file, status) 
            VALUES ('$auto_umkm_id', '$title', '$category', '$description', '$budget', '$deadline', '$address', '$requirements', '$file_name', 'Open')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berhasil! Proyek dipublikasikan.'); window.location.href='dashboard_freelancer.php';</script>";
    } else {
        echo "<div class='bg-red-500 text-white p-4 rounded-lg m-4'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrowHub - Buat Proyek Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden text-gray-800">

    <aside class="w-64 bg-[#0b51b7] text-white flex flex-col justify-between shrink-0 transition-all duration-300">
        <div class="flex flex-col">
            <div class="h-20 flex items-center px-6 gap-3">
                <div class="bg-white p-1.5 rounded-lg flex items-center justify-center w-8 h-8 shadow-sm">
                    <img src="../IMAGES/LOGO_GROWHUB-removebg-preview.png" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-xl font-bold tracking-wide">GrowHub</span>
            </div>

            <div class="px-6 mb-6">
                <div class="bg-[#1e60c0] rounded-xl p-3 flex items-center gap-3">
                    <div class="text-blue-200"><i class="fa-solid fa-user text-lg"></i></div>
                    <div>
                        <p class="text-[10px] text-blue-200 uppercase leading-none mb-1">Role</p>
                        <p id="sidebar-role-text" class="font-semibold text-sm leading-none">UMKM</p>
                    </div>
                </div>
            </div>

            <nav class="px-3 space-y-1">
                <a href="dashboard_freelancer.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-lg text-sm transition-colors">
                    <i class="fa-solid fa-border-all w-5"></i> Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-lg text-sm transition-colors">
                    <i class="fa-solid fa-magnifying-glass w-5"></i> Jelajahi Proyek
                </a>
                
                <a href="project.php" class="flex items-center gap-3 px-3 py-2.5 bg-[#1e60c0] text-white rounded-lg text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-circle-plus w-5 text-yellow-400"></i> Buat Proyek
                </a>

                <a href="profil.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-lg text-sm transition-colors">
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
                    <div class="text-[11px] text-gray-500 uppercase font-bold tracking-wider">UMKM Mode</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#0b51b7] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    <?php echo strtoupper(substr($nama_user, 0, 1)); ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 bg-[#f8fafc]">
            <div class="max-w-3xl mx-auto py-6">
                <div class="text-center mb-10">
                    <div class="w-12 h-12 bg-blue-50 text-[#0b51b7] rounded-xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                        <i class="fa-solid fa-circle-plus text-xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900">Buat Proyek Baru</h1>
                    <p class="text-sm text-gray-500 mt-2">Mempublikasikan proyek untuk bisnis <span class="text-[#0b51b7] font-bold"><?php echo $nama_bisnis; ?></span></p>
                </div>

                <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
                    
                    <input type="hidden" name="umkm_id" value="<?php echo $auto_umkm_id; ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">Judul Proyek</label>
                            <input type="text" name="judul_proyek" placeholder="Contoh: Desain Logo Kuliner" required class="w-full border border-gray-200 p-3 rounded-xl focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">Kategori</label>
                            <select name="kategori" required class="w-full border border-gray-200 p-3 rounded-xl bg-white outline-none focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7]">
                                <option value="" disabled selected>Pilih kategori</option>
                                <option value="Desain Logo">Desain Logo</option>
                                <option value="Website">Website</option>
                                <option value="Mobile App">Mobile App</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Deskripsi Proyek</label>
                        <textarea name="deskripsi" rows="4" placeholder="Jelaskan detail pekerjaan..." required class="w-full border border-gray-200 p-3 rounded-xl focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] outline-none transition resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">Budget (Rp)</label>
                            <input type="number" name="budget" placeholder="500000" required class="w-full border border-gray-200 p-3 rounded-xl outline-none focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">Batas Waktu</label>
                            <input type="date" name="deadline" required class="w-full border border-gray-200 p-3 rounded-xl outline-none focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] transition text-gray-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Lokasi Proyek</label>
                        <input type="text" name="alamat" placeholder="Contoh: Surabaya / Remote" required class="w-full border border-gray-200 p-3 rounded-xl focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Persyaratan</label>
                        <textarea name="persyaratan" rows="3" placeholder="Contoh: Menguasai Adobe Illustrator..." class="w-full border border-gray-200 p-3 rounded-xl focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] outline-none transition resize-none"></textarea>
                    </div>

                    <div id="upload-box" class="group border-2 border-dashed border-gray-200 rounded-2xl p-10 flex flex-col items-center justify-center text-gray-400 hover:bg-blue-50 hover:border-blue-300 transition cursor-pointer">
                        <i class="fas fa-upload text-2xl mb-3 group-hover:text-blue-600 transition"></i>
                        <p id="file-label" class="text-sm font-medium group-hover:text-gray-600 transition">Upload file referensi (opsional)</p>
                        <input type="file" name="file_referensi" id="file_input" class="hidden">
                    </div>

                    <button type="submit" class="w-full bg-[#0b51b7] text-white py-4 rounded-xl font-bold hover:bg-blue-800 shadow-lg shadow-blue-100 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Publikasikan Proyek
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Logika File Upload
        const uploadBox = document.getElementById('upload-box');
        const fileInput = document.getElementById('file_input');
        const fileLabel = document.getElementById('file-label');

        uploadBox.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                fileLabel.innerText = "Terpilih: " + fileInput.files[0].name;
                fileLabel.classList.add('text-blue-600', 'font-bold');
            }
        });
    </script>
</body>
</html>