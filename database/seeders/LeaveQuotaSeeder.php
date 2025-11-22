<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LeaveQuota;
use Illuminate\Database\Seeder;

class LeaveQuotaSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua user yang bukan admin dan HRD
        $users = User::whereIn('role', ['karyawan', 'ketua_divisi'])->get();
        
        $currentYear = date('Y');

        foreach ($users as $user) {
            LeaveQuota::create([
                'user_id' => $user->id,
                'year' => $currentYear,
                'total_quota' => 12,
                'used_quota' => 0,
                'remaining_quota' => 12,
            ]);
        }
    }
}