<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Login user demo:  user@gmail.com / user123
     * Ditambah beberapa user acak dari factory.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('user123'),
                'phone' => '081234567890',
                'role' => User::ROLE_USER,
            ]
        );

        if (User::where('role', User::ROLE_USER)->count() < 6) {
            User::factory()->count(5)->create();
        }
    }
}
