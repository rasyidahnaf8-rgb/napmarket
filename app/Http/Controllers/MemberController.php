<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Menampilkan halaman daftar member.
     */
    public function index()
    {
        return view('members.index');
    }

    /**
     * Mengembalikan seluruh data member dalam format JSON untuk Tabulator.
     */
    public function apiData()
    {
        $members = Member::latest()->get();
        return response()->json($members);
    }

    /**
     * Arahkan create ke index karena tambah data menggunakan modal.
     */
    public function create()
    {
        return redirect()->route('members.index');
    }

    /**
     * Menyimpan member baru dengan kode otomatis MBR-0001.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255|unique:members,email',
            'address' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama member wajib diisi.',
            'phone.max'     => 'Nomor telepon maksimal 30 karakter.',
            'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan oleh member lain.',
        ]);

        // Generate kode member otomatis (tidak berasal dari input form)
        $validated['member_code'] = Member::generateCode();

        $member = Member::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil ditambahkan!',
                'data'    => $member,
            ], 201);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu member dalam JSON.
     */
    public function show(string $id)
    {
        $member = Member::findOrFail($id);
        return response()->json($member);
    }

    /**
     * Menampilkan halaman edit member.
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    /**
     * Memperbarui data member (kode member tidak dapat diubah manual).
     */
    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->id)],
            'address' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama member wajib diisi.',
            'phone.max'     => 'Nomor telepon maksimal 30 karakter.',
            'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan oleh member lain.',
        ]);

        $member->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil diperbarui!',
                'data'    => $member,
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil diperbarui!');
    }

    /**
     * Menghapus member jika belum pernah memiliki transaksi.
     */
    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);

        // Cegah penghapusan jika member sudah tercatat pada transaksi
        if (Schema::hasTable('transactions')) {
            $jumlahTransaksi = DB::table('transactions')->where('member_id', $member->id)->count();
            if ($jumlahTransaksi > 0) {
                $pesan = "Member masih memiliki {$jumlahTransaksi} transaksi dan tidak dapat dihapus";
                if (request()->ajax() || request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $pesan,
                    ], 422);
                }

                return redirect()->route('members.index')->with('error', $pesan);
            }
        }

        $member->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil dihapus!',
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil dihapus!');
    }
}
