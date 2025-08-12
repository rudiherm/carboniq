<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Leaderboard - CarbonIQ</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-cyan-100 to-blue-200 min-h-screen text-gray-800 py-10 text-center font-sans">

  <h1 class="text-3xl sm:text-4xl font-bold mb-6 text-cyan-700">🏆 Leaderboard CarbonIQ</h1>

  <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-md">
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-cyan-200 text-left text-sm sm:text-base">
          <th class="p-3">#</th>
          <th class="p-3">Nama</th>
          <th class="p-3">Level</th>
          <th class="p-3">Waktu (s)</th>
          <th class="p-3">Tanggal</th>
        </tr>
      </thead>
      <tbody class="text-sm sm:text-base">
        <?php
          $sql = "SELECT username, level, waktu, created_at FROM leaderboard ORDER BY level DESC, waktu ASC LIMIT 10";
          $result = $conn->query($sql);
          $rank = 1;
          while ($row = $result->fetch_assoc()) {
            echo "<tr class='border-b hover:bg-gray-50'>
                    <td class='p-3 text-center'>{$rank}</td>
                    <td class='p-3'>{$row['username']}</td>
                    <td class='p-3'>Level {$row['level']}</td>
                    <td class='p-3'>{$row['waktu']}s</td>
                    <td class='p-3 text-sm text-gray-500'>" . date("d M Y", strtotime($row['created_at'])) . "</td>
                  </tr>";
            $rank++;
          }
        ?>
      </tbody>
    </table>
  </div>

  <a href="start.php" class="mt-8 inline-block text-cyan-600 hover:underline text-sm sm:text-base">🔁 Kembali ke Awal</a>

</body>
</html>
