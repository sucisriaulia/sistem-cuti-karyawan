<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            [
                'name' => 'IT',
                'description' => 'Divisi Teknologi Informasi',
                'established_date' => now(),
            ],
            [
                'name' => 'HR',
                'description' => 'Divisi Human Resource',
                'established_date' => now(),
            ],
            [
                'name' => 'Finance',
                'description' => 'Divisi Keuangan',
                'established_date' => now(),
            ],
            [
                'name' => 'Marketing',
                'description' => 'Divisi Pemasaran',
                'established_date' => now(),
            ],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }
    }
}