<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'NIK' => str_pad((string) fake()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'id_pegawai' => fake()->numberBetween(1, 99999),
            'id_level' => fake()->numberBetween(1, 9),
            'id_unit' => '0',
            'login_online' => 1,
            'ket' => null,
            'id_komponen' => 0,
        ];
    }
}
