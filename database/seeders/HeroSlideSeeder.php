<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $copy = [
            'title_id' => 'Dari Kendari, bekerja di Jepang',
            'title_ja' => "クンダリから、\n日本の職場へ",
            'description_id' => 'Kizuna berarti ikatan. Kami melatih bahasa, keterampilan, dan budaya kerja, lalu mendampingi peserta sampai di tempat kerjanya di Jepang.',
            'description_ja' => '「絆」を名前に掲げ、日本語・技能・職場文化を教え、日本の職場に慣れるまで一人ひとりに寄り添います。',
            'button_label_id' => 'Konsultasi lewat WhatsApp',
            'button_label_ja' => 'WhatsAppで相談する',
            'button_url' => 'https://wa.me/6285266668894',
            'is_published' => true,
        ];

        $images = [
            ['https://kizunawawonii.id/wp-content/uploads/2025/08/1MhgB6a9EhmTc2YajhbWkQisU1jPoQHcDK15rjTCPWCNPz35G3-1693883590.jpg', 0.6, 0.45],
            ['https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg', 0.5, 0.4],
            ['https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg', 0.4, 0.4],
            ['https://kizunawawonii.id/wp-content/uploads/2025/08/kizuna0.jpg', 0.5, 0.4],
        ];

        foreach ($images as $index => [$path, $focusX, $focusY]) {
            HeroSlide::query()->firstOrCreate(
                ['image_path' => $path],
                [
                    ...$copy,
                    'focus_x' => $focusX,
                    'focus_y' => $focusY,
                    'sort' => $index,
                ],
            );
        }
    }
}
