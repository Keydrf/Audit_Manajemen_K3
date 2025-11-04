<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "manajemen_k3";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
