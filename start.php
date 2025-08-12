<?php
session_start();

// Reset sesi jika pengguna memilih ulang
if (isset($_GET['ulang'])) {
  session_destroy();
  header('Location: start.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama']);
  if ($nama === '') {
    $_SESSION['error'] = "Nama tidak boleh kosong!";
    header('Location: start.php');
    exit;
  }

  $_SESSION['nama'] = $nama;
  $_SESSION['level'] = 1;
  header('Location: game.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CarbonIQ - Mulai Permainan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body.dark {
      background: linear-gradient(to bottom right, #1e293b, #0f172a);
      color: white;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-cyan-200 to-blue-300 min-h-screen flex items-center justify-center text-gray-800 dark:text-white transition-all duration-300">

  <!-- Dark Mode Toggle -->
  <div class="fixed top-4 right-4 z-10">
    <button id="toggleDark" class="p-2 rounded-full bg-white dark:bg-gray-800 shadow hover:scale-110 transition">
      <i id="darkIcon" class="bi bi-moon text-gray-700 dark:text-white"></i>
    </button>
  </div>

  <!-- Form Start -->
  <form method="POST" class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl w-[90%] max-w-md text-center space-y-6 transition">
    <h1 class="text-3xl font-bold text-chemistry dark:text-cyan-400">CarbonIQ</h1>
    <p class="text-gray-600 dark:text-gray-300">Masukkan nama kamu untuk mulai bermain!</p>

    <input type="text" name="nama" autofocus placeholder="Contoh: Rudi"
      class="px-4 py-3 rounded-lg w-full border focus:outline-none focus:ring-2 focus:ring-cyan-500 dark:bg-gray-700 dark:border-gray-600" required />

    <button type="submit" id="startBtn"
      class="w-full bg-chemistry hover:bg-chemistry-dark text-white py-2 rounded-lg shadow transition hover:scale-105">
      🚀 Mulai Permainan
    </button>

    <a href="leaderboard.php" class="block mt-2 text-sm text-blue-700 dark:text-cyan-300 hover:underline">Lihat Leaderboard</a>
  </form>

  <!-- SweetAlert Error -->
  <?php if (isset($_SESSION['error'])): ?>
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'Oops!',
        text: '<?php echo htmlspecialchars($_SESSION["error"], ENT_QUOTES); ?>'
      });
    </script>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            chemistry: '#00b4d8',
            'chemistry-dark': '#0077b6'
          }
        }
      }
    };

    const toggleBtn = document.getElementById('toggleDark');
    const darkIcon = document.getElementById('darkIcon');
    const body = document.body;

    toggleBtn.addEventListener('click', () => {
      body.classList.toggle('dark');
      localStorage.setItem('carboniq-darkmode', body.classList.contains('dark'));
      darkIcon.classList.toggle('bi-moon');
      darkIcon.classList.toggle('bi-sun');
    });

    if (localStorage.getItem('carboniq-darkmode') === 'true') {
      body.classList.add('dark');
      darkIcon.classList.replace('bi-moon', 'bi-sun');
    }

    const btn = document.getElementById('startBtn');
    btn?.addEventListener('click', () => {
      btn.disabled = true;
      btn.innerHTML = '⏳ Memulai...';
    });
  </script>
</body>
</html>
