<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BanuaCraft - Karya Lokal, Cerita Tanpa Batas</title>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'cream-bg': '#F9F7F2',
            'cream-card': '#F2ECE1',
            'forest': {
              800: '#153A2D',
              900: '#0F2C22',
              950: '#0A1E17'
            },
            'ochre': {
              400: '#E0AE55',
              500: '#C79A46',
              600: '#B28334'
            },
            'charcoal': '#1E2522'
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <style>
    body {
      background-color: #F9F7F2;
      color: #1E2522;
      font-family: 'Plus Jakarta Sans', sans-serif;
      scroll-behavior: smooth;
    }
    .font-heading {
      font-family: 'Playfair Display', serif;
    }
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #F9F7F2;
    }
    ::-webkit-scrollbar-thumb {
      background: #c9c3b6;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #a9a294;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-ochre-500 selection:text-white">

  <!-- ==================== HEADER NAVIGATION ==================== -->
  <header class="sticky top-0 z-40 bg-[#F9F7F2]/95 backdrop-blur-md border-b border-[#EBE5D8] transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      
      <!-- Logo -->
      <a href="/" class="flex items-center gap-2.5 group">
        <div class="w-10 h-10 rounded-xl bg-forest-900 text-white flex items-center justify-center font-bold text-xl shadow-sm group-hover:scale-105 transition-transform">
          B
        </div>
        <span class="text-2xl font-bold tracking-tight text-forest-900">Banua<span class="text-ochre-500">Craft</span></span>
      </a>

      <!-- Desktop Navigation Menu -->
      <nav class="hidden md:flex items-center gap-8 text-[15px] font-medium text-gray-700">
        <a href="#home" class="text-forest-900 font-semibold relative after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-0.5 after:bg-forest-900">Home</a>
        <a href="#kategori" class="hover:text-forest-900 transition-colors">Produk</a>
        <a href="#cerita" class="hover:text-forest-900 transition-colors">Cerita Karya</a>
        <a href="#pengrajin" class="hover:text-forest-900 transition-colors">Pengrajin</a>
        <a href="#custom" onclick="openToast('Fitur Custom Order segera hadir!')" class="hover:text-forest-900 transition-colors cursor-pointer">Custom</a>
      </nav>

      <!-- Right Action Icons & Auth State -->
      <div class="flex items-center gap-3">
        <button onclick="toggleSearchModal()" aria-label="Cari Produk" class="w-10 h-10 rounded-full hover:bg-black/5 flex items-center justify-center text-gray-700 transition-colors">
          <i class="fa-solid fa-magnifying-glass text-lg"></i>
        </button>
        <button onclick="openWishlistModal()" aria-label="Favorit" class="w-10 h-10 rounded-full hover:bg-black/5 flex items-center justify-center text-gray-700 transition-colors relative">
          <i class="fa-regular fa-heart text-lg"></i>
          <span id="wishlist-badge" class="hidden absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full items-center justify-center">0</span>
        </button>
        <button onclick="toggleCartDrawer(true)" aria-label="Keranjang Belanja" class="w-10 h-10 rounded-full hover:bg-black/5 flex items-center justify-center text-gray-700 transition-colors relative">
          <i class="fa-solid fa-bag-shopping text-lg"></i>
          <span id="cart-badge" class="hidden absolute top-1 right-1 w-4 h-4 bg-ochre-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">0</span>
        </button>

        <!-- Dinamis Auth Cek (Customer, Penjual, Admin, atau Tamu) -->
        @auth
          <div class="hidden sm:flex items-center gap-3 pl-2 border-l border-gray-300">
            <span class="text-xs font-bold text-forest-900">Halo, {{ Auth::user()->name }}</span>
            @if(Auth::user()->role === 'admin')
              <a href="/admin" class="px-3 py-1.5 rounded-full bg-ochre-500 hover:bg-ochre-600 text-forest-950 text-xs font-bold transition-all">Panel Admin</a>
            @elseif(Auth::user()->role === 'artisan')
              <a href="/artisan" class="px-3 py-1.5 rounded-full bg-ochre-500 hover:bg-ochre-600 text-forest-950 text-xs font-bold transition-all">Panel Penjual</a>
            @endif
            <form action="/logout" method="POST" class="inline">
              @csrf
              <button type="submit" class="px-3 py-1.5 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition-all cursor-pointer">Keluar</button>
            </form>
          </div>
        @else
          <div class="relative hidden sm:block" id="login-dropdown-wrapper">
            <button type="button" onclick="toggleLoginDropdown()" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-forest-900 hover:bg-forest-950 text-white text-sm font-semibold transition-all shadow-sm cursor-pointer">
              Masuk <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </button>
            <div id="login-dropdown" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-[#EBE5D8] py-2 z-50">
              <div class="px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider text-gray-400 border-b border-gray-100">
                Masuk sebagai?
              </div>
              <a href="/login?role=customer" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-forest-900 hover:bg-cream-bg transition-colors">
                <i class="fa-solid fa-bag-shopping text-ochre-500 w-4"></i> Pembeli
              </a>
              <a href="/login?role=artisan" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-forest-900 hover:bg-cream-bg transition-colors">
                <i class="fa-solid fa-store text-ochre-500 w-4"></i> Penjual
              </a>
            </div>
          </div>
        @endauth

        <button onclick="toggleMobileMenu()" class="md:hidden w-10 h-10 rounded-full hover:bg-black/5 flex items-center justify-center text-gray-700">
          <i class="fa-solid fa-bars text-xl"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-[#EBE5D8] bg-[#F9F7F2] px-6 py-5 space-y-4">
      <a href="#home" onclick="toggleMobileMenu()" class="block text-forest-900 font-semibold py-1">Home</a>
      <a href="#kategori" onclick="toggleMobileMenu()" class="block text-gray-700 font-medium py-1">Produk</a>
      <a href="#cerita" onclick="toggleMobileMenu()" class="block text-gray-700 font-medium py-1">Cerita Karya</a>
      <a href="#pengrajin" onclick="toggleMobileMenu()" class="block text-gray-700 font-medium py-1">Pengrajin</a>
      <a href="#custom" onclick="toggleMobileMenu(); openToast('Fitur Custom Order segera hadir!')" class="block text-gray-700 font-medium py-1">Custom</a>
      <div class="pt-2 border-t border-gray-200 space-y-2">
        @auth
          <div class="py-1 text-xs font-bold text-forest-900">Masuk sebagai: {{ Auth::user()->name }}</div>
          @if(Auth::user()->role === 'admin')
            <a href="/admin" class="block w-full py-2 rounded-xl bg-ochre-500 text-forest-950 font-bold text-center text-xs">Panel Admin</a>
          @elseif(Auth::user()->role === 'artisan')
            <a href="/artisan" class="block w-full py-2 rounded-xl bg-ochre-500 text-forest-950 font-bold text-center text-xs">Panel Penjual</a>
          @endif
          <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="w-full py-2.5 rounded-full bg-red-600 text-white font-semibold text-center text-xs">Keluar</button>
          </form>
        @else
          <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Masuk sebagai?</p>
          <a href="/login?role=customer" class="block w-full py-2.5 rounded-full bg-forest-900 text-white font-semibold text-center text-sm">
            Masuk Pembeli
          </a>
          <a href="/login?role=artisan" class="block w-full py-2.5 rounded-full border border-forest-900 text-forest-900 font-semibold text-center text-sm">
            Masuk Penjual
          </a>
        @endauth
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main class="flex-grow">
    
    <!-- 1. HERO SECTION -->
    <section id="home" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16">
      <div class="bg-forest-900 text-white rounded-3xl overflow-hidden relative shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch min-h-[520px]">
          <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-between z-10">
            <div>
              <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-xs text-white/90 font-medium mb-8">
                <span class="w-2 h-2 rounded-full bg-ochre-400"></span>
                DIBUAT DENGAN HATI DI KALIMANTAN SELATAN
              </div>
              <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold italic tracking-tight leading-[1.15] text-white">
                Karya Lokal,<br>
                <span class="text-ochre-400 not-italic">Cerita Tanpa</span><br>
                Batas
              </h1>
              <p class="mt-6 text-base sm:text-lg text-white/80 max-w-lg leading-relaxed font-light">
                Temukan kerajinan autentik Kalimantan Selatan langsung dari tangan para pengrajin lokal.
              </p>
              <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="#produk-pilihan" class="px-7 py-3.5 rounded-full bg-ochre-500 hover:bg-ochre-600 text-forest-950 font-bold text-sm sm:text-base flex items-center gap-2 transition-all shadow-md active:scale-95">
                  Jelajahi Produk <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="#pengrajin" class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-medium text-sm sm:text-base transition-all active:scale-95">
                  Kenali Pengrajin
                </a>
              </div>
            </div>
            <div class="mt-12 pt-8 border-t border-white/15 grid grid-cols-3 gap-4 max-w-md">
              <div>
                <p class="text-2xl sm:text-3xl font-bold text-white font-heading">120+</p>
                <p class="text-xs sm:text-sm text-white/70 mt-1">Pengrajin lokal</p>
              </div>
              <div>
                <p class="text-2xl sm:text-3xl font-bold text-white font-heading">350+</p>
                <p class="text-xs sm:text-sm text-white/70 mt-1">Karya autentik</p>
              </div>
              <div>
                <p class="text-2xl sm:text-3xl font-bold text-white font-heading">4.9</p>
                <p class="text-xs sm:text-sm text-white/70 mt-1">Rating pelanggan</p>
              </div>
            </div>
          </div>
          <div class="lg:col-span-5 relative min-h-[350px] lg:min-h-full">
            <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=1000&auto=format&fit=crop" alt="Anyaman Purun Tradisional Banua" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-forest-900 via-transparent to-transparent opacity-90 lg:opacity-70"></div>
            <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur-md text-forest-900 px-5 py-3 rounded-2xl shadow-xl border border-white/40">
              <span class="text-[10px] tracking-wider font-bold uppercase text-gray-500 block">Koleksi Pilihan</span>
              <span class="font-bold text-sm sm:text-base text-forest-900">Anyaman Purun 2026</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. KATEGORI PILIHAN SECTION -->
    <section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
          <span class="text-xs font-bold tracking-widest uppercase text-forest-900/60 block mb-1">JELAJAHI</span>
          <h2 class="font-heading text-3xl sm:text-4xl font-bold italic text-forest-900">Kategori Pilihan</h2>
          <p class="text-gray-600 mt-2 text-sm sm:text-base">Temukan karya yang mewakili keindahan dan keahlian tangan Banua.</p>
        </div>
        <button onclick="resetCategoryFilter()" class="text-sm font-semibold text-forest-900 hover:text-ochre-600 flex items-center gap-1.5 transition-colors self-start sm:self-auto cursor-pointer">
          Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4" id="category-cards-container"></div>
    </section>

    <!-- 3. PRODUK PILIHAN BANUACRAFT -->
    <section id="produk-pilihan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
          <span class="text-xs font-bold tracking-widest uppercase text-forest-900/60 block mb-1">KURASI KAMI</span>
          <h2 class="font-heading text-3xl sm:text-4xl font-bold italic text-forest-900">Produk Pilihan BanuaCraft</h2>
          <p class="text-gray-600 mt-2 text-sm sm:text-base">Karya istimewa yang dikurasi berdasarkan kualitas, cerita, dan dampak bagi komunitas.</p>
        </div>
        <div class="flex items-center gap-2">
          <span id="active-filter-label" class="text-xs bg-forest-900 text-white px-3 py-1 rounded-full hidden">Semua</span>
          <a href="#kategori" class="text-sm font-semibold text-forest-900 hover:text-ochre-600 flex items-center gap-1.5 transition-colors">
            Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
          </a>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="products-grid"></div>
    </section>

    <!-- 4. CERITA DI BALIK KARYA -->
    <section id="cerita" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="mb-8">
        <span class="text-xs font-bold tracking-widest uppercase text-forest-900/60 block mb-1">WARISAN YANG HIDUP</span>
        <h2 class="font-heading text-3xl sm:text-4xl font-bold italic text-forest-900">Cerita di Balik Karya</h2>
      </div>
      <div class="bg-white rounded-3xl border border-[#EBE5D8] overflow-hidden shadow-sm hover:shadow-md transition-shadow">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
          <div class="lg:col-span-6 h-[340px] sm:h-[420px] relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=1000&auto=format&fit=crop" alt="Pengrajin Banua menenun sasirangan tradisional" class="w-full h-full object-cover object-center">
          </div>
          <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
            <div class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 text-forest-900 text-xs font-bold tracking-wide uppercase self-start mb-5">CERITA PENGRAJIN</div>
            <h3 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-bold italic text-forest-900 leading-tight">Dari rawa menjadi karya yang menghidupi desa</h3>
            <p class="mt-4 text-gray-600 leading-relaxed text-sm sm:text-base">Di tangan Ibu Sari dan kelompok Purun Harapan, tumbuhan liar rawa berubah menjadi anyaman bernilai. Setiap helai dikeringkan, diwarnai alami, lalu dianyam dengan ketelitian tinggi selama berhari-hari demi menjaga kualitas pusaka Banua.</p>
            <div class="mt-6">
              <button onclick="openStoryModal()" class="inline-flex items-center gap-2 text-forest-900 hover:text-ochre-600 font-bold text-sm tracking-wide transition-colors cursor-pointer">
                Baca kisah lengkap <i class="fa-solid fa-arrow-right text-xs"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. KENALI PENGRAJIN LOKAL -->
    <section id="pengrajin" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="mb-8">
        <span class="text-xs font-bold tracking-widest uppercase text-forest-900/60 block mb-1">WAJAH DI BALIK KARYA</span>
        <h2 class="font-heading text-3xl sm:text-4xl font-bold italic text-forest-900">Kenali Pengrajin Lokal</h2>
        <p class="text-gray-600 mt-2 text-sm sm:text-base">Mereka menjaga pengetahuan turun-temurun tetap relevan untuk generasi hari ini.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-5 border border-[#EBE5D8] flex gap-4 items-center hover:shadow-md transition-shadow">
          <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop" alt="Sari Rahmawati" class="w-24 h-28 sm:w-28 sm:h-32 rounded-2xl object-cover shrink-0">
          <div class="flex-grow">
            <h4 class="font-bold text-forest-900 text-lg leading-snug">Sari Rahmawati</h4>
            <p class="text-xs text-gray-500 font-medium">Barito Kuala</p>
            <div class="mt-3">
              <span class="text-[11px] uppercase tracking-wider text-gray-400 font-semibold block">Spesialisasi</span>
              <div class="flex items-center gap-1.5 text-xs text-forest-900 font-medium mt-0.5">
                <span>Anyaman Purun</span><span class="text-gray-300">•</span><span class="text-ochre-600 font-semibold">12 karya</span>
              </div>
            </div>
            <button onclick="openArtisanProfile('Sari Rahmawati', 'Barito Kuala', 'Anyaman Purun', '12 karya')" class="mt-3.5 w-full py-1.5 rounded-full border border-gray-300 hover:border-forest-900 text-forest-900 text-xs font-semibold transition-colors cursor-pointer">Lihat Profil</button>
          </div>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-[#EBE5D8] flex gap-4 items-center hover:shadow-md transition-shadow">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop" alt="Diah Lestari" class="w-24 h-28 sm:w-28 sm:h-32 rounded-2xl object-cover shrink-0">
          <div class="flex-grow">
            <h4 class="font-bold text-forest-900 text-lg leading-snug">Diah Lestari</h4>
            <p class="text-xs text-gray-500 font-medium">Banjarmasin</p>
            <div class="mt-3">
              <span class="text-[11px] uppercase tracking-wider text-gray-400 font-semibold block">Spesialisasi</span>
              <div class="flex items-center gap-1.5 text-xs text-forest-900 font-medium mt-0.5">
                <span>Sasirangan</span><span class="text-gray-300">•</span><span class="text-ochre-600 font-semibold">19 karya</span>
              </div>
            </div>
            <button onclick="openArtisanProfile('Diah Lestari', 'Banjarmasin', 'Kain Sasirangan Pewarna Alami', '19 karya')" class="mt-3.5 w-full py-1.5 rounded-full border border-gray-300 hover:border-forest-900 text-forest-900 text-xs font-semibold transition-colors cursor-pointer">Lihat Profil</button>
          </div>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-[#EBE5D8] flex gap-4 items-center hover:shadow-md transition-shadow">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop" alt="Ahmad Zaini" class="w-24 h-28 sm:w-28 sm:h-32 rounded-2xl object-cover shrink-0">
          <div class="flex-grow">
            <h4 class="font-bold text-forest-900 text-lg leading-snug">Ahmad Zaini</h4>
            <p class="text-xs text-gray-500 font-medium">Banjarbaru</p>
            <div class="mt-3">
              <span class="text-[11px] uppercase tracking-wider text-gray-400 font-semibold block">Spesialisasi</span>
              <div class="flex items-center gap-1.5 text-xs text-forest-900 font-medium mt-0.5">
                <span>Kriya Kayu</span><span class="text-gray-300">•</span><span class="text-ochre-600 font-semibold">26 karya</span>
              </div>
            </div>
            <button onclick="openArtisanProfile('Ahmad Zaini', 'Banjarbaru', 'Kriya Kayu Ulin & Mahoni', '26 karya')" class="mt-3.5 w-full py-1.5 rounded-full border border-gray-300 hover:border-forest-900 text-forest-900 text-xs font-semibold transition-colors cursor-pointer">Lihat Profil</button>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. CTA BANNER -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="bg-forest-900 text-white rounded-3xl p-8 sm:p-12 lg:p-14 relative overflow-hidden shadow-lg">
        <div class="max-w-3xl">
          <span class="text-xs font-bold tracking-widest uppercase text-ochre-400 block mb-2">BELANJA DENGAN DAMPAK</span>
          <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold italic leading-tight">Dukung Karya Lokal Hari Ini</h2>
          <p class="mt-4 text-white/80 text-sm sm:text-base max-w-xl leading-relaxed">Setiap pembelian menjaga tradisi tetap hidup dan keluarga pengrajin terus bertumbuh secara berkesinambungan.</p>
          <div class="mt-8">
            <a href="#produk-pilihan" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-ochre-500 hover:bg-ochre-600 text-forest-950 font-bold text-sm sm:text-base transition-all shadow-md active:scale-95">
              Mulai Belanja <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
        <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full border-[30px] border-white/5 pointer-events-none"></div>
      </div>
    </section>

  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-[#121B17] text-white pt-16 pb-10 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">
        <div class="lg:col-span-2">
          <a href="#" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-forest-800 border border-white/10 text-white flex items-center justify-center font-bold text-lg">B</div>
            <span class="text-xl font-bold text-white tracking-tight">Banua<span class="text-ochre-500">Craft</span></span>
          </a>
          <p class="mt-4 text-sm text-gray-400 leading-relaxed max-w-sm">Marketplace karya lokal Kalimantan Selatan. Menghubungkan cerita, budaya, dan tangan-tangan terampil dengan dunia.</p>
        </div>
        <div>
          <h5 class="text-sm font-semibold tracking-wider text-white mb-4">Belanja</h5>
          <ul class="space-y-2.5 text-sm text-gray-400">
            <li><a href="#kategori" class="hover:text-white transition-colors">Produk</a></li>
            <li><a href="#kategori" class="hover:text-white transition-colors">Kategori</a></li>
            <li><a href="/login?role=customer" class="hover:text-white transition-colors">Masuk Pembeli</a></li>
            <li><a href="/login?role=artisan" class="hover:text-white transition-colors">Masuk Penjual</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-sm font-semibold tracking-wider text-white mb-4">Tentang</h5>
          <ul class="space-y-2.5 text-sm text-gray-400">
            <li><a href="#cerita" class="hover:text-white transition-colors">Cerita Karya</a></li>
            <li><a href="#pengrajin" class="hover:text-white transition-colors">Pengrajin</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-sm font-semibold tracking-wider text-white mb-4">Portal</h5>
          <ul class="space-y-2.5 text-sm text-gray-400">
            <li><a href="/login" class="hover:text-white transition-colors">Login Admin / User</a></li>
            <li><a href="/register" class="hover:text-white transition-colors">Register Admin/User</a></li>
          </ul>
        </div>
      </div>
      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
        <p>© 2026 BanuaCraft. Seluruh hak cipta dilindungi undang-undang.</p>
        <p class="flex items-center gap-1">Dibuat dengan rasa bangga di <span class="text-white font-medium">Kalimantan Selatan</span></p>
      </div>
    </div>
  </footer>

  <!-- ==================== INTERACTIVE MODALS & DRAWERS ==================== -->
  <div id="cart-drawer-overlay" class="fixed inset-0 bg-black/60 z-50 opacity-0 pointer-events-none transition-opacity duration-300">
    <div id="cart-drawer" class="absolute top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-in-out">
      <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-cream-bg">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-bag-shopping text-forest-900"></i>
          <h3 class="font-bold text-lg text-forest-900">Keranjang Belanja</h3>
          <span id="cart-drawer-count" class="bg-forest-900 text-white text-xs px-2 py-0.5 rounded-full font-bold">0</span>
        </div>
        <button onclick="toggleCartDrawer(false)" class="w-8 h-8 rounded-full hover:bg-gray-200 flex items-center justify-center text-gray-500 transition-colors cursor-pointer">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div id="cart-items-container" class="flex-grow overflow-y-auto p-6 space-y-4"></div>
      <div class="p-6 border-t border-gray-100 bg-[#FAF9F5] space-y-4">
        <div class="flex justify-between items-center text-sm">
          <span class="text-gray-600">Subtotal</span>
          <span id="cart-subtotal" class="font-bold text-lg text-forest-900">Rp 0</span>
        </div>
        <p class="text-xs text-gray-400">Ongkos kirim & asuransi dihitung saat proses checkout.</p>
        <button onclick="proceedToCheckout()" class="w-full py-3.5 rounded-full bg-forest-900 hover:bg-forest-950 text-white font-bold text-sm tracking-wide transition-all shadow-md active:scale-95 cursor-pointer">
          Lanjut ke Pembayaran
        </button>
      </div>
    </div>
  </div>

  <div id="product-modal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl relative transform scale-95 transition-transform duration-200" id="product-modal-content">
      <button onclick="closeProductModal()" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-white/80 backdrop-blur hover:bg-white text-gray-700 flex items-center justify-center shadow cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
      <div id="product-modal-body"></div>
    </div>
  </div>

  <div id="search-modal" class="fixed inset-0 bg-black/60 z-50 flex items-start justify-center pt-20 px-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 shadow-2xl transform scale-95 transition-transform duration-200">
      <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-gray-400"></i>
        <input type="text" id="search-input" placeholder="Cari purun, sasirangan, anyaman..." class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-forest-900 text-sm" oninput="handleSearch(this.value)">
        <button onclick="toggleSearchModal()" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 cursor-pointer">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div id="search-results" class="mt-4 max-h-60 overflow-y-auto divide-y divide-gray-100 text-sm">
        <p class="text-xs text-gray-400 py-2">Ketik nama kerajinan atau pengrajin...</p>
      </div>
    </div>
  </div>

  <div id="wishlist-modal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
      <div class="flex justify-between items-center pb-3 border-b border-gray-100">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-heart text-red-500"></i>
          <h3 class="font-bold text-forest-900">Wishlist Tersimpan</h3>
        </div>
        <button onclick="closeWishlistModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div id="wishlist-container" class="mt-4 max-h-72 overflow-y-auto space-y-3"></div>
    </div>
  </div>

  <div id="toast" class="fixed bottom-6 right-6 z-50 bg-forest-950 text-white px-5 py-3 rounded-2xl shadow-xl flex items-center gap-3 transform translate-y-24 opacity-0 transition-all duration-300">
    <i class="fa-solid fa-circle-check text-ochre-400 text-lg"></i>
    <span id="toast-message" class="text-sm font-medium">Item berhasil ditambahkan</span>
  </div>

  <!-- ==================== JAVASCRIPT APP LOGIC ==================== -->
  <script>
    const categories = <?php echo json_encode($dbCategories ?? []); ?>;
    let products = <?php echo json_encode($dbProducts ?? []); ?>.map(p => ({
      ...p,
      price: Number(p.price),
      id: Number(p.id)
    }));

    let cart = [];
    let wishlist = [];
    let selectedCategory = 'all';

    function formatRupiah(number) {
      return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
      }).format(number);
    }

    window.addEventListener('DOMContentLoaded', async () => {
      renderCategories();
      if (products.length === 0) {
        await loadProductsFromApi();
      }
      renderProducts();
      updateCartUI();
    });

    async function loadProductsFromApi() {
      try {
        const res = await fetch('/api/products');
        const json = await res.json();
        const list = Array.isArray(json) ? json : (json.data || []);
        products = list.map(p => ({
          id: Number(p.id),
          name: p.name,
          category: p.category || 'Kerajinan',
          categorySlug: p.categorySlug || 'kerajinan',
          artisan: p.artisan || 'Pengrajin Banua',
          price: Number(p.base_price ?? p.price ?? 0),
          rating: p.rating || '5.0',
          tag: p.badge || p.tag || '',
          tagColor: p.badge === 'TERLARIS' ? 'bg-emerald-800 text-white' : (p.badge === 'BARU' ? 'bg-teal-700 text-white' : 'bg-forest-900 text-white'),
          image: p.thumbnail_url || p.image || 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=600',
          description: p.description || ''
        }));
      } catch (e) {
        console.error('Gagal load produk dari API:', e);
      }
    }

    function renderCategories() {
      const container = document.getElementById('category-cards-container');
      if (!container) return;
      container.innerHTML = categories.map(cat => `
        <div onclick="filterByCategory('${cat.id}')" 
             id="cat-card-${cat.id}"
             class="category-card bg-white hover:bg-cream-card/50 rounded-2xl p-5 border border-[#EBE5D8] flex flex-col items-center justify-center text-center cursor-pointer transition-all hover:-translate-y-1 hover:shadow-sm">
          <div class="w-12 h-12 rounded-full bg-forest-900/5 text-forest-900 flex items-center justify-center mb-3">
            <i class="fa-solid ${cat.icon} text-base"></i>
          </div>
          <h4 class="font-bold text-forest-900 text-sm sm:text-base">${cat.name}</h4>
          <span class="text-xs text-gray-400 mt-0.5">${cat.count}</span>
        </div>
      `).join('');
    }

    function filterByCategory(slug) {
      selectedCategory = slug;
      document.querySelectorAll('.category-card').forEach(el => el.classList.remove('ring-2', 'ring-forest-900', 'bg-cream-card/70'));
      const activeCard = document.getElementById(`cat-card-${slug}`);
      if (activeCard) activeCard.classList.add('ring-2', 'ring-forest-900', 'bg-cream-card/70');
      
      const activeBadge = document.getElementById('active-filter-label');
      if (activeBadge) {
        activeBadge.classList.remove('hidden');
        activeBadge.textContent = `Kategori: ${slug.toUpperCase()}`;
      }

      renderProducts();
      const target = document.getElementById('produk-pilihan');
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    }

    function resetCategoryFilter() {
      selectedCategory = 'all';
      document.querySelectorAll('.category-card').forEach(el => el.classList.remove('ring-2', 'ring-forest-900', 'bg-cream-card/70'));
      const activeBadge = document.getElementById('active-filter-label');
      if (activeBadge) activeBadge.classList.add('hidden');
      renderProducts();
    }

    function renderProducts() {
      const container = document.getElementById('products-grid');
      if (!container) return;
      const filtered = selectedCategory === 'all' 
        ? products 
        : products.filter(p => p.categorySlug === selectedCategory);

      if (filtered.length === 0) {
        container.innerHTML = `
          <div class="col-span-full py-12 text-center text-gray-500">
            <i class="fa-solid fa-box-open text-4xl mb-3 text-gray-300"></i>
            <p>Belum ada produk dalam kategori ini.</p>
            <button onclick="resetCategoryFilter()" class="mt-3 text-xs font-bold text-forest-900 underline cursor-pointer">Tampilkan semua karya</button>
          </div>
        `;
        return;
      }

      container.innerHTML = filtered.map(product => {
        const isWish = wishlist.includes(product.id);
        return `
          <div class="bg-white rounded-3xl overflow-hidden border border-[#EBE5D8] group flex flex-col justify-between hover:shadow-lg transition-all duration-300">
            <div class="relative h-60 w-full overflow-hidden bg-gray-100 cursor-pointer" onclick="openProductModal(${product.id})">
              <img src="${product.image}" alt="${product.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              ${product.tag ? `<div class="absolute top-3.5 left-3.5 ${product.tagColor} text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-md uppercase shadow-sm">${product.tag}</div>` : ''}
              <button onclick="event.stopPropagation(); toggleWishlist(${product.id})" class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-white/90 backdrop-blur hover:bg-white text-gray-600 flex items-center justify-center shadow-sm transition-transform active:scale-90 cursor-pointer">
                <i class="${isWish ? 'fa-solid text-red-500' : 'fa-regular'} fa-heart text-sm"></i>
              </button>
            </div>
            <div class="p-5 flex flex-col flex-grow justify-between">
              <div>
                <div class="flex items-center justify-between text-xs mb-1">
                  <span class="font-bold text-gray-400 uppercase tracking-wider text-[11px]">${product.category}</span>
                  <div class="flex items-center gap-1 text-ochre-500 font-semibold">
                    <i class="fa-solid fa-star text-[10px]"></i><span>${product.rating}</span>
                  </div>
                </div>
                <h3 onclick="openProductModal(${product.id})" class="font-bold text-forest-900 text-base leading-snug hover:text-ochre-600 transition-colors cursor-pointer">${product.name}</h3>
                <p class="text-xs text-gray-500 mt-1">${product.artisan}</p>
              </div>
              <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                <div><span class="text-sm font-bold text-forest-900">${formatRupiah(product.price)}</span></div>
                <button onclick="addToCart(${product.id})" class="w-9 h-9 rounded-xl bg-forest-900/5 hover:bg-forest-900 text-forest-900 hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                  <i class="fa-solid fa-bag-shopping text-sm"></i>
                </button>
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      if (!product) return;
      const existing = cart.find(item => item.id === productId);
      if (existing) existing.quantity += 1;
      else cart.push({ ...product, quantity: 1 });
      updateCartUI();
      openToast(`"${product.name}" ditambahkan ke keranjang`);
    }

    function changeQuantity(productId, delta) {
      const item = cart.find(i => i.id === productId);
      if (!item) return;
      item.quantity += delta;
      if (item.quantity <= 0) cart = cart.filter(i => i.id !== productId);
      updateCartUI();
    }

    function removeFromCart(productId) {
      cart = cart.filter(i => i.id !== productId);
      updateCartUI();
    }

    function updateCartUI() {
      const totalItems = cart.reduce((acc, curr) => acc + curr.quantity, 0);
      const subtotal = cart.reduce((acc, curr) => acc + (curr.price * curr.quantity), 0);

      const badge = document.getElementById('cart-badge');
      if (badge) {
        badge.textContent = totalItems;
        badge.style.display = totalItems > 0 ? 'flex' : 'none';
      }

      const drawerCount = document.getElementById('cart-drawer-count');
      if (drawerCount) drawerCount.textContent = totalItems;

      const cartSubtotal = document.getElementById('cart-subtotal');
      if (cartSubtotal) cartSubtotal.textContent = formatRupiah(subtotal);

      const container = document.getElementById('cart-items-container');
      if (!container) return;

      if (cart.length === 0) {
        container.innerHTML = `
          <div class="h-full flex flex-col items-center justify-center text-center text-gray-400 py-12">
            <i class="fa-solid fa-basket-shopping text-5xl mb-3 text-gray-300"></i>
            <p class="font-medium text-gray-600">Keranjang masih kosong</p>
            <p class="text-xs text-gray-400 mt-1 max-w-xs">Jelajahi kerajinan autentik Banua dan berdayakan pengrajin lokal.</p>
          </div>
        `;
        return;
      }

      container.innerHTML = cart.map(item => `
        <div class="flex gap-3 pb-3 border-b border-gray-100 items-center">
          <img src="${item.image}" alt="${item.name}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-gray-100">
          <div class="flex-grow">
            <h4 class="font-bold text-xs text-forest-900 leading-tight">${item.name}</h4>
            <p class="text-[11px] text-gray-400 mt-0.5">${item.category}</p>
            <div class="text-xs font-bold text-forest-900 mt-1">${formatRupiah(item.price)}</div>
            <div class="flex items-center gap-2 mt-2">
              <button onclick="changeQuantity(${item.id}, -1)" class="w-6 h-6 rounded-md bg-gray-100 text-gray-600 flex items-center justify-center text-xs hover:bg-gray-200 cursor-pointer">-</button>
              <span class="text-xs font-bold w-4 text-center">${item.quantity}</span>
              <button onclick="changeQuantity(${item.id}, 1)" class="w-6 h-6 rounded-md bg-gray-100 text-gray-600 flex items-center justify-center text-xs hover:bg-gray-200 cursor-pointer">+</button>
            </div>
          </div>
          <button onclick="removeFromCart(${item.id})" class="text-gray-300 hover:text-red-500 p-2 text-sm cursor-pointer"><i class="fa-regular fa-trash-can"></i></button>
        </div>
      `).join('');
    }

    function toggleCartDrawer(open) {
      const overlay = document.getElementById('cart-drawer-overlay');
      const drawer = document.getElementById('cart-drawer');
      if (!overlay || !drawer) return;
      if (open) {
        overlay.classList.remove('pointer-events-none', 'opacity-0');
        drawer.classList.remove('translate-x-full');
      } else {
        overlay.classList.add('opacity-0', 'pointer-events-none');
        drawer.classList.add('translate-x-full');
      }
    }

    function toggleWishlist(productId) {
      const index = wishlist.indexOf(productId);
      if (index === -1) {
        wishlist.push(productId);
        openToast('Disimpan ke daftar keinginan');
      } else {
        wishlist.splice(index, 1);
        openToast('Dihapus dari daftar keinginan');
      }
      const badge = document.getElementById('wishlist-badge');
      if (badge) {
        badge.textContent = wishlist.length;
        badge.style.display = wishlist.length > 0 ? 'flex' : 'none';
      }
      renderProducts();
    }

    function openWishlistModal() {
      const modal = document.getElementById('wishlist-modal');
      const container = document.getElementById('wishlist-container');
      if (!modal || !container) return;
      if (wishlist.length === 0) {
        container.innerHTML = `<p class="text-xs text-gray-400 py-4 text-center">Belum ada karya yang difavoritkan.</p>`;
      } else {
        const savedProducts = products.filter(p => wishlist.includes(p.id));
        container.innerHTML = savedProducts.map(p => `
          <div class="flex items-center justify-between p-2 rounded-xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3">
              <img src="${p.image}" class="w-12 h-12 rounded-lg object-cover">
              <div>
                <p class="text-xs font-bold text-forest-900">${p.name}</p>
                <p class="text-xs text-gray-500">${formatRupiah(p.price)}</p>
              </div>
            </div>
            <button onclick="addToCart(${p.id}); closeWishlistModal();" class="text-xs bg-forest-900 text-white px-3 py-1.5 rounded-lg font-medium hover:bg-forest-950 cursor-pointer">Beli</button>
          </div>
        `).join('');
      }
      modal.classList.remove('pointer-events-none', 'opacity-0');
    }

    function closeWishlistModal() {
      const modal = document.getElementById('wishlist-modal');
      if (modal) modal.classList.add('pointer-events-none', 'opacity-0');
    }

    function openProductModal(productId) {
      const p = products.find(item => item.id === productId);
      if (!p) return;
      const modalBody = document.getElementById('product-modal-body');
      if (!modalBody) return;
      modalBody.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2">
          <div class="h-72 md:h-full bg-gray-100"><img src="${p.image}" alt="${p.name}" class="w-full h-full object-cover"></div>
          <div class="p-6 md:p-8 flex flex-col justify-between">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-ochre-600">${p.category}</span>
              <h3 class="font-heading text-2xl font-bold text-forest-900 mt-1">${p.name}</h3>
              <p class="text-xs text-gray-500 mt-1"><i class="fa-solid fa-location-dot text-forest-900 mr-1"></i>${p.artisan}</p>
              <div class="flex items-center gap-2 mt-3 text-sm">
                <div class="flex text-ochre-500"><i class="fa-solid fa-star"></i></div>
                <span class="font-bold text-gray-700">${p.rating} / 5.0</span>
                <span class="text-gray-300">•</span>
                <span class="text-xs text-emerald-700 font-semibold">100% Buatan Tangan</span>
              </div>
              <p class="mt-4 text-xs sm:text-sm text-gray-600 leading-relaxed">${p.description}</p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100">
              <div class="text-xl font-bold text-forest-900 mb-4">${formatRupiah(p.price)}</div>
              <div class="flex gap-3">
                <button onclick="addToCart(${p.id}); closeProductModal(); toggleCartDrawer(true);" class="flex-grow py-3 rounded-full bg-forest-900 hover:bg-forest-950 text-white font-bold text-sm transition-all shadow-md cursor-pointer">
                  Tambah ke Keranjang
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
      const modal = document.getElementById('product-modal');
      const content = document.getElementById('product-modal-content');
      if (modal && content) {
        modal.classList.remove('pointer-events-none', 'opacity-0');
        content.classList.remove('scale-95');
      }
    }

    function closeProductModal() {
      const modal = document.getElementById('product-modal');
      const content = document.getElementById('product-modal-content');
      if (modal && content) {
        modal.classList.add('pointer-events-none', 'opacity-0');
        content.classList.add('scale-95');
      }
    }

    function toggleSearchModal() {
      const modal = document.getElementById('search-modal');
      if (!modal) return;
      const isClosed = modal.classList.contains('pointer-events-none');
      if (isClosed) {
        modal.classList.remove('pointer-events-none', 'opacity-0');
        const input = document.getElementById('search-input');
        if (input) input.focus();
      } else {
        modal.classList.add('pointer-events-none', 'opacity-0');
      }
    }

    function handleSearch(query) {
      const resultsContainer = document.getElementById('search-results');
      if (!resultsContainer) return;
      if (!query.trim()) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 py-2">Ketik nama kerajinan atau pengrajin...</p>`;
        return;
      }
      const q = query.toLowerCase();
      const hits = products.filter(p => p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q) || p.artisan.toLowerCase().includes(q));
      if (hits.length === 0) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 py-3 text-center">Tidak ditemukan karya yang cocok dengan "${query}".</p>`;
        return;
      }
      resultsContainer.innerHTML = hits.map(p => `
        <div onclick="openProductModal(${p.id}); toggleSearchModal();" class="p-2 hover:bg-gray-50 rounded-xl cursor-pointer flex items-center justify-between">
          <div class="flex items-center gap-3">
            <img src="${p.image}" class="w-10 h-10 rounded-lg object-cover">
            <div>
              <p class="text-xs font-bold text-forest-900">${p.name}</p>
              <p class="text-[11px] text-gray-500">${p.artisan}</p>
            </div>
          </div>
          <span class="text-xs font-bold text-forest-900">${formatRupiah(p.price)}</span>
        </div>
      `).join('');
    }

    let toastTimeout;
    function openToast(message) {
      const toast = document.getElementById('toast');
      const toastMsg = document.getElementById('toast-message');
      if (!toast || !toastMsg) return;
      toastMsg.textContent = message;
      toast.classList.remove('translate-y-24', 'opacity-0');
      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.add('translate-y-24', 'opacity-0');
      }, 3000);
    }

    async function proceedToCheckout() {
      if (cart.length === 0) {
        openToast('Keranjang Anda masih kosong');
        return;
      }
      const subtotal = cart.reduce((acc, curr) => acc + (curr.price * curr.quantity), 0);
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

      try {
        const res = await fetch('/api/checkout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
          },
          body: JSON.stringify({
            total_amount: subtotal,
            gross_amount: subtotal,
            items: cart
          })
        });

        const rawText = await res.text();
        let result;
        try {
          result = JSON.parse(rawText);
        } catch (parseErr) {
          console.error('Respons server bukan JSON:', rawText);
          openToast(`Gagal checkout (HTTP ${res.status}): respons server bukan JSON.`);
          return;
        }

              if (!res.ok) {
          openToast('Gagal checkout: ' + (result.error || result.message || `HTTP ${res.status}`));
          return;
        }

        const redirectUrl = result.redirect_url || result.payment_url || result.data?.redirect_url;

        cart = [];
        updateCartUI();
        toggleCartDrawer(false);

        if (redirectUrl) {
          openToast('Mengalihkan ke halaman pembayaran Midtrans...');
          window.location.href = redirectUrl;
          return;
        }

        openToast(result.message || `Pesanan #${result.order_code || result.order_id || ''} berhasil dibuat!`);

        if (result.redirect_url) {
          openToast('Mengalihkan ke halaman pembayaran Midtrans...');
          window.location.href = result.redirect_url;
          return;
        }

        openToast(result.message || 'Pesanan berhasil dibuat!');
      } catch (e) {
        console.error(e);
        openToast('Gagal menghubungi server database.');
      }
    }

    function openStoryModal() { openToast('Menampilkan kisah lengkap: Perjalanan Purun Harapan di Barito Kuala.'); }
    function openArtisanProfile(name, loc, skill, karya) { openToast(`Profil Pengrajin: ${name} (${loc}) - ${skill} (${karya})`); }
    function toggleMobileMenu() { 
      const menu = document.getElementById('mobile-menu');
      if (menu) menu.classList.toggle('hidden'); 
    }

    function toggleLoginDropdown() {
      const dd = document.getElementById('login-dropdown');
      if (dd) dd.classList.toggle('hidden');
    }

    document.addEventListener('click', (e) => {
      const wrapper = document.getElementById('login-dropdown-wrapper');
      const dd = document.getElementById('login-dropdown');
      if (wrapper && dd && !wrapper.contains(e.target)) {
        dd.classList.add('hidden');
      }
    });
  </script>
</body>
</html>
