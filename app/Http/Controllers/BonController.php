<?php

namespace App\Http\Controllers;

use App\Models\Bon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BonController extends Controller
{
    // Get all bon
    public function index()
    {
        try {
            $bon = Bon::with('product')
                     ->orderBy('created_at', 'desc')
                     ->get();
            
            return response()->json([
                'success' => true,
                'data' => $bon,
                'message' => 'Data bon berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bon: ' . $e->getMessage()
            ], 500);
        }
    }

    // Create new bon
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
                'purpose' => 'required|string|max:255',
                'nama_pengebon' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cek stok produk
            $product = Product::find($request->product_id);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            if ($product->jumlah < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->jumlah
                ], 400);
            }

            // Buat bon
            $bon = Bon::create([
                'product_id' => $request->product_id,
                'product_name' => $product->nama_komponen,
                'kode_barang' => $product->kode_barang,
                'quantity' => $request->quantity,
                'purpose' => $request->purpose,
                'nama_pengebon' => $request->nama_pengebon,
                'bon_date' => now(),
            ]);

            // Kurangi stok produk
            $product->decrement('jumlah', $request->quantity);

            return response()->json([
                'success' => true,
                'data' => $bon,
                'message' => 'Bon berhasil dibuat dan stok diperbarui'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat bon: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get single bon
    public function show($id)
    {
        try {
            $bon = Bon::with('product')->find($id);

            if (!$bon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bon tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $bon
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bon: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get bon by product
    public function getByProduct($productId)
    {
        try {
            $bon = Bon::where('product_id', $productId)
                     ->orderBy('created_at', 'desc')
                     ->get();

            return response()->json([
                'success' => true,
                'data' => $bon
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bon: ' . $e->getMessage()
            ], 500);
        }
    }
}