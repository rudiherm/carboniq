<?php
include 'config.php'; // koneksi DB

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$level = $data['level'] ?? 1;
$waktu = $data['waktu'] ?? 60;

if ($username && $level && $waktu) {
  $stmt = $conn->prepare("INSERT INTO leaderboard (username, level, waktu) VALUES (?, ?, ?)");
  $stmt->bind_param("sii", $username, $level, $waktu);
  $stmt->execute();
  echo json_encode(["status" => "success"]);
} else {
  echo json_encode(["status" => "failed"]);
}
?>
