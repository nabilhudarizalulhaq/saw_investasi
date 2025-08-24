<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run()
    {
        $criterias = [
            ['name' => 'Modal Awal (Juta Rp)', 'type' => 'cost', 'weight' => 0.15],
            ['name' => 'Kebutuhan Lahan (m2)', 'type' => 'cost', 'weight' => 0.10],
            ['name' => 'Harga Lahan (Juta Rp/m2)', 'type' => 'cost', 'weight' => 0.05],
            ['name' => 'Dukungan Pasar (Skala 1-5)', 'type' => 'benefit', 'weight' => 0.15],
            ['name' => 'Kemudahan Operasional (Skala 1-5)', 'type' => 'benefit', 'weight' => 0.10],
            ['name' => 'Waktu Balik Modal (Bulan)', 'type' => 'cost', 'weight' => 0.10],
            ['name' => 'Kapasitas Produksi (unit/tahun)', 'type' => 'benefit', 'weight' => 0.15],
            ['name' => 'Potensi Keuntungan (Juta Rp/tahun)', 'type' => 'benefit', 'weight' => 0.15],
            ['name' => 'Jarak dari Perumahan (Meter)', 'type' => 'benefit', 'weight' => 0.05],
        ];

        foreach ($criterias as $criteria) {
            Criteria::create($criteria);
        }
    }
}
