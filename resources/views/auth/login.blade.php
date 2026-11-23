<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - BanuaCraft</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F9F7F2] font-sans antialiased flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-sm border border-[#EBE5D8] w-full max-w-md">
    <div class="text-center mb-6">
      <a href="/" class="text-2xl font-bold text-[#0F2C22]">Banua<span class="text-[#C79A46]">Craft</span></a>
      <h2 class="text-base font-bold text-[#0F2C22] mt-2">
        {{ request('role') === 'artisan' ? 'Masuk Akun Penjual (Pengrajin)' : 'Masuk Akun Pembeli' }}
      </h2>
      <p class="text-xs text-gray-500 mt-1">Silakan masuk ke akun Anda</p>
    </div>

    @if(session('success'))
      <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded-xl text-xs font-medium">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-xs font-medium">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="/login" method="POST" class="space-y-4">
      @csrf
      <input type="hidden" name="login_as" value="{{ request('role', 'customer') }}">

      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-[#0F2C22]">
      </div>
      <button type="submit" class="w-full py-3 bg-[#0F2C22] text-white font-bold rounded-xl text-sm hover:bg-[#153A2D] transition-colors">
        Masuk
      </button>
    </form>

    <p class="text-center text-xs text-gray-500 mt-6">
      Belum punya akun? <a href="/register" class="text-[#C79A46] font-bold underline">Daftar sekarang</a>
    </p>
  </div>
</body>
</html>