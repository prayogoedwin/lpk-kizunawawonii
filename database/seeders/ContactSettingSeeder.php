<?php

namespace Database\Seeders;

use App\Models\ContactSetting;
use Illuminate\Database\Seeder;

class ContactSettingSeeder extends Seeder
{
    public function run(): void
    {
        $contact = ContactSetting::query()->first() ?? ContactSetting::query()->create([
            'heading_id' => 'Hubungi kami',
            'heading_ja' => 'お問い合わせ',
            'intro_id' => 'Tanyakan jadwal pelatihan, biaya, atau program yang cocok untuk Anda.',
            'intro_ja' => '研修日程、費用、プログラムの選び方など、お気軽にご相談ください。',
            'phone_label' => '0852-6666-8894',
            'phone_href' => 'tel:+6285266668894',
            'hours_id' => 'Senin–Jumat, 08.00–16.00 WITA',
            'hours_ja' => '月〜金 8:00〜16:00(インドネシア中部時間)',
            'whatsapp_label_id' => 'Kirim WhatsApp',
            'whatsapp_label_ja' => 'WhatsAppを送る',
            'whatsapp_url' => 'https://wa.me/6285266668894',
            'email' => 'kizuna.wawonii.indonesia01@gmail.com',
            'email_label_id' => 'Kirim email',
            'email_label_ja' => 'メールを送る',
            'organization' => 'LPK Kizuna Wawonii Indonesia',
            'address_id' => 'Puwatu, Kendari 93114, Sulawesi Tenggara',
            'address_ja' => 'インドネシア 南東スラウェシ州クンダリ市プワトゥ 93114',
            'copyright' => '© 2019–2026 LPK Kizuna Wawonii',
        ]);

        $links = [
            ['label_id' => 'Legalitas', 'label_ja' => '許認可情報', 'url' => 'https://kizunawawonii.id/legalitas/'],
            ['label_id' => 'Galeri', 'label_ja' => 'ギャラリー', 'url' => '#galeri'],
        ];

        foreach ($links as $index => $link) {
            $contact->links()->firstOrCreate(
                ['url' => $link['url']],
                [...$link, 'sort' => $index],
            );
        }
    }
}
