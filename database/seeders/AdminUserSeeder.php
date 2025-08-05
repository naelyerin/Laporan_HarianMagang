<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update or create admin user
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Update or create dosen user
        User::updateOrCreate(
            ['email' => 'dosen@dosen.com'],
            [
                'name' => 'Dosen',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );

        // Update or create mahasiswa user
        User::updateOrCreate(
            ['email' => 'mahasiswa@mahasiswa.com'],
            [
                'name' => 'Mahasiswa',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );
    }
}
