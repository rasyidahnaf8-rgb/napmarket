<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Menampilkan halaman daftar kategori.
     */
    public function index()
    {
        return view('categories.index');
    }

    /**
     * Mengembalikan data kategori beserta jumlah produk dalam format JSON untuk Tabulator.
     */
    public function apiData()
    {
        $categories = Category::withCount('products')->latest()->get();
        return response()->json($categories);
    }

    /**
     * Arahkan create ke index karena tambah data menggunakan modal.
     */
    public function create()
    {
        return redirect()->route('categories.index');
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
            'name.max'      => 'Nama kategori maksimal 255 karakter.',
        ]);

        $category = Category::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan!',
                'data'    => $category,
            ], 201);
        }

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu kategori dalam JSON.
     */
    public function show(string $id)
    {
        $category = Category::withCount('products')->findOrFail($id);
        return response()->json($category);
    }

    /**
     * Menampilkan halaman edit kategori.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui data kategori yang dipilih.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
            'name.max'      => 'Nama kategori maksimal 255 karakter.',
        ]);

        $category->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diperbarui!',
                'data'    => $category,
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus kategori bila tidak sedang digunakan oleh produk mana pun.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // Cegah penghapusan jika kategori masih dipakai oleh produk
        $jumlahProduk = $category->products()->count();
        if ($jumlahProduk > 0) {
            $pesan = "Kategori masih dipakai {$jumlahProduk} produk";
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $pesan,
                ], 422);
            }

            return redirect()->route('categories.index')->with('error', $pesan);
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus!',
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
