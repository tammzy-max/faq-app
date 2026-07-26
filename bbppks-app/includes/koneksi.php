<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_bbppks"; // <--- GANTI SESUAI NAMA DATABASE KAMU DI PHPMYADMIN

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>