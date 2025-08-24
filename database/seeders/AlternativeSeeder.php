<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alternative;

class AlternativeSeeder extends Seeder
{
    public function run()
    {
        $alternatives = [
            ['name' => 'Peternakan Ayam Petelur', 'description' => 'Usaha peternakan ayam petelur'],
            ['name' => 'Peternakan Ayam Potong', 'description' => 'Usaha peternakan ayam potong'],
            ['name' => 'Peternakan Ikan Lele', 'description' => 'Usaha peternakan ikan lele'],
            ['name' => 'Peternakan Ikan Nila', 'description' => 'Usaha peternakan ikan nila'],
            ['name' => 'Peternakan Itik', 'description' => 'Usaha peternakan itik'],
        ];

        foreach ($alternatives as $alt) {
            Alternative::create($alt);
        }
    }
}
