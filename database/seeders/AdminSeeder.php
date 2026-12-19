<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Admin hanya ada satu dan hanya bisa dibuat lewat database/seeder (bukan lewat halaman register).
     *
     * Login admin:  admin@gmail.com / admin123
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Pak Raja',
                'admin_id' => 'ADM-001',
                'password' => Hash::make('admin123'),
                'phone' => '081200000001',
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
