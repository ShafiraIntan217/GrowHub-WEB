<?php
session_start(); 
include 'db_connect.php';

if(isset($_POST['login'])){
    // Membersihkan input
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 

    // Query ke tabel users (pastikan nama tabel di phpMyAdmin adalah 'users')
    $query = "SELECT * FROM users WHERE email_address = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($result) > 0){
        $user_data = mysqli_fetch_assoc($result);
        
        // Simpan data penting ke SESSION
        $_SESSION['login'] = true; // Tanda kunci bahwa user sudah login
        $_SESSION['user_id'] = $user_data['user_id']; 
        $_SESSION['full_name'] = $user_data['full_name']; // Menggunakan full_name sesuai struktur tabelmu
        
        echo "<script>
                alert('Selamat Datang, " . $user_data['full_name'] . "!');
                window.location.href='dashboard_freelancer.php'; 
              </script>";
        exit();
    } else {
        echo "<script>alert('Email atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../login.css">

</head>
<body>
    <header>
    <nav class="navbar">
        <h2 class="logo"><img src="../IMAGES/LOGO_GROWHUB-removebg-preview.png" alt="GrowHub Logo" class="logo-img"> GrowHub</h2>
        <ul class="nav-links">
            <li><a href="../home.html">Home</a></li>
            <li><a href="../about.html">Tentang</a></li>
            <li><a href="../blog.html">Blog</a></li>
            <li><a href="">Kontak</a></li>
        </ul>
        <div class="nav-buttons">
      <a href="../php/login.php" class="btn-primary">Masuk</a>
      <a href="../php/daftar_mahasiswa_1.php" class="btn-outline">Daftar</a>
    </div>
    </nav>
</header>

<div class="container">

    <div class="left">
        <h2>Login</h2>

        <form action="login.php" method="POST">
            <input type="email" placeholder="Email" name="email" required>
            <input type="password" placeholder="Password" name="password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <p style="margin-top:15px; font-size:14px;">
            Don't have an account?
            <a href="../php/daftar_mahasiswa_1.php">Register</a>
        </p>
    </div>

    <div class="right">
        <h2>Hello, Friend!</h2>
</div>

</body>
</html>