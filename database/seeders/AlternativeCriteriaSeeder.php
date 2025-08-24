<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AlternativeCriteria;

class AlternativeCriteriaSeeder extends Seeder
{
    public function run()
    {
        // Contoh data nilai kriteria tiap alternatif
        $data = [
            // Alternative 1: Peternakan Ayam Petelur
            ['alternative_id' => 1, 'criteria_id' => 1, 'min' => 50000000, 'max' => 70000000], // Modal Awal
            ['alternative_id' => 1, 'criteria_id' => 2, 'min' => 50, 'max' => 80],             // Kebutuhan Lahan
            ['alternative_id' => 1, 'criteria_id' => 3, 'min' => 2000000, 'max' => 3000000],   // Harga Lahan
            ['alternative_id' => 1, 'criteria_id' => 4, 'min' => 4, 'max' => 5],               // Dukungan Pasar
            ['alternative_id' => 1, 'criteria_id' => 5, 'min' => 3, 'max' => 4],               // Kemudahan Operasional
            ['alternative_id' => 1, 'criteria_id' => 6, 'min' => 10, 'max' => 14],             // Waktu Balik Modal
            ['alternative_id' => 1, 'criteria_id' => 7, 'min' => 600, 'max' => 1000],          // Kapasitas Produksi
            ['alternative_id' => 1, 'criteria_id' => 8, 'min' => 15000000, 'max' => 25000000], // Potensi Keuntungan
            ['alternative_id' => 1, 'criteria_id' => 9, 'min' => 500, 'max' => 600],           // Lokasi

            // Alternative 2: Peternakan Ayam Potong
            ['alternative_id' => 2, 'criteria_id' => 1, 'min' => 30000000, 'max' => 60000000],
            ['alternative_id' => 2, 'criteria_id' => 2, 'min' => 40, 'max' => 60],
            ['alternative_id' => 2, 'criteria_id' => 3, 'min' => 1000000, 'max' => 2000000],
            ['alternative_id' => 2, 'criteria_id' => 4, 'min' => 3, 'max' => 4],
            ['alternative_id' => 2, 'criteria_id' => 5, 'min' => 4, 'max' => 5],
            ['alternative_id' => 2, 'criteria_id' => 6, 'min' => 8, 'max' => 11],
            ['alternative_id' => 2, 'criteria_id' => 7, 'min' => 400, 'max' => 800],
            ['alternative_id' => 2, 'criteria_id' => 8, 'min' => 10000000, 'max' => 22000000],
            ['alternative_id' => 2, 'criteria_id' => 9, 'min' => 300, 'max' => 400],

            // Alternative 3: Peternakan Ikan Lele
            ['alternative_id' => 3, 'criteria_id' => 1, 'min' => 7000000, 'max' => 15000000],
            ['alternative_id' => 3, 'criteria_id' => 2, 'min' => 20, 'max' => 40],
            ['alternative_id' => 3, 'criteria_id' => 3, 'min' => 1000000, 'max' => 2000000],
            ['alternative_id' => 3, 'criteria_id' => 4, 'min' => 3, 'max' => 5],
            ['alternative_id' => 3, 'criteria_id' => 5, 'min' => 4, 'max' => 5],
            ['alternative_id' => 3, 'criteria_id' => 6, 'min' => 6, 'max' => 9],
            ['alternative_id' => 3, 'criteria_id' => 7, 'min' => 300, 'max' => 700],
            ['alternative_id' => 3, 'criteria_id' => 8, 'min' => 9000000, 'max' => 18000000],
            ['alternative_id' => 3, 'criteria_id' => 9, 'min' => 50, 'max' => 100],

            // Alternative 4: Peternakan Ikan Nila
            ['alternative_id' => 4, 'criteria_id' => 1, 'min' => 10000000, 'max' => 18000000],
            ['alternative_id' => 4, 'criteria_id' => 2, 'min' => 30, 'max' => 55],
            ['alternative_id' => 4, 'criteria_id' => 3, 'min' => 1000000, 'max' => 2000000],
            ['alternative_id' => 4, 'criteria_id' => 4, 'min' => 2, 'max' => 3],
            ['alternative_id' => 4, 'criteria_id' => 5, 'min' => 3, 'max' => 4],
            ['alternative_id' => 4, 'criteria_id' => 6, 'min' => 7, 'max' => 10],
            ['alternative_id' => 4, 'criteria_id' => 7, 'min' => 400, 'max' => 800],
            ['alternative_id' => 4, 'criteria_id' => 8, 'min' => 8000000, 'max' => 17000000],
            ['alternative_id' => 4, 'criteria_id' => 9, 'min' => 40, 'max' => 90],

            // Alternative 5: Peternakan Itik
            ['alternative_id' => 5, 'criteria_id' => 1, 'min' => 6000000, 'max' => 12000000],
            ['alternative_id' => 5, 'criteria_id' => 2, 'min' => 20, 'max' => 35],
            ['alternative_id' => 5, 'criteria_id' => 3, 'min' => 1000000, 'max' => 2000000],
            ['alternative_id' => 5, 'criteria_id' => 4, 'min' => 2, 'max' => 3],
            ['alternative_id' => 5, 'criteria_id' => 5, 'min' => 4, 'max' => 5],
            ['alternative_id' => 5, 'criteria_id' => 6, 'min' => 9, 'max' => 12],
            ['alternative_id' => 5, 'criteria_id' => 7, 'min' => 100, 'max' => 500],
            ['alternative_id' => 5, 'criteria_id' => 8, 'min' => 7000000, 'max' => 15000000],
            ['alternative_id' => 5, 'criteria_id' => 9, 'min' => 150, 'max' => 200],
        ];

        foreach ($data as $item) {
            AlternativeCriteria::create($item);
        }
    }
}
