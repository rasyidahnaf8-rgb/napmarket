<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'email',
        'address',
    ];

    /**
     * Membuat kode member otomatis berurutan dengan format MBR-0001.
     */
    public static function generateCode(): string
    {
        $lastCode = static::orderByDesc('id')->value('member_code');

        if ($lastCode && preg_match('/MBR-(\d+)/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return 'MBR-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
