<?php

namespace Database\Seeders;

use App\Models\Etxea;
use Illuminate\Database\Seeder;

class EtxeaSeeder extends Seeder
{
    public function run(): void
    {
        $etxeak = [
            ['Gran Vía 12, Bilbao', 3, 1985],
            ['Kale Nagusia 5, Sestao', 2, 1970],
            ['Autonomía 20, Bilbao', 4, 2005],
            ['Landaberri 8, Getxo', 5, 2015],
            ['Alameda Mazarredo 3, Bilbao', 3, 1960],
            ['Herrikoa 14, Barakaldo', 2, 1992],
            ['Elexalde 7, Leioa', 4, 2010],
        ];

        foreach ($etxeak as [$helbidea, $logelak, $urtea]) {
            Etxea::create([
                'helbidea' => $helbidea,
                'logela_kopurua' => $logelak,
                'eraikuntza_urtea' => $urtea,
            ]);
        }
    }
}