<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| 1. FRONTEND / PUBLIK (Katalog Toko)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    try {
        $categories = DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->select(
                'categories.slug as id',
                'categories.name',
                'categories.icon',
                DB::raw('CONCAT(COUNT(products.id), " karya") as count')
            )
            ->groupBy('categories.id', 'categories.slug', 'categories.name', 'categories.icon')
            ->get();

        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('stores', 'products.store_id', '=', 'stores.id')
            ->select(
                'products.id',
                'products.name',
                'categories.name as category',
                'categories.slug as categorySlug',
                DB::raw('CONCAT(stores.name, " - ", stores.city) as artisan'),
                'products.base_price as price',
                'products.rating',
                'products.badge as tag',
                DB::raw('CASE 
                    WHEN products.badge = "TERLARIS" THEN "bg-emerald-800 text-white"
                    WHEN products.badge = "BARU" THEN "bg-teal-700 text-white"
                    WHEN products.badge = "PILIHAN" THEN "bg-forest-900 text-white"
                    ELSE "" END as tagColor'),
                'products.thumbnail_url as image',
                'products.description'
            )
            ->get();
    } catch (\Exception $e) {
        $categories = [];
        $products = [];
    }

    return view('banuacraft', [
        'dbCategories' => $categories,
        'dbProducts'   => $products
    ]);
});

Route::post('/api/checkout', function (Request $request) {
    $items = $request->input('items');
    if (empty($items)) {
        return response()->json(['error' => 'Keranjang kosong'], 400);
    }

    try {
        DB::beginTransaction();

        $orderId = DB::table('orders')->insertGetId([
            'customer_name'    => Auth::check() ? Auth::user()->name : 'Pelanggan Tamu',
            'customer_phone'   => '08123456789',
            'shipping_address' => 'Kalimantan Selatan',
            'total_amount'     => $request->input('total_amount'),
            'status'           => 'pending',
            'created_at'       => now()
        ]);

        foreach ($items as $item) {
            DB::table('order_items')->insert([
                'order_id'          => $orderId,
                'product_id'        => $item['id'],
                'price_at_purchase' => $item['price'],
                'quantity'          => $item['quantity']
            ]);
            DB::table('products')->where('id', $item['id'])->decrement('stock', $item['quantity']);
        }

        DB::commit();
        return response()->json(['success' => true, 'order_id' => $orderId, 'message' => "Pesanan #$orderId berhasil disimpan!"]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
});


/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION (Login, Register dengan Pilihan Role, & Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // Cek kesesuaian role yang dipilih (Pembeli vs Penjual)
        $loginAs = $request->input('login_as');
        if ($loginAs && $user->role !== 'admin' && $user->role !== $loginAs) {
            Auth::logout();
            $label = $loginAs === 'artisan' ? 'Penjual' : 'Pembeli';
            return back()->withErrors(['email' => "Akun ini bukan akun $label! Silakan pilih tipe login yang sesuai."]);
        }

        if ($user->role === 'admin' && $user->status === 'pending') {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun admin Anda masih menunggu persetujuan dari Admin Utama!']);
        }
        
        $request->session()->regenerate();
        
        if ($user->role === 'admin') {
            return redirect('/admin');
        } elseif ($user->role === 'artisan') {
            return redirect('/artisan');
        }
        return redirect('/');
    }

    return back()->withErrors(['email' => 'Email atau password salah!']);
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
        'role_choice' => 'required|in:customer,artisan'
    ]);

    $email = $request->input('email');
    $isAdminPortal = str_contains($email, '@admin.portal');

    $role = $isAdminPortal ? 'admin' : $request->input('role_choice');
    $status = $isAdminPortal ? 'pending' : 'approved';

    DB::table('users')->insert([
        'name' => $request->input('name'),
        'email' => $email,
        'password' => bcrypt($request->input('password')),
        'role' => $role,
        'status' => $status,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    $message = $isAdminPortal 
        ? 'Pendaftaran Admin berhasil! Menunggu persetujuan Admin Utama.' 
        : 'Registrasi berhasil! Silakan login.';

    return redirect('/login')->with('success', $message);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});


/*
|--------------------------------------------------------------------------
| 3. ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (Auth::user()->role !== 'admin') { return redirect('/'); }
        $totalProducts = DB::table('products')->count();
        $totalOrders = DB::table('orders')->count();
        $totalRevenue = DB::table('orders')->where('status', 'completed')->sum('total_amount');
        $attendanceToday = DB::table('employee_attendances')->whereDate('created_at', today())->count();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue', 'attendanceToday'));
    });

    Route::get('/admins', function () {
        if (Auth::user()->email !== 'admin@admin.portal') { return redirect('/admin'); }
        $pendingAdmins = DB::table('users')->where('role', 'admin')->get();
        return view('admin.admins', compact('pendingAdmins'));
    });

    Route::post('/admins/approve/{id}', function ($id) {
        if (Auth::user()->email !== 'admin@admin.portal') { return redirect('/admin'); }
        DB::table('users')->where('id', $id)->update(['status' => 'approved']);
        return back()->with('success', 'Akun admin disetujui!');
    });
});


/*
|--------------------------------------------------------------------------
| 4. ARTISAN / PENGRAJIN PANEL ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('artisan')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (Auth::user()->role !== 'artisan') {
            return redirect('/');
        }

        $user = Auth::user();

        // Ambil data toko atau produk milik pengrajin yang sedang login
        // (Asumsi produk dihubungkan dengan store_id atau user, kita ambil data ringkasan)
        $totalProducts = DB::table('products')->count(); // Nanti bisa difilter per toko pengrajin
        $totalRevenue = DB::table('orders')->where('status', 'completed')->sum('total_amount');
        $recentOrders = DB::table('orders')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('artisan.dashboard', compact('user', 'totalProducts', 'totalRevenue', 'recentOrders'));
    });

    // Fitur tambah produk untuk pengrajin
    Route::post('/products/store', function (Request $request) {
        if (Auth::user()->role !== 'artisan') { return redirect('/'); }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'base_price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string'
        ]);

        DB::table('products')->insert([
            'name' => $request->input('name'),
            'category_id' => $request->input('category_id'),
            'store_id' => 1, // Default store ID pengrajin
            'base_price' => $request->input('base_price'),
            'stock' => $request->input('stock'),
            'description' => $request->input('description'),
            'thumbnail_url' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=600',
            'rating' => 5.0,
            'badge' => 'BARU',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Karya / produk baru berhasil ditambahkan ke katalog!');
    });
});