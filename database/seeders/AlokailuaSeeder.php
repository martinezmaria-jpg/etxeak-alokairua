<?php

namespace Database\Seeders;

use App\Models\Alokailua;
use Illuminate\Database\Seeder;

class AlokailuaSeeder extends Seeder
{
    public function run(): void
    {
        Alokailua::create(['izena' => 'Ane Etxeberria', 'etxea_id' => 1]);
        Alokailua::create(['izena' => 'Jon Goikoetxea', 'etxea_id' => 3]);
        Alokailua::create(['izena' => 'Maite Ruiz', 'etxea_id' => 5]);
    }
}