<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mengosongkan kolom image semua produk menjadi placeholder default.png.
     */
    public function up(): void
    {
        DB::table('products')->update(['image' => 'default.png']);
    }

    /**
     * Tidak melakukan apa-apa saat rollback karena gambar lama sudah dihapus.
     */
    public function down(): void
    {
        // Sengaja dikosongkan
    }
};
