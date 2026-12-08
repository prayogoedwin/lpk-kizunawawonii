<?php

namespace Database\Seeders;

use App\Models\AlurStep;
use Illuminate\Database\Seeder;

class AlurStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            ['slug' => 'seleksi', 'title_id' => 'Seleksi', 'title_ja' => '選考', 'body_id' => 'Pendaftaran, berkas, tes dasar, dan wawancara.', 'body_ja' => '申込、書類審査、基礎テスト、面接。'],
            ['slug' => 'pelatihan', 'title_id' => 'Pelatihan', 'title_ja' => '研修', 'body_id' => 'Bahasa Jepang, budaya kerja, dan keterampilan teknis.', 'body_ja' => '日本語、職場文化、専門技能。'],
            ['slug' => 'ujian', 'title_id' => 'Ujian dan dokumen', 'title_ja' => '試験・書類', 'body_id' => 'Persiapan ujian, paspor, dan visa.', 'body_ja' => '試験対策、パスポート、ビザ。'],
            ['slug' => 'berangkat', 'title_id' => 'Keberangkatan', 'title_ja' => '渡航', 'body_id' => 'Penempatan di perusahaan mitra di Jepang.', 'body_ja' => '日本の提携企業へ配属。'],
            ['slug' => 'damping', 'title_id' => 'Pendampingan', 'title_ja' => '定着支援', 'body_id' => 'Bantuan adaptasi selama di tempat kerja.', 'body_ja' => '現地での適応をサポート。'],
        ];

        foreach ($steps as $index => $step) {
            AlurStep::query()->firstOrCreate(
                ['slug' => $step['slug']],
                $step + ['sort' => $index, 'is_published' => true],
            );
        }
    }
}
