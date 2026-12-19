<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Mengisi 1 akun admin dan 5 user dummy tanpa duplikasi.
     * Password otomatis di-hash oleh cast 'hashed' pada model User.
     */
    public function run(): void
    {
        // Akun admin utama
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'              => 'Administrator',
                'password'          => 'password',
                'email_verified_at' => now(),
            ]
        );

        // 5 user dummy (kasir)
        $kasirNames = [
            'Budi Santoso',
            'Siti Rahayu',
            'Andi Wijaya',
            'Dewi Lestari',
            'Rizky Pratama',
        ];

        foreach ($kasirNames as $index => $name) {
            $nomor = $index + 1;
            User::firstOrCreate(
                ['email' => "kasir{$nomor}@example.com"],
                [
                    'name'              => $name,
                    'password'          => 'password',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
