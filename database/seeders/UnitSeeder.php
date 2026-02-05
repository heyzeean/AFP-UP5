<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    $units = [
        'BGCU',
        'CIU',
        'COMMAND',
        'ISU',
        'LSO',
        'PAU',
        'PG1',
        'PG3',
        'PG4',
        'PG10',
        'PPBU'
    ];

    foreach ($units as $unit) {
        Unit::create(['name' => $unit]);
    }
}

}
