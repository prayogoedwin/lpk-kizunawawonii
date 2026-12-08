<?php

namespace Database\Seeders;

use App\Models\PartnerCampus;
use Illuminate\Database\Seeder;

class PartnerCampusSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name_id' => 'Universitas Halu Oleo', 'name_ja' => 'ハルオレオ大学', 'city_id' => 'Kendari', 'city_ja' => 'クンダリ'],
            ['name_id' => 'Universitas Hasanuddin', 'name_ja' => 'ハサヌディン大学', 'city_id' => 'Makassar', 'city_ja' => 'マカッサル'],
            ['name_id' => 'Universitas Tadulako', 'name_ja' => 'タドゥラコ大学', 'city_id' => 'Palu', 'city_ja' => 'パル'],
            ['name_id' => 'Universitas Dayanu Ikhsanuddin', 'name_ja' => 'ダヤヌ・イクサヌディン大学', 'city_id' => 'Baubau', 'city_ja' => 'バウバウ'],
        ];

        foreach ($items as $index => $item) {
            PartnerCampus::query()->firstOrCreate(
                ['name_id' => $item['name_id']],
                [...$item, 'sort' => $index, 'is_published' => true],
            );
        }
    }
}
