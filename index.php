<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CarbonIQ - Game Kimia Anti Ngantuk!</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#00b4d8" />
  <link rel="icon" type="image/png" href="logo.png" />

  <!-- Fonts, Tailwind, Icon -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <!-- Tailwind Custom Config -->
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            poppins: ['Poppins', 'sans-serif']
          },
          colors: {
            chemistry: {
              light: '#caf0f8',
              DEFAULT: '#00b4d8',
              dark: '#0077b6'
            }
          },
          boxShadow: {
            glow: '0 0 12px rgba(0,180,216,0.8)'
          },
          keyframes: {
            fadeIn: {
              '0%': {
                opacity: 0,
                transform: 'translateY(-10px)'
              },
              '100%': {
                opacity: 1,
                transform: 'translateY(0)'
              }
            }
          },
          animation: {
            'fade-in': 'fadeIn 0.3s ease-in-out'
          }
        }
      }
    };
  </script>

  <!-- Custom Style: Chemistry Pattern -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2300b4d820'%3E%3Ccircle cx='2' cy='2' r='1.5'/%3E%3Ccircle cx='18' cy='2' r='1.5'/%3E%3Ccircle cx='2' cy='18' r='1.5'/%3E%3Ccircle cx='18' cy='18' r='1.5'/%3E%3Ccircle cx='10' cy='10' r='1.5'/%3E%3C/g%3E%3C/svg%3E");
      background-size: 40px 40px;
      transition: background-color 0.5s ease, color 0.5s ease;
    }

    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="text-gray-800 bg-white dark:bg-gray-900 dark:text-white transition-colors duration-500">

  <!-- Navbar -->
  <nav class="sticky top-0 bg-white dark:bg-gray-800 shadow-lg z-50 border-b border-cyan-100 dark:border-gray-700 backdrop-blur-lg bg-opacity-90 dark:bg-opacity-90">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
      <a href="" class="flex items-center gap-2 text-2xl font-bold text-chemistry hover:scale-105 transition">
        <img src="logo.png" alt="CarbonIQ Logo" class="w-8 h-8" />
        CarbonIQ
      </a>
      <div class="hidden md:flex space-x-6 items-center">
        <a href="#about" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
          <i class="bi bi-info-circle"></i> Tentang
        </a>
        <a href="#features" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
          <i class="bi bi-stars"></i> Fitur
        </a>
        <a href="#tutorial" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
          <i class="bi bi-play-circle"></i> Tutorial
        </a>
        <a href="#download" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
          <i class="bi bi-download"></i> Unduh
        </a>
      </div>
      <div class="flex items-center gap-3">
        <button id="darkModeToggle" class="text-xl p-2 rounded-full hover:bg-cyan-100 dark:hover:bg-gray-700 transition">
          <i class="bi bi-moon"></i>
        </button>
        <button id="menuToggle" class="md:hidden text-2xl p-2 rounded-full hover:bg-cyan-100 dark:hover:bg-gray-700 transition">
          <i class="bi bi-list"></i>
        </button>
      </div>
    </div>
    <div id="mobileMenu" class="md:hidden hidden px-4 pb-4 flex-col space-y-2 animate-fade-in">
      <a href="#about" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
        <i class="bi bi-info-circle"></i> Tentang
      </a>
      <a href="#features" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
        <i class="bi bi-stars"></i> Fitur
      </a>
      <a href="#tutorial" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
        <i class="bi bi-play-circle"></i> Tutorial
      </a>
      <a href="#download" class="flex items-center gap-1 hover:text-chemistry font-medium transition">
        <i class="bi bi-download"></i> Unduh
      </a>
    </div>
  </nav>

  <!-- Hero -->
  <section class="relative text-center py-32 px-4 bg-gradient-to-br from-cyan-300 via-white to-blue-200 dark:from-gray-900 dark:to-gray-800 overflow-hidden">

    <!-- Dekoratif Molekul & Atom Animatif -->
    <div class="absolute z-0 w-full h-full pointer-events-none">
      <!-- Molecule SVGs (Animated) -->
      <svg class="absolute top-8 left-8 w-32 h-32 opacity-10 animate-[float_4s_ease-in-out_infinite]" viewBox="0 0 100 100" fill="none">
        <polygon points="50,10 90,30 90,70 50,90 10,70 10,30" stroke="#00b4d8" stroke-width="6" />
        <circle cx="50" cy="10" r="4" fill="#00b4d8" />
        <circle cx="90" cy="30" r="4" fill="#00b4d8" />
        <circle cx="90" cy="70" r="4" fill="#00b4d8" />
        <circle cx="50" cy="90" r="4" fill="#00b4d8" />
        <circle cx="10" cy="70" r="4" fill="#00b4d8" />
        <circle cx="10" cy="30" r="4" fill="#00b4d8" />
      </svg>
      <svg class="absolute top-44 right-20 w-24 h-24 opacity-10 animate-[spin_12s_linear_infinite]" viewBox="0 0 100 100" fill="none">
        <polygon points="50,10 90,30 90,70 50,90 10,70 10,30" stroke="#00b4d8" stroke-width="5" />
        <circle cx="50" cy="10" r="3.5" fill="#00b4d8" />
        <circle cx="90" cy="30" r="3.5" fill="#00b4d8" />
        <circle cx="90" cy="70" r="3.5" fill="#00b4d8" />
        <circle cx="50" cy="90" r="3.5" fill="#00b4d8" />
        <circle cx="10" cy="70" r="3.5" fill="#00b4d8" />
        <circle cx="10" cy="30" r="3.5" fill="#00b4d8" />
      </svg>
      <svg class="absolute bottom-24 left-20 w-36 h-36 opacity-10 animate-[float_7s_ease-in-out_infinite]" viewBox="0 0 100 100" fill="none">
        <polygon points="50,10 90,30 90,70 50,90 10,70 10,30" stroke="#0077b6" stroke-width="6" />
        <circle cx="50" cy="10" r="4" fill="#0077b6" />
        <circle cx="90" cy="30" r="4" fill="#0077b6" />
        <circle cx="90" cy="70" r="4" fill="#0077b6" />
        <circle cx="50" cy="90" r="4" fill="#0077b6" />
        <circle cx="10" cy="70" r="4" fill="#0077b6" />
        <circle cx="10" cy="30" r="4" fill="#0077b6" />
      </svg>
      <!-- Atom Bulat Random Animatif -->
      <div class="absolute top-24 left-1/3 w-8 h-8 bg-chemistry rounded-full opacity-30 animate-[ping_2s_ease-in-out_infinite]"></div>
      <div class="absolute bottom-32 right-1/4 w-6 h-6 bg-chemistry-dark rounded-full opacity-40 animate-[pulse_3s_ease-in-out_infinite]"></div>
      <div class="absolute top-1/2 left-[12%] w-5 h-5 bg-cyan-500 rounded-full opacity-40 animate-[ping_1.5s_ease-in-out_infinite]"></div>
      <div class="absolute bottom-16 left-[68%] w-8 h-8 bg-lime-400 rounded-full opacity-30 animate-[bounce_2.5s_infinite]"></div>
      <div class="absolute top-1/4 right-[15%] w-5 h-5 bg-blue-400 rounded-full opacity-30 animate-[pulse_2.5s_ease-in-out_infinite]"></div>
      <div class="absolute top-10 right-1/2 w-4 h-4 bg-cyan-300 rounded-full opacity-20 animate-[float_6s_ease-in-out_infinite]"></div>
      <div class="absolute bottom-10 left-1/4 w-7 h-7 bg-lime-300 rounded-full opacity-25 animate-[bounce_3s_infinite]"></div>
      <div class="absolute top-1/3 right-1/4 w-6 h-6 bg-blue-300 rounded-full opacity-20 animate-[spin_10s_linear_infinite]"></div>
      <!-- Rumus Kimia Dekoratif (tidak menutupi konten, opacity rendah & posisi di pinggir) -->
      <div class="absolute top-12 left-10 z-0 text-4xl font-bold text-cyan-700 dark:text-cyan-300 opacity-40 animate-[fadeIn_1.5s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        H<sub>2</sub>O
      </div>
      <div class="absolute bottom-12 right-10 z-0 text-3xl font-bold text-lime-600 dark:text-lime-400 opacity-35 animate-[fadeIn_2s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        CO<sub>2</sub>
      </div>
      <div class="absolute top-1/4 left-8 z-0 text-2xl font-bold text-blue-600 dark:text-blue-300 opacity-30 animate-[fadeIn_2.5s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        CH<sub>4</sub>
      </div>
      <div class="absolute bottom-1/4 left-16 z-0 text-xl font-bold text-cyan-500 dark:text-cyan-200 opacity-25 animate-[fadeIn_3s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        NH<sub>3</sub>
      </div>
      <div class="absolute top-1/2 right-16 z-0 text-2xl font-bold text-blue-400 dark:text-blue-200 opacity-25 animate-[fadeIn_2.2s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        NaCl
      </div>
      <div class="absolute bottom-1/2 right-8 z-0 text-xl font-bold text-lime-500 dark:text-lime-300 opacity-20 animate-[fadeIn_2.8s_ease-in-out] select-none pointer-events-none" style="font-family: 'Poppins', sans-serif;">
        C<sub>6</sub>H<sub>12</sub>O<sub>6</sub>
      </div>
    </div>
    <style>
      @keyframes float {

        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-20px);
        }
      }

      @keyframes bounce {

        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-30px);
        }
      }

      @keyframes spin {
        100% {
          transform: rotate(360deg);
        }
      }
    </style>

    <!-- Konten -->
    <div class="max-w-3xl mx-auto relative z-10" data-aos="fade-up">
      <div class="flex flex-col items-center gap-4">
        <h1 class="text-7xl sm:text-8xl font-extrabold bg-gradient-to-r from-cyan-600 via-blue-600 to-lime-500 bg-clip-text text-transparent drop-shadow-lg">
          CarbonIQ
        </h1>
      </div>
      <p class="text-3xl mt-6 text-gray-700 dark:text-gray-200 font-semibold tracking-wide">Game Kimia Anti Ngantuk! <span class="animate-pulse">🔥</span></p>
      <p class="mt-5 text-xl text-gray-600 dark:text-gray-400 font-medium">
        Susun atom, sambung ikatan, langsung <span class="font-bold text-cyan-600 dark:text-cyan-400">auto jago kimia!</span> Gaskeun, biar makin paham, makin keren!
      </p>
      <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
        <a href="/downloads/CarbonIQ.apk"
          class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-bold px-6 py-3 rounded-full shadow-lg hover:scale-105 hover:shadow-glow transition-all duration-300 text-lg border-2 border-cyan-400"
          download>
          <i class="bi bi-download text-2xl"></i> Unduh
        </a>
        <a href="#tutorial"
          class="inline-flex items-center gap-2 bg-white dark:bg-gray-900 border-2 border-cyan-400 text-cyan-700 dark:text-cyan-300 font-bold px-6 py-3 rounded-full shadow-lg hover:bg-cyan-50 dark:hover:bg-gray-800 transition-all duration-300 text-lg">
          <i class="bi bi-play-circle text-2xl"></i> Tutorial
        </a>
      </div>
      <div class="mt-8 flex justify-center gap-4">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-cyan-100 dark:bg-cyan-900 text-cyan-700 dark:text-cyan-300 font-semibold shadow animate-fade-in">
          <i class="bi bi-stars text-xl"></i> Belajar Kimia Jadi Fun!
        </span>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-lime-100 dark:bg-lime-900 text-lime-700 dark:text-lime-300 font-semibold shadow animate-fade-in">
          <i class="bi bi-lightning-charge text-xl"></i> Level Up Otakmu!
        </span>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="py-24 px-4" data-aos="fade-up">
    <div class="max-w-3xl mx-auto text-center">
      <h2 class="text-4xl font-extrabold text-chemistry mb-6 drop-shadow-lg">Apa Itu CarbonIQ?</h2>
      <p class="text-lg leading-relaxed text-gray-700 dark:text-gray-300 font-medium">
        <strong>CarbonIQ</strong> adalah <span class="text-cyan-700 dark:text-cyan-300 font-semibold">game puzzle kimia</span> yang bikin kamu jago struktur isomer hidrokarbon dengan cara fun, interaktif, dan anti ngantuk! Main, belajar, dan <span class="font-bold text-lime-600 dark:text-lime-400">level up otakmu</span> bareng teman.
      </p>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="py-20 px-4 bg-gradient-to-br from-cyan-50 via-white to-blue-100 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-4xl font-extrabold text-chemistry drop-shadow-lg tracking-tight">Kenapa Wajib Coba?</h2>
        <p class="mt-3 text-lg text-gray-600 dark:text-gray-300 font-medium">Fitur-fitur yang bikin belajar kimia makin fun & interaktif!</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        <div class="bg-white dark:bg-gray-700 p-8 rounded-2xl shadow-xl text-center transition hover:scale-105 hover:shadow-glow border border-cyan-100 dark:border-gray-600" data-aos="zoom-in" data-aos-delay="100">
          <div class="flex justify-center mb-4">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-100 dark:bg-cyan-900 shadow-lg">
              <i class="bi bi-puzzle text-4xl text-chemistry"></i>
            </span>
          </div>
          <h5 class="font-bold text-xl mb-2 text-cyan-700 dark:text-cyan-300">Susun Atom Kayak Puzzle</h5>
          <p class="text-base text-gray-600 dark:text-gray-300">Sambung ikatan, bentuk senyawa — kayak main game tapi dapet ilmu!</p>
        </div>
        <div class="bg-white dark:bg-gray-700 p-8 rounded-2xl shadow-xl text-center transition hover:scale-105 hover:shadow-glow border border-cyan-100 dark:border-gray-600" data-aos="zoom-in" data-aos-delay="200">
          <div class="flex justify-center mb-4">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-100 dark:bg-cyan-900 shadow-lg">
              <i class="bi bi-aspect-ratio-fill text-4xl text-chemistry"></i>
            </span>
          </div>
          <h5 class="font-bold text-xl mb-2 text-cyan-700 dark:text-cyan-300">Visual Clean & Estetik</h5>
          <p class="text-base text-gray-600 dark:text-gray-300">UI simpel & elegan, fokus ke gameplay dan pemahaman kimia.</p>
        </div>
        <div class="bg-white dark:bg-gray-700 p-8 rounded-2xl shadow-xl text-center transition hover:scale-105 hover:shadow-glow border border-cyan-100 dark:border-gray-600" data-aos="zoom-in" data-aos-delay="300">
          <div class="flex justify-center mb-4">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cyan-100 dark:bg-cyan-900 shadow-lg">
              <i class="bi bi-lightning-charge text-4xl text-chemistry"></i>
            </span>
          </div>
          <h5 class="font-bold text-xl mb-2 text-cyan-700 dark:text-cyan-300">Level Seru Makin Greget</h5>
          <p class="text-base text-gray-600 dark:text-gray-300">Tantangan makin naik, serunya makin nempel!</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Tutorial -->
  <section id="tutorial" class="py-24 px-4 bg-gradient-to-br from-cyan-50 via-white to-blue-100 dark:from-gray-900 dark:to-gray-800 relative overflow-hidden" data-aos="fade-up">
    <!-- SVG Chemistry Animated Background: Full Section -->
    <div class="absolute inset-0 w-full h-full pointer-events-none z-0">
      <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
        <g>
          <!-- Metana (CH4) -->
          <circle cx="80" cy="80" r="18" fill="#caf0f8" opacity="0.18">
            <animate attributeName="cx" values="80;120;80" dur="6s" repeatCount="indefinite" />
            <animate attributeName="cy" values="80;120;80" dur="6s" repeatCount="indefinite" />
          </circle>
          <text x="80" y="85" font-size="18" font-family="Poppins, sans-serif" fill="#00b4d8" opacity="0.5" text-anchor="middle">
            CH₄
            <animate attributeName="x" values="80;120;80" dur="6s" repeatCount="indefinite" />
            <animate attributeName="y" values="85;125;85" dur="6s" repeatCount="indefinite" />
          </text>
          <!-- Etana (C2H6) -->
          <ellipse cx="220" cy="120" rx="28" ry="18" fill="#90e0ef" opacity="0.15">
            <animate attributeName="cx" values="220;260;220" dur="7s" repeatCount="indefinite" />
            <animate attributeName="cy" values="120;160;120" dur="7s" repeatCount="indefinite" />
          </ellipse>
          <text x="220" y="125" font-size="18" font-family="Poppins, sans-serif" fill="#0077b6" opacity="0.5" text-anchor="middle">
            C₂H₆
            <animate attributeName="x" values="220;260;220" dur="7s" repeatCount="indefinite" />
            <animate attributeName="y" values="125;165;125" dur="7s" repeatCount="indefinite" />
          </text>
          <!-- Propana (C3H8) -->
          <ellipse cx="350" cy="80" rx="32" ry="16" fill="#00b4d8" opacity="0.13">
            <animate attributeName="cx" values="350;390;350" dur="8s" repeatCount="indefinite" />
            <animate attributeName="cy" values="80;120;80" dur="8s" repeatCount="indefinite" />
          </ellipse>
          <text x="350" y="85" font-size="18" font-family="Poppins, sans-serif" fill="#0096c7" opacity="0.5" text-anchor="middle">
            C₃H₈
            <animate attributeName="x" values="350;390;350" dur="8s" repeatCount="indefinite" />
            <animate attributeName="y" values="85;125;85" dur="8s" repeatCount="indefinite" />
          </text>
          <!-- Butana (C4H10) -->
          <ellipse cx="120" cy="220" rx="34" ry="14" fill="#48cae4" opacity="0.13">
            <animate attributeName="cx" values="120;160;120" dur="7s" repeatCount="indefinite" />
            <animate attributeName="cy" values="220;260;220" dur="7s" repeatCount="indefinite" />
          </ellipse>
          <text x="120" y="225" font-size="18" font-family="Poppins, sans-serif" fill="#00b4d8" opacity="0.5" text-anchor="middle">
            C₄H₁₀
            <animate attributeName="x" values="120;160;120" dur="7s" repeatCount="indefinite" />
            <animate attributeName="y" values="225;265;225" dur="7s" repeatCount="indefinite" />
          </text>
          <!-- Senyawa Lain (Glukosa) -->
          <ellipse cx="300" cy="200" rx="28" ry="18" fill="#ade8f4" opacity="0.13">
            <animate attributeName="cx" values="300;340;300" dur="9s" repeatCount="indefinite" />
            <animate attributeName="cy" values="200;240;200" dur="9s" repeatCount="indefinite" />
          </ellipse>
          <text x="300" y="205" font-size="16" font-family="Poppins, sans-serif" fill="#0077b6" opacity="0.5" text-anchor="middle">
            C₆H₁₂O₆
            <animate attributeName="x" values="300;340;300" dur="9s" repeatCount="indefinite" />
            <animate attributeName="y" values="205;245;205" dur="9s" repeatCount="indefinite" />
          </text>
          <!-- Molecule Hexagon -->
          <polygon points="120,60 160,80 160,120 120,140 80,120 80,80" stroke="#00b4d8" stroke-width="6" fill="none" opacity="0.10">
            <animate Transform attributeName="transform" type="rotate" from="0 120 100" to="360 120 100" dur="12s" repeatCount="indefinite" />
          </polygon>
          <circle cx="120" cy="60" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <circle cx="160" cy="80" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <circle cx="160" cy="120" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <circle cx="120" cy="140" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <circle cx="80" cy="120" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <circle cx="80" cy="80" r="7" fill="#00b4d8" opacity="0.16">
            <animate attributeName="r" values="7;10;7" dur="4s" repeatCount="indefinite" />
          </circle>
          <!-- Random Atoms -->
          <circle cx="40" cy="40" r="5" fill="#caf0f8" opacity="0.18">
            <animate attributeName="cx" values="40;80;40" dur="5s" repeatCount="indefinite" />
            <animate attributeName="cy" values="40;80;40" dur="5s" repeatCount="indefinite" />
          </circle>
          <circle cx="200" cy="100" r="6" fill="#0077b6" opacity="0.15">
            <animate attributeName="cy" values="100;140;100" dur="6s" repeatCount="indefinite" />
          </circle>
          <circle cx="300" cy="60" r="5" fill="#00b4d8" opacity="0.12">
            <animate attributeName="cy" values="60;100;60" dur="7s" repeatCount="indefinite" />
          </circle>
          <circle cx="350" cy="180" r="7" fill="#90e0ef" opacity="0.13">
            <animate attributeName="cx" values="350;390;350" dur="8s" repeatCount="indefinite" />
          </circle>
          <circle cx="80" cy="220" r="5" fill="#00b4d8" opacity="0.12">
            <animate attributeName="cy" values="220;260;220" dur="6s" repeatCount="indefinite" />
          </circle>
          <circle cx="260" cy="220" r="5" fill="#00b4d8" opacity="0.12">
            <animate attributeName="cx" values="260;300;260" dur="6s" repeatCount="indefinite" />
          </circle>
        </g>
      </svg>
    </div>
    <div class="max-w-4xl mx-auto text-center relative z-10">
      <h2 class="text-5xl font-extrabold text-chemistry mb-10 drop-shadow-lg tracking-tight">Tutorial CarbonIQ</h2>
      <div class="flex justify-center items-center">
        <div class="relative w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden border-4 border-chemistry bg-white dark:bg-gray-900 transition-all duration-300 hover:scale-105 hover:shadow-glow">
          <iframe src="https://drive.google.com/file/d/1ttCNyY_kojg2TShMSRySDq-2T21QwN8v/preview"
            width="100%" height="500" allow="autoplay" class="rounded-2xl bg-black border-2 border-cyan-200 dark:border-cyan-700 shadow-lg transition-all duration-300">
          </iframe>
        </div>
      </div>
      <p class="mt-10 text-xl text-gray-700 dark:text-gray-300 font-medium leading-relaxed">
        Ikuti langkah-langkah di video ini untuk jadi <span class="font-bold text-cyan-600 dark:text-cyan-400">master CarbonIQ</span>. Praktis, jelas, dan langsung bisa dipraktikkan!
      </p>
      <script>
        function toggleMute() {
          const video = document.querySelector('video');
          video.muted = !video.muted;
          document.getElementById('muteIcon').className = video.muted ? 'bi bi-volume-mute text-2xl' : 'bi bi-volume-up text-2xl';
        }
      </script>
    </div>
  </section>

  <!-- Download -->
  <section id="download" class="py-20 px-4 text-center" data-aos="fade-up">
    <div class="max-w-2xl mx-auto">
      <h2 class="text-3xl font-bold text-chemistry mb-4">Cobain Sendiri, Dijamin Seru!</h2>
      <p class="text-base">Main CarbonIQ sekarang. Mau bikin Metana, Etana, atau senyawa lain? Semua bisa, gaskeun! 🧪</p>
      <div class="mt-6">
        <a href="/downloads/CarbonIQ.apk" class="bg-chemistry hover:bg-chemistry-dark text-white px-6 py-3 rounded-full shadow-lg hover:shadow-glow transition hover:scale-105" download>
          <i class="bi bi-download"></i> Unduh Sekarang
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-10 bg-gradient-to-br from-cyan-50 via-white to-blue-100 dark:from-gray-900 dark:to-gray-800 border-t border-cyan-100 dark:border-gray-700">
    <div class="max-w-6xl mx-auto px-4 flex flex-col gap-6 sm:flex-row sm:justify-between sm:items-center">
      <div class="flex flex-col sm:flex-row items-center gap-3 text-center sm:text-left">
        <img src="logo.png" alt="CarbonIQ Logo" class="w-10 h-10 mx-auto sm:mx-0" />
        <span class="text-lg font-bold text-chemistry dark:text-chemistry-light">CarbonIQ</span>
        <span class="text-xs text-gray-500 dark:text-gray-400">&copy; 2025. All Rights Reserved.</span>
      </div>
      <div class="flex flex-col sm:flex-row items-center gap-2 text-sm text-gray-600 dark:text-gray-400 text-center sm:text-left">
        <span>Build with</span>
        <svg class="w-5 h-5 text-red-500 animate-pulse inline-block" fill="currentColor" viewBox="0 0 20 20">
          <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.657l-6.828-6.829a4 4 0 010-5.656z" />
        </svg>
        <span>for </span> <span class="font-semibold text-chemistry dark:text-chemistry-light">SMA Negeri 2 Banjar</span>
      </div>
      <div class="flex justify-center sm:justify-end gap-4">
        <a href="https://instagram.com/sman2banjar.official" target="_blank" rel="noopener" class="text-chemistry hover:text-cyan-700 dark:hover:text-cyan-300 transition">
          <i class="bi bi-instagram text-xl"></i>
        </a>
        <a href="mailto:info@sman2banjar.sch.id" class="text-chemistry hover:text-cyan-700 dark:hover:text-cyan-300 transition">
          <i class="bi bi-envelope text-xl"></i>
        </a>
        <a href="https://github.com/" target="_blank" rel="noopener" class="text-chemistry hover:text-cyan-700 dark:hover:text-cyan-300 transition">
          <i class="bi bi-github text-xl"></i>
        </a>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();

    // Dark Mode Toggle
    document.getElementById('darkModeToggle').addEventListener('click', () => {
      document.documentElement.classList.toggle('dark');
      const icon = document.getElementById('darkModeToggle').querySelector('i');
      icon.className = document.documentElement.classList.contains('dark') ? 'bi bi-sun' : 'bi bi-moon';
    });

    // Mobile Menu Toggle
    document.getElementById('menuToggle').addEventListener('click', () => {
      const menu = document.getElementById('mobileMenu');
      menu.classList.toggle('hidden');
      menu.classList.toggle('animate-fade-in');
    });

    // Floating Scroll Button
    let lastScrollTop = 0;
    const floatingBtn = document.getElementById("floatingDownload");

    window.addEventListener("scroll", () => {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

      if (currentScroll > 150) {
        if (currentScroll > lastScrollTop) {
          floatingBtn.classList.remove("opacity-0", "pointer-events-none");
          floatingBtn.classList.add("opacity-100");
        } else {
          floatingBtn.classList.add("opacity-0", "pointer-events-none");
          floatingBtn.classList.remove("opacity-100");
        }
      } else {
        floatingBtn.classList.add("opacity-0", "pointer-events-none");
        floatingBtn.classList.remove("opacity-100");
      }

      lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });
  </script>

</body>

</html>