<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Division;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. ADMIN
        User::create([
            'name' => 'admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Administrator',
            'role' => 'admin',
            'is_active' => true,
            'join_date' => now()->subYears(2),
        ]);

        // 2. HRD
        User::create([
            'name' => 'hrd',
            'email' => 'hrd@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'HRD Manager',
            'role' => 'hrd',
            'is_active' => true,
            'join_date' => now()->subYears(2),
        ]);

        // 3. KETUA DIVISI IT
        $ketuaIT = User::create([
            'name' => 'ketua_it',
            'email' => 'ketua.it@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Ketua Divisi IT',
            'role' => 'ketua_divisi',
            'division_id' => 1, // IT
            'is_active' => true,
            'join_date' => now()->subYears(1),
        ]);

        // Update leader_id di division IT
        Division::find(1)->update(['leader_id' => $ketuaIT->id]);

        // 4. KETUA DIVISI HR
        $ketuaHR = User::create([
            'name' => 'ketua_hr',
            'email' => 'ketua.hr@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Ketua Divisi HR',
            'role' => 'ketua_divisi',
            'division_id' => 2, // HR
            'is_active' => true,
            'join_date' => now()->subYears(1),
        ]);

        // Update leader_id di division HR
        Division::find(2)->update(['leader_id' => $ketuaHR->id]);

        // 5. KETUA DIVISI FINANCE
        $ketuaFinance = User::create([
            'name' => 'ketua_finance',
            'email' => 'ketua.finance@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Ketua Divisi Finance',
            'role' => 'ketua_divisi',
            'division_id' => 3, // Finance
            'is_active' => true,
            'join_date' => now()->subYears(1),
        ]);

        // Update leader_id di division Finance
        Division::find(3)->update(['leader_id' => $ketuaFinance->id]);

        // 6. KARYAWAN IT
        User::create([
            'name' => 'karyawan_it1',
            'email' => 'karyawan.it1@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Karyawan IT 1',
            'role' => 'karyawan',
            'division_id' => 1, // IT
            'is_active' => true,
            'join_date' => now()->subMonths(6),
        ]);

        User::create([
            'name' => 'karyawan_it2',
            'email' => 'karyawan.it2@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Karyawan IT 2',
            'role' => 'karyawan',
            'division_id' => 1, // IT
            'is_active' => true,
            'join_date' => now()->subMonths(8),
        ]);

        // 7. KARYAWAN HR
        User::create([
            'name' => 'karyawan_hr1',
            'email' => 'karyawan.hr1@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Karyawan HR 1',
            'role' => 'karyawan',
            'division_id' => 2, // HR
            'is_active' => true,
            'join_date' => now()->subMonths(10),
        ]);

        // 8. KARYAWAN FINANCE
        User::create([
            'name' => 'karyawan_finance1',
            'email' => 'karyawan.finance1@mail.com',
            'password' => Hash::make('password'),
            'full_name' => 'Karyawan Finance 1',
            'role' => 'karyawan',
            'division_id' => 3, // Finance
            'is_active' => true,
            'join_date' => now()->subMonths(4),
        ]);
    }
}