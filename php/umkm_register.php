<?php
session_start();
include 'db_connect.php';

// Proteksi: Pastikan user login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id_login = $_SESSION['user_id'];
$nama_user = $_SESSION['full_name'];

if(isset($_POST['register_umkm'])){
    // Mengambil ID dari hidden input (yang bersumber dari session)
    $user_id = $_POST['user_id']; 
    $business_name = mysqli_real_escape_string($conn, $_POST['business_name']);
    $category = $_POST['category'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $supporting_file = mysqli_real_escape_string($conn, $_POST['supporting_file']);

    // Cek duplikasi agar 1 user tetap 1 UMKM
    $cek = mysqli_query($conn, "SELECT user_id FROM umkm WHERE user_id = '$user_id'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Anda sudah terdaftar memiliki UMKM!'); window.location.href='profil.php';</script>";
        exit;
    }

    $sql = "INSERT INTO umkm (user_id, business_name, category, address, description, supporting_file) 
            VALUES ('$user_id', '$business_name', '$category', '$address', '$description', '$supporting_file')";

    if($conn->query($sql)){
        echo "<script>alert('Pendaftaran Berhasil!'); window.location.href='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar UMKM - GrowHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden">

    <aside class="w-64 bg-[#0b51b7] text-white flex flex-col justify-between shrink-0">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-10">
                <div class="bg-white p-1.5 rounded-lg w-8 h-8 flex items-center justify-center shadow-sm">
                    <img src="../IMAGES/LOGO_GROWHUB-removebg-preview.png" class="w-full h-full object-contain">
                </div>
                <span class="text-xl font-bold">GrowHub</span>
            </div>
            <nav class="space-y-1">
                <a href="dashboard_freelancer.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-border-all w-5"></i> Dashboard
                </a>
                <a href="profil.php" class="flex items-center gap-3 px-3 py-2.5 text-white/80 hover:text-white hover:bg-[#1e60c0] rounded-md transition-colors text-sm">
                    <i class="fa-solid fa-user w-5"></i> Profil
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-end px-8 shrink-0">
            <div class="flex items-center gap-3">
                <div class="text-sm text-right">
                    <div class="font-semibold text-gray-900"><?php echo $nama_user; ?></div>
                    <div class="text-[11px] text-gray-400">Freelancer</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#0b51b7] text-white flex items-center justify-center font-bold text-sm">
                    <?php echo strtoupper(substr($nama_user, 0, 1)); ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-2xl mx-auto py-6">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Daftarkan UMKM Anda</h1>
                    <p class="text-sm text-gray-500 mt-2">Lengkapi data untuk mulai membuat proyek.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <form action="umkm_register.php" method="POST" class="space-y-5">
                        
                        <input type="hidden" name="user_id" value="<?php echo $user_id_login; ?>">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Bisnis</label>
                            <input type="text" name="business_name" required class="w-full border border-gray-300 px-4 py-2.5 rounded-lg outline-none focus:ring-1 focus:ring-[#0b51b7] focus:border-[#0b51b7] transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                            <select name="category" required class="w-full border border-gray-300 px-4 py-2.5 rounded-lg bg-white focus:ring-1 focus:ring-[#0b51b7] outline-none">
                                <option value="" disabled selected>Pilih kategori</option>
                                <option value="kuliner">Kuliner</option>
                                <option value="fashion">Fashion</option>
                                <option value="teknologi">Teknologi</option>
                                <option value="jasa">Jasa</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
                            <input type="text" name="address" required class="w-full border border-gray-300 px-4 py-2.5 rounded-lg outline-none focus:ring-1 focus:ring-[#0b51b7]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                            <textarea name="description" rows="4" required class="w-full border border-gray-300 px-4 py-2.5 rounded-lg outline-none focus:ring-1 focus:ring-[#0b51b7] resize-none"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Bukti Pendukung (Link GDrive/SIUP)</label>
                            <input type="text" name="supporting_file" required class="w-full border border-gray-300 px-4 py-2.5 rounded-lg outline-none focus:ring-1 focus:ring-[#0b51b7]">
                        </div>

                        <button type="submit" name="register_umkm" class="w-full bg-[#0b51b7] text-white font-bold py-3 rounded-xl transition shadow-lg mt-4 hover:bg-blue-800">
                            Daftarkan UMKM
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>