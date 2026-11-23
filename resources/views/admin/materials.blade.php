<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Bahan - BanuaCraft</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F9F7F2] font-sans antialiased text-[#1E2522]">
  <div class="max-w-4xl mx-auto p-8">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold font-heading">Kelola Bahan Baku & Stok</h1>
      <a href="/admin" class="text-sm font-semibold text-[#0F2C22] underline">&larr; Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
      <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif

    <!-- Form Tambah Bahan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#EBE5D8] mb-8">
      <h3 class="font-bold text-lg mb-4 text-[#0F2C22]">Tambah Bahan Baru</h3>
      <form action="/admin/materials" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="name" placeholder="Nama Bahan (Cth: Serat Purun)" required class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]">
        <input type="number" name="stock" placeholder="Jumlah Stok" required class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]">
        <input type="text" name="unit" placeholder="Satuan (Cth: Kg / Meter)" required class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]">
        <button type="submit" class="sm:col-span-3 py-3 bg-[#0F2C22] text-white font-bold rounded-xl text-sm hover:bg-[#153A2D] transition-colors">Simpan Bahan</button>
      </form>
    </div>

    <!-- Tabel Daftar Bahan -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#EBE5D8] overflow-hidden">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-semibold">
            <th class="p-4">Nama Bahan</th>
            <th class="p-4">Stok Tersedia</th>
            <th class="p-4">Satuan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-sm">
          @forelse($materials as $mat)
            <tr>
              <td class="p-4 font-bold text-[#0F2C22]">{{ $mat->name }}</td>
              <td class="p-4">{{ $mat->stock }}</td>
              <td class="p-4 text-gray-500">{{ $mat->unit }}</td>
            </tr>
          @empty
            <tr><td colspan="3" class="p-6 text-center text-gray-400">Belum ada data bahan baku.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>