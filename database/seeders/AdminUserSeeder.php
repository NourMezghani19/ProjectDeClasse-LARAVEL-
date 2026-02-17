<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nm_name' => 'Nour Mezghani',
            'nm_email' => 'nour@gmail.com',
            'nm_password' => bcrypt('admin123'),
            'nm_role' => 'admin',
        ]);
    }
}
