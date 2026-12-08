<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['slug' => 'berangkat', 'title_id' => 'Keberangkatan peserta magang ke Jepang', 'title_ja' => '日本へ出発する実習生', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/1MhgB6a9EhmTc2YajhbWkQisU1jPoQHcDK15rjTCPWCNPz35G3-1693883590.jpg'],
            ['slug' => 'wawancara', 'title_id' => 'Wawancara peserta', 'title_ja' => '参加者の面接', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg'],
            ['slug' => 'peserta', 'title_id' => 'Peserta bersama tim LPK', 'title_ja' => '研修生とスタッフ', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg'],
            ['slug' => 'kunjungan', 'title_id' => 'Kunjungan dan penyerahan dokumen', 'title_ja' => '訪問と書類の授受', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna04.jpg'],
            ['slug' => 'tim', 'title_id' => 'Tim LPK Kizuna Wawonii', 'title_ja' => 'LPKキズナ・ワウォニのスタッフ', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/kizuna0.jpg'],
            ['slug' => 'pengajar', 'title_id' => 'Pengajar dan staf', 'title_ja' => '講師と職員', 'image' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna02.jpg'],
        ];

        foreach ($items as $index => $item) {
            $gallery = Gallery::query()->firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'title_id' => $item['title_id'],
                    'title_ja' => $item['title_ja'],
                    'sort' => $index,
                    'is_published' => true,
                ],
            );

            $gallery->photos()->firstOrCreate(
                ['path' => $item['image']],
                ['sort' => 0, 'is_cover' => true],
            );
        }
    }
}
