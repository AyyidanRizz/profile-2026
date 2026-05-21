<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TingkatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tingkat')->insert([
            ['nama' => 'Kelas 1'],
            ['nama' => 'Kelas 2'],
            ['nama' => 'Kelas 3'],
        ]);
    }
}