<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "simpad"; // Pastikan nama database sama dengan yang kamu buat di phpMyAdmin

// Perhatikan variabel ini bernama $conn
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>