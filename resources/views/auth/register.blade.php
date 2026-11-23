<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - BanuaCraft</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F9F7F2] font-sans antialiased flex items-center justify-center min-h-screen py-10">
  <div class="bg-white p-8 rounded-2xl shadow-sm border border-[#EBE5D8] w-full max-w-md">
    <div class="text-center mb-6">
      <a href="/" class="text-2xl font-bold text-[#0F2C22]">Banua<span class="text-[#C79A46]">Craft</span></a>
      <p class="text-sm text-gray-500 mt-1">Daftar sebagai Pembeli atau Pengrajin</p>
    </div>

    @if($errors->any())
      <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs font-medium">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="/register" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Nama Lengkap / Usaha</label>
        <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]" placeholder="Nama Anda / Usaha">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]" placeholder="nama@email.com">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Daftar Sebagai (Role)</label>
        <select name="role_choice" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-[#0F2C22]">
          <option value="customer">🛒 Pembeli (Customer)</option>
          <option value="artisan">🎨 Pengrajin Lokal (Artisan)</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]" placeholder="Minimal 6 karakter">
      </div>
      <button type="submit" class="w-full py-3 bg-[#0F2C22] text-white font-bold rounded-xl text-sm hover:bg-[#153A2D] transition-colors cursor-pointer">Daftar Sekarang</button>
    </form>

    <p class="text-center text-xs text-gray-500 mt-6">
      Sudah punya akun? <a href="/login" class="text-[#C79A46] font-bold underline">Masuk di sini</a>
    </p>
  </div>
</body>
</html>