<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - BanuaCraft</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F9F7F2] font-sans antialiased text-[#1E2522]">
  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#0F2C22] text-white hidden md:flex flex-col justify-between">
      <div class="p-6">
        <a href="/admin" class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-[#C79A46] text-[#0F2C22] flex items-center justify-center font-bold">B</div>
          Banua<span class="text-[#C79A46]">Admin</span>
        </a>
        <nav class="mt-8 space-y-2">
          <a href="/admin" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-medium text-sm">
            <i class="fa-solid fa-chart-pie"></i> Ringkasan
          </a>
          <a href="/admin/materials" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white font-medium text-sm transition-colors">
            <i class="fa-solid fa-boxes-stacked"></i> Bahan & Stok
          </a>
          <a href="/admin/attendance" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white font-medium text-sm transition-colors">
            <i class="fa-solid fa-clipboard-user"></i> Absensi Karyawan
          </a>
          <a href="/" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white font-medium text-sm transition-colors">
            <i class="fa-solid fa-store"></i> Lihat Toko Utama
          </a>
        </nav>
      </div>
      <div class="p-6 border-t border-white/10">
        <span class="text-xs text-gray-400">Operator: Admin Banua</span>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8">
      <div class="flex justify-between items-center mb-8">
        <div>
          <h1 class="text-2xl font-bold font-heading">Dashboard Pengelolaan</h1>
          <p class="text-sm text-gray-600">Kelola inventaris bahan, produk kriya, dan absensi pengrajin BanuaCraft.</p>
        </div>
        <a href="/" class="px-4 py-2 bg-[#153A2D] text-white rounded-xl text-sm font-semibold shadow hover:bg-[#0F2C22] transition-colors">Kembali ke Website</a>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Produk</p>
          <h3 class="text-3xl font-bold text-[#0F2C22] mt-2 font-heading">{{ $totalProducts }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Pesanan</p>
          <h3 class="text-3xl font-bold text-[#0F2C22] mt-2 font-heading">{{ $totalOrders }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendapatan Selesai</p>
          <h3 class="text-3xl font-bold text-emerald-700 mt-2 font-heading">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Absensi Hadir Hari Ini</p>
          <h3 class="text-3xl font-bold text-blue-600 mt-2 font-heading">{{ $attendanceToday }}</h3>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <h3 class="font-bold text-lg text-[#0F2C22] mb-2"><i class="fa-solid fa-boxes-stacked text-[#C79A46] mr-2"></i> Kontrol Bahan & Stok</h3>
          <p class="text-sm text-gray-600 mb-4">Pantau ketersediaan bahan baku anyaman purun, kain sasirangan, dan kayu.</p>
          <a href="/admin/materials" class="inline-block px-4 py-2 bg-gray-100 hover:bg-gray-200 text-[#0F2C22] font-semibold rounded-xl text-sm transition-colors">Kelola Bahan Baku &rarr;</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8]">
          <h3 class="font-bold text-lg text-[#0F2C22] mb-2"><i class="fa-solid fa-clipboard-user text-blue-600 mr-2"></i> Rekap Absensi Pengrajin</h3>
          <p class="text-sm text-gray-600 mb-4">Catat kehadiran harian pengrajin lokal yang memproduksi barang di workshop.</p>
          <a href="/admin/attendance" class="inline-block px-4 py-2 bg-gray-100 hover:bg-gray-200 text-[#0F2C22] font-semibold rounded-xl text-sm transition-colors">Buka Menu Absensi &rarr;</a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>