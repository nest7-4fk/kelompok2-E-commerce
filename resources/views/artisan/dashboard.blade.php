<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Pengrajin - BanuaCraft</title>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script>

document.addEventListener('DOMContentLoaded', () => {
  const priceInput = document.getElementById('price-input');
  
  if (priceInput) {
    priceInput.addEventListener('input', function (e) {
      // 1. Ambil nilai dan buang semua karakter yang bukan angka
      let value = this.value.replace(/[^0-9]/g, '');
      
      // 2. Format kembali dengan pemisah titik ribuan
      if (value) {
        value = Number(value).toLocaleString('id-ID');
      }
      
      // 3. Masukkan kembali ke dalam input
      this.value = value;
    });

    // Opsional: Bersihkan titik sebelum form dikirim supaya masuk ke database jadi angka murni (misal: 150000000)
    const form = priceInput.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        priceInput.value = priceInput.value.replace(/\./g, '');
      });
    }
  }
});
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
  </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-ochre-500 selection:text-white">

  <!-- ==================== HEADER NAVIGATION ==================== -->
  <header class="sticky top-0 z-40 bg-[#F9F7F2]/95 backdrop-blur-md border-b border-[#EBE5D8] transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      
      <!-- Logo -->
      <a href="/artisan" class="flex items-center gap-2.5 group">
        <div class="w-10 h-10 rounded-xl bg-forest-900 text-white flex items-center justify-center font-bold text-xl shadow-sm group-hover:scale-105 transition-transform">
          B
        </div>
        <span class="text-2xl font-bold tracking-tight text-forest-900">Banua<span class="text-ochre-500">Craft</span> <span class="text-xs bg-forest-900/10 text-forest-900 px-2.5 py-1 rounded-full font-semibold ml-2">Artisan Panel</span></span>
      </a>

      <!-- Right Action / User Info -->
      <div class="flex items-center gap-4">
        <div class="hidden sm:block text-right">
          <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider block">Pengrajin</span>
          <span class="text-sm font-bold text-forest-900">{{ $user->name }}</span>
        </div>
        <a href="/" class="px-4 py-2 rounded-full bg-cream-card hover:bg-[#EBE5D8] text-forest-900 text-xs font-semibold transition-all border border-[#EBE5D8] flex items-center gap-1.5">
          <i class="fa-solid fa-store"></i> Lihat Katalog
        </a>
        <form action="/logout" method="POST" class="inline">
          @csrf
          <button type="submit" class="px-4 py-2 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition-all shadow-sm cursor-pointer flex items-center gap-1.5">
            <i class="fa-solid fa-power-off"></i> Keluar
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full space-y-10">

    @if(session('success'))
      <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold flex items-center gap-3 shadow-xs">
        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <!-- WELCOME BANNER -->
    <div class="bg-forest-900 text-white rounded-3xl p-8 sm:p-10 relative overflow-hidden shadow-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
      <div>
        <span class="text-xs font-bold tracking-widest uppercase text-ochre-400 block mb-2">DASHBOARD PENGRAJIN LOKAL</span>
        <h1 class="font-heading text-3xl sm:text-4xl font-bold italic">Selamat Datang, {{ $user->name }}!</h1>
        <p class="mt-2 text-white/80 text-sm max-w-xl font-light">Kelola etalase karya dan pantau perkembangan penjualan produk kerajinan tanganmu di sini.</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md border border-white/15 px-6 py-4 rounded-2xl text-center shrink-0">
        <span class="text-[10px] uppercase font-bold text-white/70 block tracking-wider">Status Toko</span>
        <span class="text-sm font-bold text-ochre-400 flex items-center gap-1.5 mt-1">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Aktif & Terverifikasi
        </span>
      </div>
      <div class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full border-[25px] border-white/5 pointer-events-none"></div>
    </div>

    <!-- 1. STATS OVERVIEW CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      
      <div class="bg-white p-6 rounded-3xl border border-[#EBE5D8] shadow-sm hover:shadow-md transition-all">
        <div class="flex items-center justify-between text-gray-400 mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Total Penghasilan</span>
          <div class="w-10 h-10 rounded-2xl bg-amber-50 text-ochre-500 flex items-center justify-center font-bold">
            <i class="fa-solid fa-wallet text-base"></i>
          </div>
        </div>
        <h3 class="text-2xl font-extrabold text-forest-900 font-heading">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        <p class="text-xs text-emerald-700 font-semibold mt-1 flex items-center gap-1">
          <i class="fa-solid fa-arrow-up text-[10px]"></i> Akumulasi penjualan bersih
        </p>
      </div>

      <div class="bg-white p-6 rounded-3xl border border-[#EBE5D8] shadow-sm hover:shadow-md transition-all">
        <div class="flex items-center justify-between text-gray-400 mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Karya Aktif</span>
          <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center font-bold">
            <i class="fa-solid fa-box-archive text-base"></i>
          </div>
        </div>
        <h3 class="text-2xl font-extrabold text-forest-900 font-heading">{{ $totalProducts }} <span class="text-sm font-normal text-gray-400">item</span></h3>
        <p class="text-xs text-gray-500 mt-1">Dipajang di etalase utama</p>
      </div>

      <div class="bg-white p-6 rounded-3xl border border-[#EBE5D8] shadow-sm hover:shadow-md transition-all">
        <div class="flex items-center justify-between text-gray-400 mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Produk Keluar</span>
          <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
            <i class="fa-solid fa-arrow-trend-up text-base"></i>
          </div>
        </div>
        <h3 class="text-2xl font-extrabold text-forest-900 font-heading">24 <span class="text-sm font-normal text-gray-400">pcs</span></h3>
        <p class="text-xs text-blue-700 font-semibold mt-1">Performa bulan ini</p>
      </div>

      <div class="bg-white p-6 rounded-3xl border border-[#EBE5D8] shadow-sm hover:shadow-md transition-all">
        <div class="flex items-center justify-between text-gray-400 mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Stok Masuk</span>
          <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold">
            <i class="fa-solid fa-boxes-stacked text-base"></i>
          </div>
        </div>
        <h3 class="text-2xl font-extrabold text-forest-900 font-heading">50 <span class="text-sm font-normal text-gray-400">pcs</span></h3>
        <p class="text-xs text-purple-700 font-semibold mt-1">Siap dikirim ke pembeli</p>
      </div>

    </div>

    <!-- 2. SECTION UTAMA: FORM INPUT PRODUK & PROFIL PENGRAJIN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      
      <!-- Kolom Kiri: Form Tambah Karya -->
      <div class="lg:col-span-2 bg-white p-8 sm:p-10 rounded-3xl border border-[#EBE5D8] shadow-sm">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
          <div class="w-10 h-10 rounded-xl bg-forest-900 text-ochre-400 flex items-center justify-center text-lg font-bold">
            <i class="fa-solid fa-circle-plus"></i>
          </div>
          <div>
            <h3 class="font-heading text-xl font-bold italic text-forest-900">Tambah Karya / Produk Baru</h3>
            <p class="text-xs text-gray-500">Publikasikan karya kerajinan tanganmu agar langsung tampil di katalog publik BanuaCraft.</p>
          </div>
        </div>

        <form action="/artisan/products/store" method="POST" class="space-y-5">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Karya / Kerajinan</label>
              <input type="text" name="name" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-forest-900 bg-cream-bg" placeholder="Contoh: Tas Anyaman Purun Premium">
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">ID Kategori</label>
              <input type="number" name="category_id" value="1" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-forest-900 bg-cream-bg" placeholder="1">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
           <div>
  <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Harga Dasar (Rp)</label>
  <!-- Diubah ke type="text" dan diberi ID -->
  <input type="text" id="price-input" name="base_price" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-forest-900 bg-cream-bg" placeholder="Contoh: 150.000">
  <!-- Input hidden penampung angka asli untuk dikirim ke database -->
  <input type="hidden" id="price-raw" name="base_price_raw">
