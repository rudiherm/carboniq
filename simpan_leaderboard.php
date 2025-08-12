<?php
include 'config.php';
$data = json_decode(file_get_contents("php://input"), true);
$nama = $data['nama'] ?? '';
$level = $data['level'] ?? 1;
$waktu = $data['waktu'] ?? 0;

if ($nama && $level && $waktu) {
  $stmt = $conn->prepare("INSERT INTO leaderboard (username, level, waktu) VALUES (?, ?, ?)");
  $stmt->bind_param("sii", $nama, $level, $waktu);
  $stmt->execute();
}
?>
