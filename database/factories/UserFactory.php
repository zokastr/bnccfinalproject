<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * Default: user biasa. Password default = "password123" (11 karakter, sesuai aturan 6-12).
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => Str::limit(fake()->name(), 40, ''),
            'email' => fake()->unique()->userName() . '@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'phone' => '08' . fake()->numerify('##########'),
            'role' => User::ROLE_USER,
            'admin_id' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State untuk admin.
     *
     * @return static
     */
    public function admin()
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN,
            'admin_id' => fake()->unique()->bothify('ADM-###'),
        ]);
    }

    /**
     * @return static
     */
    public function unverified()
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
