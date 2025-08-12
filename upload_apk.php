<?php
session_start();

$hashed_password = '$2y$10$MQSEh2at2Mk1MFEnYqueEeiGAL07YJD1Mm7uqToj.kxpk5q8hMc/.';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: upload_apk.php');
    exit;
}

if (!isset($_SESSION['apk_authenticated'])) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['akses_password'])) {
        if (password_verify($_POST['akses_password'], $hashed_password)) {
            $_SESSION['apk_authenticated'] = true;
            header('Location: upload_apk.php');
            exit;
        } else {
            $error = "Password salah.";
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Proteksi Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="https://tailwindcss.com/_next/static/media/tailwindcss-mark.d52e9897.svg" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fafc 100%);
        }
        .chem-bg-svg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            opacity: 0.10;
        }
        .glass-card {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 8px 32px 0 rgba(60,130,246,0.10);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            border: 1.5px solid #bae6fd;
        }
        .input-style {
            background: #f1f5f9;
            border: 2px solid #bae6fd;
            transition: border 0.2s, background 0.2s;
        }
        .input-style:focus {
            border-color: #06b6d4;
            background: #e0f2fe;
        }
        .gradient-title {
            background: linear-gradient(90deg, #06b6d4 0%, #3b82f6 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }
        .icon-circle {
            background: linear-gradient(135deg, #06b6d4 60%, #3b82f6 100%);
            color: #fff;
            border-radius: 50%;
            width: 3.5rem;
            height: 3.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 4px 16px 0 rgba(6,182,212,0.12);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 text-gray-700 relative overflow-hidden">
    <div class="chem-bg-svg">
        <svg width="100%" height="100%" viewBox="0 0 800 600" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="700" cy="500" r="40" fill="#e0f2fe" />
            <circle cx="150" cy="500" r="30" fill="#bae6fd" />
            <circle cx="400" cy="120" r="60" fill="#06b6d4" opacity="0.08"/>
        </svg>
    </div>
    <div class="w-full max-w-sm sm:max-w-md glass-card p-8 sm:p-12 relative z-10 flex flex-col items-center">
        <img src="logo.png" alt="Logo" class="w-20 h-20 mb-6 rounded-xl shadow-lg border border-blue-100">
        <h2 class="text-3xl font-bold text-center gradient-title mb-6 flex items-center justify-center gap-2">
            CarbonIQ
        </h2>
        <p class="text-gray-500 text-center mb-6 text-base">Masukkan password untuk mengakses halaman upload APK CarbonIQ.</p>
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-4 text-center text-sm border border-red-200 w-full shadow">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="space-y-5 w-full">
            <div>
                <label for="akses_password" class="block text-sm font-semibold mb-2 text-blue-700">Password</label>
                <input type="password" placeholder="Masukkan password anda" name="akses_password" id="akses_password" required class="input-style w-full rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition shadow-sm font-mono text-base">
            </div>
            <div class="text-center">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:from-blue-700 hover:to-cyan-500 text-white px-8 py-2 rounded-full font-semibold shadow-lg transition flex items-center justify-center gap-2 w-full">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </div>
        </form>
        <div class="mt-6 text-center w-full">
            <a href="index.php" class="text-sm text-blue-700 hover:underline flex items-center justify-center gap-1"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
<?php
    exit;
}

$is_uploaded = false;
$error = "";
$info = [];
$download_link = "";
$stat_file = 'stat_upload.txt';
$upload_dir = __DIR__ . '/downloads/';
$filename = 'CarbonIQ.apk';
$target_file = $upload_dir . $filename;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['apk_file'])) {
    if ($_FILES['apk_file']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($upload_dir)) mkdir($upload_dir);

        $tmp_name = $_FILES['apk_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['apk_file']['name'], PATHINFO_EXTENSION));

        if ($file_ext !== 'apk') {
            $error = "File harus berformat APK.";
        } else {
            if (move_uploaded_file($tmp_name, $target_file)) {
                $is_uploaded = true;
                $download_link = "downloads/" . urlencode($filename);
                $info = [
                    'name' => $filename,
                    'size' => round(filesize($target_file) / 1024 / 1024, 2) . ' MB',
                    'time' => date('d M Y H:i'),
                ];
                $count = file_exists($stat_file) ? (int)file_get_contents($stat_file) : 0;
                file_put_contents($stat_file, $count + 1);
            } else {
                $error = "Gagal mengunggah file.";
            }
        }
    } else {
        $error = "Tidak ada file yang dipilih atau terjadi kesalahan.";
    }
}
$total_uploaded = file_exists($stat_file) ? (int)file_get_contents($stat_file) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Upload APK - CarbonIQ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#06b6d4">
    <link rel="icon" type="image/png" href="https://tailwindcss.com/_next/static/media/tailwindcss-mark.d52e9897.svg" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fafc 100%);
        }
        .chem-bg-svg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            opacity: 0.12;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center text-gray-700 px-2 sm:px-4 relative overflow-hidden">
    <div class="chem-bg-svg">
        <svg width="100%" height="100%" viewBox="0 0 800 600" fill="none" xmlns="http://www.w3.org/2000/svg">
            <text x="80" y="120" font-size="80" fill="#06b6d4" font-family="Poppins" opacity="0.7">C</text>
            <text x="200" y="300" font-size="60" fill="#3b82f6" font-family="Poppins" opacity="0.6">O</text>
            <text x="600" y="200" font-size="70" fill="#0ea5e9" font-family="Poppins" opacity="0.5">H</text>
            <circle cx="700" cy="500" r="40" fill="#e0f2fe" />
            <circle cx="150" cy="500" r="30" fill="#bae6fd" />
        </svg>
    </div>
    <div class="w-full max-w-lg bg-white border border-blue-100 p-4 sm:p-8 rounded-2xl shadow-2xl relative z-10 backdrop-blur flex flex-col items-center">
        <img src="logo.png" alt="Logo" class="w-20 h-20 mb-4">
        <div class="flex flex-col sm:flex-row justify-between items-center w-full mb-6 gap-2">
            <h2 class="text-2xl sm:text-3xl font-bold flex items-center gap-2 text-blue-800">
                <i class="fas fa-cloud-upload-alt text-blue-500"></i> Upload APK
            </h2>
            <a href="?logout" class="text-sm text-red-500 hover:underline flex items-center gap-1"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
        <div class="text-sm mb-6 text-gray-500 flex items-center gap-2 w-full justify-center">
            <span>📈 Total file diunggah:</span>
            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded font-mono"><?= $total_uploaded ?></span>
        </div>
        <?php if ($is_uploaded): ?>
            <div class="bg-blue-50/80 text-blue-700 p-4 rounded mb-4 text-sm border border-blue-200 shadow w-full">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-check-circle text-blue-500"></i>
                    <span>🎉 File berhasil diunggah!</span>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-2">
                    <span class="font-bold"><?= htmlspecialchars($info['name']) ?></span>
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded font-mono"><?= $info['size'] ?></span>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <i class="fas fa-clock text-blue-500"></i>
                    <span><?= $info['time'] ?></span>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <i class="fas fa-link text-blue-500"></i>
                    <a href="<?= $download_link ?>" class="text-blue-700 underline font-semibold break-all" download>Unduh sekarang</a>
                </div>
                <button onclick="copyLink()" class="mt-2 px-3 py-1 text-sm bg-gradient-to-r from-blue-600 to-cyan-400 hover:from-blue-700 hover:to-cyan-500 text-white rounded shadow transition flex items-center gap-2 w-full sm:w-auto">
                    <i class="fas fa-copy"></i> Salin Link
                </button>
                <input type="text" id="copyTarget" value="<?= $download_link ?>" class="sr-only">
                <div class="mt-4 flex justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($download_link) ?>" alt="QR Code" class="rounded shadow border border-blue-200">
                </div>
            </div>
        <?php elseif ($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-4 text-center text-sm border border-red-200 shadow w-full">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form action="upload_apk.php" method="POST" enctype="multipart/form-data" class="space-y-5 w-full">
            <div>
                <label for="apk_file" class="block text-sm font-medium mb-1">Pilih file APK:</label>
                <input type="file" name="apk_file" id="apk_file" accept=".apk" required class="w-full border border-blue-300 rounded-md px-4 py-2 bg-blue-50 shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>
            <div class="text-center">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:from-blue-700 hover:to-cyan-500 text-white px-8 py-2 rounded-full font-semibold shadow-lg transition flex items-center justify-center gap-2 w-full sm:w-auto">
                    <i class="fas fa-cloud-upload-alt"></i> Upload
                </button>
            </div>
        </form>
        <div class="text-center mt-6 w-full">
            <a href="index.php" class="text-sm text-blue-700 hover:underline flex items-center justify-center gap-1"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
    <script>
        function copyLink() {
            const input = document.getElementById('copyTarget');
            navigator.clipboard.writeText(input.value).then(() => {
                alert("Link disalin: " + input.value);
            });
        }
    </script>
</body>
</html>
