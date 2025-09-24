<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@example.com'], 
            [
                'name'      => 'Super Admin',
                'phone'     => '1234567890',
                'password'  => Hash::make('123456789'),
                'is_active' => true,
            ]
        );
    }
}
