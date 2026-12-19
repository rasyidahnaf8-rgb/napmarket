<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard ringkasan data.
     */
    public function index()
    {
        // Menggunakan pengecekan tabel agar aman pada setiap fase pengembangan
        $totalCategories = Schema::hasTable('categories') ? DB::table('categories')->count() : 0;
        $totalProducts   = Schema::hasTable('products') ? Product::count() : 0;
        $totalMembers    = Schema::hasTable('members') ? DB::table('members')->count() : 0;
        $totalUsers      = Schema::hasTable('users') ? DB::table('users')->count() : 0;

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalMembers',
            'totalUsers'
        ));
    }
}
