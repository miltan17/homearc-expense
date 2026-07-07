<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phases = [
            ['name' => 'Prework', 'code' => 'Prework', 'sequence' => 1],
            ['name' => 'Piling', 'code' => 'PILING', 'sequence' => 2],
            ['name' => 'Basement', 'code' => 'BASEMENT', 'sequence' => 3],
            ['name' => 'Ground Floor', 'code' => 'GF', 'sequence' => 4],
            ['name' => '1st Floor', 'code' => 'F01', 'sequence' => 6],
            ['name' => '2nd Floor', 'code' => 'F02', 'sequence' => 6],
            ['name' => '3rd Floor', 'code' => 'F03', 'sequence' => 7],
            ['name' => 'Roof', 'code' => 'ROOF', 'sequence' => 8],
            ['name' => 'Finishing', 'code' => 'FINISH', 'sequence' => 9],
        ];

        foreach ($phases as $phase) {
            \App\Models\Phase::create([
                'name' => $phase['name'],
                'code' => $phase['code'],
                'sequence' => $phase['sequence'],
                'description' => null,
                'is_active' => true,
            ]);
        }
    }
}
