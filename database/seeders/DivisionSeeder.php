<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('divisions')->insert([

            [
                'name' => 'Marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Government',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Sales',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Procurement',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
