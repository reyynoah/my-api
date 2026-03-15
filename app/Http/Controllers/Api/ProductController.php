<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
{
    // Mulai query
    $query = Product::with('category');

    // Jika ada pencarian nama (?name=sepatu)
    if ($request->has('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }

    // Pagination (5 data per halaman)
    $products = $query->latest()->paginate(5);

    return response()->json($products, 200);
}


  public function store(Request $request)
    {
        // 1. Aturan Validasi
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. CEK JIKA VALIDASI GAGAL (Ini yang kurang di kodemu tadi)
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 3. Proses Upload Gambar (Hanya jalan kalau validasi sukses)
        $image = $request->file('image');
        $image->storeAs('public/products', $image->hashName()); // Simpan ke folder storage/app/public/products

        // 4. Simpan Data ke Database
        $product = Product::create([
            'image' => $image->hashName(), // Simpan nama filenya saja (acak)
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description // (Catatan: pastikan kamu udah bikin kolom description di tabel database ya)
        ]);

        return response()->json(['message' => 'Produk berhasil disimpan', 'data' => $product], 201);
    }
    
    // ... (Implementasikan Show, Update, Destroy mirip dengan CategoryController)
}
