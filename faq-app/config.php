<?php
$host = "localhost";
$user = "root";     
$pass = "";         
$dbname = "db_bbppks";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]);
    exit();
}
?>