</div>
            <div>
              <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Stok Awal (Masuk)</label>
              <input type="number" name="stock" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-forest-900 bg-cream-bg" placeholder="20">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Deskripsi & Cerita Pembuatan Karya</label>
            <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-forest-900 bg-cream-bg" placeholder="Ceritakan bahan baku, filosofi, atau proses pembuatannya..."></textarea>
          </div>

          <button type="submit" class="px-8 py-3.5 bg-forest-900 hover:bg-forest-950 text-white font-bold rounded-full text-sm transition-all shadow-md active:scale-95 cursor-pointer flex items-center justify-center gap-2">
            <i class="fa-solid fa-cloud-arrow-up"></i> Publikasikan Karya Sekarang
          </button>
        </form>
      </div>

      <!-- Kolom Kanan: Kartu Profil Toko Pengrajin -->
      <div class="bg-white p-8 rounded-3xl border border-[#EBE5D8] shadow-sm flex flex-col justify-between">
        <div>
          <div class="text-center pb-6 border-b border-gray-100">
            <div class="w-20 h-20 rounded-3xl bg-forest-900 text-ochre-400 mx-auto flex items-center justify-center font-extrabold text-3xl shadow-sm mb-4 font-heading">
              {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h4 class="font-heading font-extrabold text-xl text-forest-900">{{ $user->name }}</h4>
            <p class="text-xs text-gray-500 font-medium mt-0.5">Mitra Pengrajin Resmi BanuaCraft</p>
          </div>

          <div class="space-y-4 text-xs font-medium text-gray-600 pt-6">
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
              <span class="text-gray-400">Email Utama</span>
              <span class="font-semibold text-forest-900">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
              <span class="text-gray-400">Wilayah Kurasi</span>
              <span class="font-semibold text-forest-900">Kalimantan Selatan</span>
            </div>
            <div class="flex justify-between items-center py-2">
              <span class="text-gray-400">Peran Akun</span>
              <span class="font-semibold text-ochre-600 uppercase">Pengrajin (Artisan)</span>
            </div>
          </div>
        </div>

        <div class="mt-8 pt-4 border-t border-gray-100 text-center">
          <p class="text-[11px] text-gray-400 leading-relaxed">Kelola karya terbaikmu dan jaga warisan budaya Banua tetap hidup.</p>
        </div>
      </div>

    </div>

  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-[#121B17] text-white py-8 border-t border-white/10 mt-12 text-center text-xs text-gray-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p>© 2026 BanuaCraft Artisan Panel. Seluruh hak cipta dilindungi.</p>
      <p class="flex items-center gap-1">Dibuat dengan rasa bangga di <span class="text-white font-medium">Kalimantan Selatan</span></p>
    </div>
  </footer>

</body>
</html>