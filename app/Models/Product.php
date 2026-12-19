<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = [
        'category_id',
        'name',
        'price',
        'description',
        'image',
        'stock',
    ];

    // Tambahkan atribut image_url otomatis saat diubah ke JSON (untuk Tabulator)
    protected $appends = ['image_url'];

    /**
     * Relasi produk milik satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Mengembalikan URL gambar produk yang tersedia.
     * Urutan cek: public/uploads/products -> public/assets/assets/img -> default.png
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('uploads/products/' . $this->image))) {
            return asset('uploads/products/' . $this->image);
        }

        if ($this->image && file_exists(public_path('assets/assets/img/' . $this->image))) {
            return asset('assets/assets/img/' . $this->image);
        }

        return asset('uploads/products/default.png');
    }
}
