<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Nilai default data dummy member menggunakan Faker Bahasa Indonesia.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create('id_ID');

        return [
            'member_code' => 'MBR-' . str_pad((string) $this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'name'        => $faker->name(),
            'phone'       => $faker->phoneNumber(),
            'email'       => $this->faker->unique()->safeEmail(),
            'address'     => $faker->address(),
        ];
    }
}
