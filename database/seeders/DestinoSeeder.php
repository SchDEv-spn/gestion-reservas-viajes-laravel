<?php

namespace Database\Seeders;

use App\Models\Destino;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DestinoSeeder extends Seeder
{
    public function run(): void
    {
        Destino::factory()->count(10)->create();
    }
}