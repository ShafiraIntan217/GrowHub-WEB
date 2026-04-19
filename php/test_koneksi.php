<?php
echo "TES MASUK<br>";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "03052006", "growhub_db");

if ($conn->connect_error) {
    die("ERROR: " . $conn->connect_error);
}

echo "KONEKSI BERHASIL";
?>