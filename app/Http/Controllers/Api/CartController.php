<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $carts = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->select('carts.id', 'carts.product_id', 'carts.quantity', 'products.name', 'products.base_price', 'products.thumbnail_url')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $carts
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'integer|min:1'
        ]);

        $id = DB::table('carts')->insertGetId([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Item berhasil ditambahkan ke keranjang',
            'cart_id' => $id
        ], 201);
    }

    public function destroy($id)
    {
        $deleted = DB::table('carts')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item keranjang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Item berhasil dihapus dari keranjang'
        ]);
    }
}