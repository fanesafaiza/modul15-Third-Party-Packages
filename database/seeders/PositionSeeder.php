<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'code' => 'FE',
                'name' => 'Front End Developer',
                'description' => 'Develops user interfaces',
            ],
            [
                'code' => 'BE',
                'name' => 'Back End Developer',
                'description' => 'Develops server-side logic',
            ],
            [
                'code' => 'SA',
                'name' => 'System Analyst',
                'description' => 'Analyzes system requirements',
            ],
        ]);

        // FACTORY
        Position::factory()->count(5)->create();
    }
}