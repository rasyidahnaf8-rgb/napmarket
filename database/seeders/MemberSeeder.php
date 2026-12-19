<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Mengisi 20 data member dummy dengan kode berurutan MBR-0001 s.d. MBR-0020.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 1; $i <= 20; $i++) {
            $code = 'MBR-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);

            Member::firstOrCreate(
                ['member_code' => $code],
                [
                    'name'    => $faker->name(),
                    'phone'   => $faker->phoneNumber(),
                    'email'   => "member{$i}@example.com",
                    'address' => $faker->address(),
                ]
            );
        }
    }
}
