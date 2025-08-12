<?php
session_start();
if (!isset($_SESSION['nama'])) {
  echo "<script>
    alert('Silakan masukkan nama terlebih dahulu.');
    window.location.href = 'start.php';
  </script>";
  exit;
}
if (!isset($_SESSION['level'])) $_SESSION['level'] = 1;

if (isset($_GET['next']) && $_SESSION['level'] < 6) {
  $_SESSION['level']++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CarbonIQ - Level <?php echo $_SESSION['level']; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#00b4d8">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .draggable { cursor: grab; touch-action: none; }
    .grid-crossword {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(2.5rem, 1fr));
      gap: 0.5rem;
      justify-items: center;
    }
    body.dark {
      background: linear-gradient(to bottom right, #1e293b, #0f172a);
      color: white;
    }
  </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-white min-h-screen p-4 transition-all duration-300">
  <!-- Dark Mode Toggle -->
  <div class="fixed top-5 right-5 z-10">
    <button id="toggleDark" class="p-2 rounded-full bg-white dark:bg-slate-700 shadow hover:scale-110 transition">
      <i id="darkIcon" class="bi bi-moon text-gray-700 dark:text-white"></i>
    </button>
  </div>

  <div class="max-w-4xl mx-auto text-center mt-4">
    <h1 class="text-2xl sm:text-3xl font-bold text-chemistry dark:text-cyan-400 mb-4">
      Level <?php echo $_SESSION['level']; ?>:
      <?php
        $levelTitles = [
          1 => "Bentuk Metana (CH₄)",
          2 => "Bentuk Etana (C₂H₆)",
          3 => "Bentuk Propana",
          4 => "Bentuk Butana",
          5 => "Bentuk Isobutana",
          6 => "Bentuk Pentana"
        ];
        echo $levelTitles[$_SESSION['level']];
      ?>
    </h1>

    <div id="timer" class="text-lg font-semibold text-cyan-600 mb-4">Waktu: 60s</div>

    <!-- Game Zone -->
    <div class="flex flex-col-reverse md:flex-row gap-6 items-start justify-center">
      <!-- Atom List -->
      <div class="w-full md:w-1/3 p-4 bg-gray-100 dark:bg-gray-800 rounded-xl shadow">
        <h2 class="font-semibold mb-2">Atom</h2>
        <div id="atoms" class="flex flex-wrap gap-3 justify-center">
          <div data-atom="C" class="draggable bg-cyan-600 text-white rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold transition hover:scale-110">C</div>
          <div data-atom="H" class="draggable bg-lime-500 text-white rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold transition hover:scale-110">H</div>
        </div>
      </div>

      <!-- Dropzone -->
      <div class="w-full md:w-2/3 p-4 bg-gray-100 dark:bg-gray-800 rounded-xl shadow">
        <h2 class="font-semibold mb-4">Struktur Molekul</h2>
        <div id="molecule" class="grid-crossword droppable p-4">
          <?php
          $zones = $_SESSION['level'] == 1 ? 5 : ($_SESSION['level'] + 4);
          for ($i = 0; $i < $zones; $i++) {
            echo '<div class="dropzone bg-white dark:bg-gray-700 rounded-lg w-12 h-12 border border-gray-400"></div>';
          }
          ?>
        </div>
      </div>
    </div>

    <!-- Contoh Molekul -->
    <div id="visualisasi" class="my-6">
      <h2 class="font-bold text-lg mb-2">Contoh Molekul (2D)</h2>
      <svg viewBox="0 0 200 200" class="mx-auto w-40 h-40">
        <circle cx="100" cy="100" r="20" fill="#00b4d8" />
        <text x="100" y="105" text-anchor="middle" fill="#fff" font-weight="bold">C</text>
        <circle cx="50" cy="100" r="15" fill="#84cc16" />
        <text x="50" y="105" text-anchor="middle" fill="#fff" font-weight="bold">H</text>
        <circle cx="150" cy="100" r="15" fill="#84cc16" />
        <text x="150" y="105" text-anchor="middle" fill="#fff" font-weight="bold">H</text>
        <circle cx="100" cy="50" r="15" fill="#84cc16" />
        <text x="100" y="55" text-anchor="middle" fill="#fff" font-weight="bold">H</text>
        <circle cx="100" cy="150" r="15" fill="#84cc16" />
        <text x="100" y="155" text-anchor="middle" fill="#fff" font-weight="bold">H</text>
      </svg>
    </div>

    <button onclick="checkAnswer()" class="mt-6 bg-chemistry hover:bg-chemistry-dark text-white px-6 py-2 rounded-lg shadow transition hover:scale-105">
      Cek Jawaban
    </button>
    <a href="start.php?reset=1" class="mt-4 block text-blue-600 underline text-sm">Ulangi dari Awal</a>

  </div>

  <audio id="soundCorrect" src="audio/success.mp3" preload="auto"></audio>
  <audio id="soundWrong" src="audio/fail.mp3" preload="auto"></audio>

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

    const dropzones = document.querySelectorAll('.dropzone');
    const atoms = document.querySelectorAll('.draggable');
    const timerEl = document.getElementById('timer');
    let time = 60;
    let touchedAtom = null;
    const soundCorrect = document.getElementById('soundCorrect');
    const soundWrong = document.getElementById('soundWrong');

    let interval = setInterval(() => {
      time--;
      timerEl.textContent = `Waktu: ${time}s`;
      if (time <= 0) {
        clearInterval(interval);
        soundWrong.play();
        Swal.fire('⏰ Waktu Habis!', 'Coba lagi dari awal.', 'error').then(() => location.reload());
      }
    }, 1000);

    atoms.forEach(atom => {
      atom.setAttribute('draggable', true);
      atom.addEventListener('dragstart', (e) => {
        e.dataTransfer.setData('text/plain', atom.dataset.atom);
      });
      atom.addEventListener('touchstart', () => {
        touchedAtom = atom.dataset.atom;
        atom.classList.add('opacity-50');
      });
      atom.addEventListener('touchend', () => {
        atom.classList.remove('opacity-50');
      });
    });

    dropzones.forEach(zone => {
      zone.addEventListener('dragover', (e) => {
        e.preventDefault();
        zone.classList.add('bg-cyan-100');
      });
      zone.addEventListener('dragleave', () => {
        zone.classList.remove('bg-cyan-100');
      });
      zone.addEventListener('drop', (e) => {
        e.preventDefault();
        zone.classList.remove('bg-cyan-100');
        const atom = e.dataTransfer.getData('text/plain');
        if (atom) {
          zone.innerHTML = `<div class='text-white bg-chemistry rounded-full w-10 h-10 flex items-center justify-center text-sm'>${atom}</div>`;
        }
      });
      zone.addEventListener('touchstart', () => {
        if (touchedAtom) {
          zone.innerHTML = `<div class='text-white bg-chemistry rounded-full w-10 h-10 flex items-center justify-center text-sm'>${touchedAtom}</div>`;
          touchedAtom = null;
        }
      });
    });

    function checkAnswer() {
      const expected = {
        1: ['C', 'H', 'H', 'H', 'H'],
        2: ['C', 'C', 'H', 'H', 'H', 'H', 'H', 'H'],
        3: ['C', 'C', 'C', 'H', 'H', 'H', 'H', 'H', 'H', 'H'],
        4: ['C', 'C', 'C', 'C', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H'],
        5: ['C', 'C', 'C', 'C', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H'],
        6: ['C', 'C', 'C', 'C', 'C', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H', 'H'],
      }[<?php echo $_SESSION['level']; ?>];

      const result = Array.from(dropzones).map(z => z.textContent.trim()).filter(Boolean);
      const user = "<?php echo $_SESSION['nama']; ?>";

      if (!user) {
        soundWrong.play();
        Swal.fire('Nama Tidak Ditemukan!', 'Silakan mulai dari awal.', 'error');
        return;
      }

      if (JSON.stringify(result.sort()) === JSON.stringify(expected.sort())) {
        soundCorrect.play();

        fetch('simpan_leaderboard.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ nama: user, level: <?php echo $_SESSION['level']; ?>, waktu: time })
        });

        Swal.fire('✅ Benar!', `Selamat ${user}, kamu berhasil menyelesaikan level ini!`, 'success').then(() => {
          <?php if ($_SESSION['level'] < 6) { ?>
            location.href = '?next=1';
          <?php } else { ?>
            Swal.fire('🎉 Tamat!', `${user}, kamu telah menyelesaikan semua level!`, 'success');
          <?php } ?>
        });
      } else {
        soundWrong.play();
        Swal.fire('🔁 Masih Salah!', 'Periksa lagi susunan atommu.', 'warning');
      }
    }
  </script>
</body>
</html>
