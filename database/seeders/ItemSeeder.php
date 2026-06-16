<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Carga unos registros de ejemplo del recurso neutro "Item".
     */
    public function run(): void
    {
        $items = ['Alpha', 'Bravo', 'Charlie'];

        foreach ($items as $name) {
            Item::create(['name' => $name]);
        }
    }
}
