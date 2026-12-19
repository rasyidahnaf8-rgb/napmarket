<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman daftar produk beserta daftar kategori untuk modal tambah.
     */
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.index', compact('categories'));
    }

    /**
     * Mengembalikan data produk beserta relasi kategori dalam format JSON untuk Tabulator.
     */
    public function apiData()
    {
        $products = Product::with('category')->latest()->get();
        return response()->json($products);
    }

    /**
     * Arahkan create ke index karena tambah data menggunakan modal.
     */
    public function create()
    {
        return redirect()->route('products.index');
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'required|string',
            'image'       => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'name.required'        => 'Nama produk wajib diisi.',
            'price.required'       => 'Harga wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'stock.required'       => 'Stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa bilangan bulat.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image'          => 'File gambar tidak valid.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = 'default.png';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/products');
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }
            $image->move($destinationPath, $imageName);
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan!',
                'data'    => $product->load('category'),
            ], 201);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu produk dalam JSON.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Menampilkan halaman edit produk.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui data produk yang dipilih.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'required|string',
            'image'       => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'name.required'        => 'Nama produk wajib diisi.',
            'price.required'       => 'Harga wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'stock.required'       => 'Stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa bilangan bulat.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image'          => 'File gambar tidak valid.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/products');
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            // Hapus gambar lama jika bukan default dan file ada
            if ($product->image && $product->image !== 'default.png' && File::exists(public_path('uploads/products/' . $product->image))) {
                File::delete(public_path('uploads/products/' . $product->image));
            }

            $image->move($destinationPath, $imageName);
            $product->image = $imageName;
        }

        $product->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diperbarui!',
                'data'    => $product->load('category'),
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk beserta file gambarnya.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Cegah penghapusan jika produk sudah tercatat pada detail transaksi
        if (Schema::hasTable('transaction_items')) {
            $jumlahItem = DB::table('transaction_items')->where('product_id', $product->id)->count();
            if ($jumlahItem > 0) {
                $pesan = "Produk masih tercatat di {$jumlahItem} item transaksi dan tidak dapat dihapus.";
                if (request()->ajax() || request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $pesan,
                    ], 422);
                }

                return redirect()->route('products.index')->with('error', $pesan);
            }
        }

        if ($product->image && $product->image !== 'default.png' && File::exists(public_path('uploads/products/' . $product->image))) {
            File::delete(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus!',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
