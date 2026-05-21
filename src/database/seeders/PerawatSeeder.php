<?php

namespace Database\Seeders;
use App\Models\Perawat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerawatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Perawat::createOrCreate([
            'nama'=>'Susanti',
        ]);
    }
}
