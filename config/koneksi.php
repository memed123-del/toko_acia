<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_acia"; // Sesuaikan dengan nama DB di phpMyAdmin kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>