<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pengaduan";

// Menggunakan PDO karena lebih aman dari SQL Injection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>