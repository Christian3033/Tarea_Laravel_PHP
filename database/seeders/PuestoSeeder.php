<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PuestoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('puestos')->insert([
            [
                'puesto' => 'Programador',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'puesto' => 'Analista',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'puesto' => 'Calidad',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}