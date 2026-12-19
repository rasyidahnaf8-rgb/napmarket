<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = [
        'invoice_number',
        'member_id',
        'user_id',
        'transaction_date',
        'total_amount',
        'paid_amount',
        'change_amount',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
        ];
    }

    /**
     * Relasi satu transaksi memiliki banyak item produk.
     */
    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Relasi transaksi milik satu member (opsional / pelanggan umum).
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Relasi transaksi diproses oleh satu user (kasir).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Membuat nomor invoice otomatis berurutan dengan format TRX-YYYYMMDD-0001.
     */
    public static function generateInvoiceNumber(?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'TRX-' . $date->format('Ymd') . '-';

        $lastInvoice = static::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
