<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bank Mini SMK BPPI - Solusi Menabung Digital Sekolah</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
    }
    .gradient-bg {
      background: linear-gradient(135deg, #0466c8 0%, #0353a4 100%);
    }
    .card-hover {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 30px -10px rgba(4, 102, 200, 0.3);
    }
    .feature-icon {
      transition: all 0.3s ease;
    }
    .feature-card:hover .feature-icon {
      transform: scale(1.1) rotate(3deg);
      background-color: #2563eb !important;
      color: white !important;
    }
    .feature-card:hover .feature-icon i {
      color: white !important;
    }
    /* Navbar blur effect on scroll */
    .navbar-scrolled {
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.9) !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    /* Smooth transitions */
    .transition-all {
      transition: all 0.3s ease;
    }
    /* Mobile menu animation */
    #mobile-menu {
      transition: max-height 0.4s ease-in-out, opacity 0.3s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      padding-top: 0;
      padding-bottom: 0;
    }
    #mobile-menu.show {
      max-height: 400px;
      opacity: 1;
      padding-top: 1rem;
      padding-bottom: 1rem;
    }
    /* Pulse animation for CTA */
    @keyframes pulse-gentle {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    .pulse-gentle:hover {
      animation: pulse-gentle 1s infinite;
    }
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
      background: #0466c8;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #0353a4;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">

  <!-- Navbar dengan efek scroll -->
  <header id="navbar" class="bg-white shadow-lg sticky top-0 z-50 transition-all duration-300 animate__animated animate__fadeInDown">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      <!-- Logo -->
      <div class="flex items-center group cursor-pointer">
        <img src="{{ asset('images/logobppi.png') }}" alt="Logo BPPI" class="w-10 h-10 mr-3 object-contain transition-transform group-hover:scale-110 duration-300">
        <h1 class="text-2xl font-bold text-blue-700 group-hover:text-blue-800 transition-colors">Bank Mini</h1>
      </div>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex space-x-6 items-center text-center md:text-left">
        <a href="#home" class="hover:text-blue-600 font-medium transition-all relative group py-2">
          Home
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all group-hover:w-full"></span>
        </a>
        <a href="#about" class="hover:text-blue-600 font-medium transition-all relative group py-2">
          Tentang
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all group-hover:w-full"></span>
        </a>
        <a href="#features" class="hover:text-blue-600 font-medium transition-all relative group py-2">
          Fitur
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all group-hover:w-full"></span>
        </a>
        <a href="#contact" class="hover:text-blue-600 font-medium transition-all relative group py-2">
          Kontak
          <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all group-hover:w-full"></span>
        </a>
        <a href="{{ route('login') }}"
          class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-all hover:shadow-lg hover:shadow-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform hover:scale-105">
          <i class="fas fa-sign-in-alt mr-2"></i> Login
        </a>
      </nav>

      <!-- Mobile Hamburger Button -->
      <button id="hamburger-btn" class="md:hidden text-gray-800 focus:outline-none hover:text-blue-600 transition-colors">
        <i class="fas fa-bars text-2xl"></i>
      </button>
    </div>

    <!-- Mobile Navigation (Hidden by default) -->
    <nav id="mobile-menu" class="md:hidden bg-white shadow-inner px-6">
      <ul class="flex flex-col space-y-3">
        <li><a href="#home" class="block hover:text-blue-600 font-medium transition-colors py-2 border-b border-gray-100"><i class="fas fa-home mr-2 text-blue-500"></i>Home</a></li>
        <li><a href="#about" class="block hover:text-blue-600 font-medium transition-colors py-2 border-b border-gray-100"><i class="fas fa-info-circle mr-2 text-blue-500"></i>Tentang</a></li>
        <li><a href="#features" class="block hover:text-blue-600 font-medium transition-colors py-2 border-b border-gray-100"><i class="fas fa-star mr-2 text-blue-500"></i>Fitur</a></li>
        <li><a href="#contact" class="block hover:text-blue-600 font-medium transition-colors py-2 border-b border-gray-100"><i class="fas fa-envelope mr-2 text-blue-500"></i>Kontak</a></li>
        <li class="pt-2">
          <a href="{{ route('login') }}"
            class="block text-center py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors hover:shadow-md">
            <i class="fas fa-sign-in-alt mr-2"></i> Login
          </a>
        </li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section dengan partikel sederhana -->
  <section id="home" class="gradient-bg text-white py-20 px-6 text-center relative overflow-hidden">
    <!-- Background pattern -->
    <div class="absolute inset-0 opacity-10">
      <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <pattern id="pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
            <circle cx="20" cy="20" r="2" fill="white" />
          </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#pattern)" />
      </svg>
    </div>
    
    <div class="container mx-auto max-w-4xl relative z-10 animate__animated animate__fadeIn">
      <div class="inline-block bg-white bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-semibold mb-6">
        <i class="fas fa-university mr-2"></i>Eksklusif untuk Siswa SMK BPPI
      </div>
      <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Menabung Digital <br class="hidden md:block"> untuk
        Siswa SMK BPPI</h2>
      <p class="text-xl text-blue-100 max-w-2xl mx-auto mb-8">Bank Mini adalah solusi keuangan digital eksklusif untuk
        siswa SMK BPPI Baleendah, memudahkan pengelolaan tabungan sekolah secara aman dan transparan.</p>
      <div class="space-y-4 md:space-y-0 md:space-x-4 flex flex-col md:flex-row justify-center">
        <button onclick="openModal()"
          class="bg-white text-blue-600 px-8 py-4 rounded-lg shadow-lg hover:bg-gray-100 font-semibold transition-all transform hover:scale-110 hover:shadow-2xl pulse-gentle">
          <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
        </button>
        <a href="{{ route('login') }}"
          class="border-2 border-white text-white px-8 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 font-semibold transition-all transform hover:scale-110 hover:shadow-2xl">
          <i class="fas fa-sign-in-alt mr-2"></i> Masuk Akun
        </a>
      </div>
    </div>
    
    <!-- Animated wave -->
    <div class="absolute bottom-0 left-0 w-full">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" class="w-full h-auto">
        <path fill="#ffffff" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
      </svg>
    </div>
  </section>

  <!-- Tentang Bank Mini -->
  <section id="about" class="py-20 px-6 bg-white">
    <div class="container mx-auto max-w-5xl">
      <div class="text-center mb-16 animate__animated animate__fadeIn">
        <span class="text-blue-600 font-semibold tracking-wider">TENTANG KAMI</span>
        <h3 class="text-3xl font-bold mt-2 text-gray-800">Apa Itu Bank Mini?</h3>
        <div class="w-20 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
      </div>

      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="animate__animated animate__fadeInLeft">
          <h4 class="text-2xl font-semibold text-blue-700 mb-4 flex items-center">
            <i class="fas fa-rocket mr-3 text-blue-500"></i> Solusi Keuangan Digital untuk Siswa
          </h4>
          <p class="text-lg text-gray-600 mb-6 leading-relaxed">
            Bank Mini adalah platform keuangan digital inovatif yang dikembangkan khusus untuk siswa SMK BPPI Baleendah.
            Aplikasi ini memungkinkan siswa untuk menabung, memantau saldo, dan melakukan transaksi keuangan secara
            digital dengan mudah dan aman.
          </p>
          <p class="text-lg text-gray-600 mb-8 leading-relaxed">
            Sebagai proyek siswa SMK BPPI, Bank Mini tidak hanya menjadi solusi keuangan tetapi juga media pembelajaran
            nyata tentang teknologi finansial bagi seluruh warga sekolah.
          </p>
          
          <!-- Statistik kecil -->
          <div class="grid grid-cols-3 gap-4 mt-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600">500+</div>
              <div class="text-sm text-gray-500">Siswa Aktif</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600">2.5M+</div>
              <div class="text-sm text-gray-500">Total Tabungan</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600">4.8</div>
              <div class="text-sm text-gray-500">Rating Pengguna</div>
            </div>
          </div>
        </div>
        
        <div class="animate__animated animate__fadeInRight bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl shadow-xl border border-blue-100 transform hover:scale-105 transition-all duration-300">
          <div class="flex items-center mb-6 p-3 rounded-xl hover:bg-blue-50 transition-all">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 shadow-md">
              <i class="fas fa-shield-alt text-blue-600 text-xl"></i>
            </div>
            <div>
              <h4 class="font-semibold text-gray-800">Terdaftar Resmi</h4>
              <p class="text-gray-600 text-sm">Dibawah pengawasan SMK BPPI Baleendah</p>
            </div>
          </div>
          <div class="flex items-center mb-6 p-3 rounded-xl hover:bg-blue-50 transition-all">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 shadow-md">
              <i class="fas fa-clock text-blue-600 text-xl"></i>
            </div>
            <div>
              <h4 class="font-semibold text-gray-800">Jam Operasional</h4>
              <p class="text-gray-600 text-sm">Senin - Jumat: 08.00 - 15.00 WIB</p>
            </div>
          </div>
          <div class="flex items-center p-3 rounded-xl hover:bg-blue-50 transition-all">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 shadow-md">
              <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
            </div>
            <div>
              <h4 class="font-semibold text-gray-800">Lokasi</h4>
              <p class="text-gray-600 text-sm">Gedung Utama SMK BPPI Baleendah</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fitur Utama -->
  <section id="features" class="py-20 px-6 bg-gray-50">
    <div class="container mx-auto max-w-5xl">
      <div class="text-center mb-16 animate__animated animate__fadeIn">
        <span class="text-blue-600 font-semibold tracking-wider">FITUR UNGGULAN</span>
        <h3 class="text-3xl font-bold mt-2 text-gray-800">Kemudahan Menabung Digital</h3>
        <div class="w-20 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div
          class="bg-white p-8 rounded-2xl shadow-lg transition-all duration-300 card-hover feature-card animate__animated animate__fadeInUp border border-gray-100">
          <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6 feature-icon transition-all">
            <i class="fas fa-wallet text-blue-600 text-2xl"></i>
          </div>
          <h4 class="text-xl font-semibold text-gray-800 mb-3">Tabungan Digital</h4>
          <p class="text-gray-600">Setoran dan penarikan mudah melalui sistem digital tanpa perlu antri. Proses cepat
            dan efisien.</p>
        </div>

        <div
          class="bg-white p-8 rounded-2xl shadow-lg transition-all duration-300 card-hover feature-card animate__animated animate__fadeInUp animate__delay-1s border border-gray-100">
          <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6 feature-icon transition-all">
            <i class="fas fa-history text-blue-600 text-2xl"></i>
          </div>
          <h4 class="text-xl font-semibold text-gray-800 mb-3">Riwayat Transaksi</h4>
          <p class="text-gray-600">Pantau semua aktivitas keuangan Anda secara real-time dan transparan dengan detail
            lengkap.</p>
        </div>

        <div
          class="bg-white p-8 rounded-2xl shadow-lg transition-all duration-300 card-hover feature-card animate__animated animate__fadeInUp animate__delay-2s border border-gray-100">
          <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6 feature-icon transition-all">
            <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
          </div>
          <h4 class="text-xl font-semibold text-gray-800 mb-3">Keamanan Data</h4>
          <p class="text-gray-600">Sistem enkripsi canggih melindungi data dan transaksi Anda. Privasi terjamin setiap
            saat.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimoni dengan carousel sederhana -->
  <section class="py-20 px-6 bg-blue-600 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
      <i class="fas fa-quote-right absolute text-9xl bottom-0 right-0"></i>
    </div>
    <div class="container mx-auto max-w-4xl text-center relative z-10">
      <div class="animate__animated animate__fadeIn">
        <span class="text-blue-200 font-semibold tracking-wider">TESTIMONI</span>
        <h3 class="text-3xl font-bold mt-2 mb-12">Apa Kata Pengguna Bank Mini?</h3>
      </div>

      <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white text-gray-800 p-8 rounded-2xl shadow-2xl animate__animated animate__fadeInUp transform hover:scale-105 transition-all duration-300">
          <div class="flex justify-center mb-4">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center border-4 border-blue-200">
              <i class="fas fa-user text-blue-600 text-2xl"></i>
            </div>
          </div>
          <p class="text-md italic mb-4">
            <i class="fas fa-quote-left text-blue-300 mr-2"></i>
            "Bank Mini sangat memudahkan saya menabung di sekolah. Tidak perlu membawa uang tunai lagi, cukup melalui
            aplikasi saja. Saldo juga bisa dipantau kapan saja!"
          </p>
          <h4 class="font-bold text-blue-600">Ani Rahmawati</h4>
          <p class="text-sm text-gray-500">Siswa Kelas XI RPL 2</p>
        </div>

        <div
          class="bg-white text-gray-800 p-8 rounded-2xl shadow-2xl animate__animated animate__fadeInUp animate__delay-1s transform hover:scale-105 transition-all duration-300">
          <div class="flex justify-center mb-4">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center border-4 border-blue-200">
              <i class="fas fa-user text-blue-600 text-2xl"></i>
            </div>
          </div>
          <p class="text-md italic mb-4">
            <i class="fas fa-quote-left text-blue-300 mr-2"></i>
            "Sebagai siswa jurusan TKJ, saya bisa belajar banyak dari sistem Bank Mini. Selain memudahkan menabung, juga
            menambah pengetahuan tentang sistem perbankan digital."
          </p>
          <h4 class="font-bold text-blue-600">Budi Santoso</h4>
          <p class="text-sm text-gray-500">Siswa Kelas XII TKJ 1</p>
        </div>
      </div>
      
      <!-- Dots indicator -->
      <div class="flex justify-center mt-8 space-x-2">
        <span class="w-2 h-2 bg-white rounded-full opacity-50"></span>
        <span class="w-2 h-2 bg-white rounded-full"></span>
        <span class="w-2 h-2 bg-white rounded-full opacity-50"></span>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-20 px-6 text-center bg-white">
    <div class="container mx-auto max-w-4xl animate__animated animate__fadeIn">
      <h3 class="text-3xl font-bold text-gray-800 mb-6">Siap Memulai Pengalaman Menabung Digital?</h3>
      <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">Bergabunglah dengan ratusan siswa SMK BPPI yang sudah
        merasakan kemudahan Bank Mini.</p>
      <button onclick="openModal()"
        class="gradient-bg text-white px-10 py-4 rounded-lg shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-110 hover:shadow-2xl inline-flex items-center pulse-gentle">
        <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
      </button>
    </div>
  </section>

  <!-- Kontak & Footer -->
  <footer id="contact" class="bg-gray-800 text-white py-12 px-6">
    <div class="container mx-auto max-w-6xl">
      <div class="grid md:grid-cols-3 gap-8">
        <div>
          <div class="flex items-center mb-4 group cursor-pointer">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
              <i class="fas fa-landmark text-white"></i>
            </div>
            <h3 class="text-xl font-bold group-hover:text-blue-300 transition-colors">Bank Mini</h3>
          </div>
          <p class="text-gray-400 text-sm mb-4">Solusi menabung digital untuk siswa SMK BPPI Baleendah.</p>
          <p class="text-gray-400 text-sm">Dengan Bank Mini, menabung jadi lebih mudah, aman, dan transparan.</p>
          
          <!-- Social media icons -->
          <div class="flex space-x-4 mt-6">
            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-all hover:scale-110"><i class="fab fa-instagram"></i></a>
            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-all hover:scale-110"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-all hover:scale-110"><i class="fab fa-tiktok"></i></a>
          </div>
        </div>

        <div>
          <h4 class="text-lg font-semibold mb-4 flex items-center"><i class="fas fa-link mr-2 text-blue-400"></i>Tautan Cepat</h4>
          <ul class="space-y-2">
            <li><a href="#home" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Home</a></li>
            <li><a href="#about" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Tentang</a></li>
            <li><a href="#features" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Fitur</a></li>
            <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Login</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-lg font-semibold mb-4 flex items-center"><i class="fas fa-phone-alt mr-2 text-blue-400"></i>Kontak & Jam Operasional</h4>
          <ul class="space-y-3 text-gray-400">
            <li class="flex items-center hover:text-white transition-colors">
              <i class="fas fa-map-marker-alt w-5 text-blue-400"></i>
              <span class="ml-2">SMK BPPI Baleendah, Jl. Raya Baleendah</span>
            </li>
            <li class="flex items-center hover:text-white transition-colors">
              <i class="fas fa-phone w-5 text-blue-400"></i>
              <span class="ml-2">022-12345678</span>
            </li>
            <li class="flex items-center hover:text-white transition-colors">
              <i class="fas fa-envelope w-5 text-blue-400"></i>
              <span class="ml-2">bankmini@smkbppi.sch.id</span>
            </li>
            <li class="flex items-center hover:text-white transition-colors">
              <i class="fas fa-clock w-5 text-blue-400"></i>
              <span class="ml-2">Senin - Jumat: 08.00 - 15.00 WIB</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
        <p>&copy; 2025 Bank Mini SMK BPPI. Hak Cipta Dilindungi.</p>
      </div>
    </div>
  </footer>

  <!-- Modal Registration -->
  <div id="register-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden backdrop-blur-sm transition-all">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 animate__animated animate__fadeInDown shadow-2xl transform hover:scale-105 transition-all duration-300">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-blue-600 flex items-center"><i class="fas fa-pen mr-2"></i>Pendaftaran</h3>
        <button id="close-modal" class="text-gray-400 hover:text-gray-600 hover:rotate-90 transition-all duration-300">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <div class="text-center">
        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse">
          <i class="fas fa-info-circle text-3xl text-blue-600"></i>
        </div>
        <h4 class="text-xl font-semibold text-gray-800 mb-3">Informasi Pendaftaran</h4>
        <p class="text-gray-600 mb-6">Untuk melakukan pendaftaran, silahkan kunjungi Bank Mini di sekolah dan membawa:
        </p>
        <ul class="text-left space-y-3 mb-6">
          <li class="flex items-center p-2 hover:bg-blue-50 rounded-lg transition-all">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span>Nomor Induk Siswa (NIS)</span>
          </li>
          <li class="flex items-center p-2 hover:bg-blue-50 rounded-lg transition-all">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span>Username yang diinginkan</span>
          </li>
          <li class="flex items-center p-2 hover:bg-blue-50 rounded-lg transition-all">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span>Password untuk akun Anda</span>
          </li>
        </ul>
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-xl mb-6 text-left border-l-4 border-blue-500">
          <h5 class="font-bold text-blue-700 mb-2 flex items-center"><i class="fas fa-clock mr-2"></i>Jam Operasional Pendaftaran:</h5>
          <p class="text-gray-700">Senin - Jumat: 09.00 - 14.00 WIB</p>
          <p class="text-gray-700">Lokasi: Ruang Bank Mini, Lantai 1 Gedung Utama</p>
        </div>
        <button id="understand-btn"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition-all duration-300 w-full transform hover:scale-105 hover:shadow-lg">
          <i class="fas fa-check mr-2"></i> Saya Mengerti
        </button>
      </div>
    </div>
  </div>

  <!-- Scroll to top button -->
  <button id="scroll-to-top" class="fixed bottom-6 right-6 w-12 h-12 bg-blue-600 text-white rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-blue-700 hover:scale-110 z-40">
    <i class="fas fa-arrow-up"></i>
  </button>

  <script>
    // Modal functions
    function openModal() {
      document.getElementById('register-modal').classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    document.getElementById('close-modal').addEventListener('click', function() {
      document.getElementById('register-modal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    });

    document.getElementById('understand-btn').addEventListener('click', function() {
      document.getElementById('register-modal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    });

    // Toggle mobile menu dengan animasi smooth
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    hamburgerBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('show');
      
      // Change icon
      const icon = hamburgerBtn.querySelector('i');
      if (mobileMenu.classList.contains('show')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
      } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      }
    });

    // Close mobile menu when clicking a link
    document.querySelectorAll('#mobile-menu a').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('show');
        const icon = hamburgerBtn.querySelector('i');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      });
    });

    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
      } else {
        navbar.classList.remove('navbar-scrolled');
      }
      
      // Show/hide scroll to top button
      const scrollBtn = document.getElementById('scroll-to-top');
      if (window.scrollY > 300) {
        scrollBtn.classList.remove('opacity-0', 'invisible');
        scrollBtn.classList.add('opacity-100', 'visible');
      } else {
        scrollBtn.classList.add('opacity-0', 'invisible');
        scrollBtn.classList.remove('opacity-100', 'visible');
      }
    });

    // Scroll to top
    document.getElementById('scroll-to-top').addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
      const modal = document.getElementById('register-modal');
      if (e.target === modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
      }
    });

    // Active link highlighting
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop - 100;
        const sectionHeight = section.clientHeight;
        if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
          current = section.getAttribute('id');
        }
      });

      document.querySelectorAll('nav a[href*="#"]').forEach(link => {
        link.classList.remove('text-blue-600', 'font-bold');
        if (link.getAttribute('href') === `#${current}`) {
          link.classList.add('text-blue-600', 'font-bold');
        }
      });
    });
  </script>
</body>
</html>