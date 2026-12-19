<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan halaman daftar user.
     */
    public function index()
    {
        return view('users.index');
    }

    /**
     * Mengembalikan data user dalam format JSON tanpa kolom password.
     */
    public function apiData()
    {
        $users = User::select('id', 'name', 'email', 'created_at', 'updated_at')
            ->latest()
            ->get();

        return response()->json($users);
    }

    /**
     * Arahkan create ke index karena tambah data menggunakan modal.
     */
    public function create()
    {
        return redirect()->route('users.index');
    }

    /**
     * Menyimpan user baru. Password otomatis di-hash oleh cast 'hashed' di model User.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama user wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Jangan di-hash manual agar tidak terjadi double hash
        $user = User::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditambahkan!',
                'data'    => $user->only(['id', 'name', 'email']),
            ], 201);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu user dalam JSON (tanpa password).
     */
    public function show(string $id)
    {
        $user = User::select('id', 'name', 'email', 'created_at', 'updated_at')->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Menampilkan halaman edit user.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui data user. Bila password kosong, password lama tidak diubah.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama user wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Hanya ubah password jika kolom diisi
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User berhasil diperbarui!',
                'data'    => $user->only(['id', 'name', 'email']),
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Menghapus user jika bukan satu-satunya user dan tidak punya transaksi.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Larang menghapus user jika hanya tersisa 1 user
        if (User::count() <= 1) {
            $pesan = 'Tidak dapat menghapus user karena hanya tersisa 1 user di sistem.';
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $pesan,
                ], 422);
            }

            return redirect()->route('users.index')->with('error', $pesan);
        }

        // Larang menghapus user yang sudah memiliki transaksi
        if (Schema::hasTable('transactions')) {
            $jumlahTransaksi = DB::table('transactions')->where('user_id', $user->id)->count();
            if ($jumlahTransaksi > 0) {
                $pesan = "User masih memiliki {$jumlahTransaksi} transaksi dan tidak dapat dihapus.";
                if (request()->ajax() || request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $pesan,
                    ], 422);
                }

                return redirect()->route('users.index')->with('error', $pesan);
            }
        }

        $user->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus!',
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}
