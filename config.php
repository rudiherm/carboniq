<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carboniq";

// Matikan laporan error ke user
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi tanpa tampilkan error detail ke pengguna
if ($conn->connect_error) {
  error_log("Koneksi database gagal: " . $conn->connect_error); // log ke file error log server
  die("Terjadi kesalahan saat menghubungkan ke server. Silakan coba beberapa saat lagi.");
}
?>
