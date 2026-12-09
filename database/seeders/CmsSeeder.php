<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $sort = 0;

        foreach ($this->pages() as $definition) {
            $page = Page::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'type' => $definition['type'],
                    'title_id' => $definition['title_id'],
                    'title_ja' => $definition['title_ja'],
                    'is_locked' => true,
                    'is_published' => true,
                    'sort' => $sort,
                ],
            );

            foreach ($definition['sections'] as $index => $section) {
                PageSection::query()->firstOrCreate(
                    [
                        'page_id' => $page->id,
                        'key' => $section['key'],
                    ],
                    [
                        'sort' => $index,
                        'is_locked' => true,
                        'heading_id' => $section['heading_id'] ?? null,
                        'heading_ja' => $section['heading_ja'] ?? null,
                        'note_id' => $section['note_id'] ?? null,
                        'note_ja' => $section['note_ja'] ?? null,
                        'body_id' => $section['body_id'] ?? null,
                        'body_ja' => $section['body_ja'] ?? null,
                        'image_url' => $section['image_url'] ?? null,
                    ],
                );
            }

            Menu::query()->firstOrCreate(
                [
                    'page_id' => $page->id,
                    'parent_id' => null,
                ],
                [
                    'label_id' => $definition['title_id'],
                    'label_ja' => $definition['title_ja'],
                    'sort' => $sort,
                    'is_locked' => true,
                    'is_visible' => true,
                ],
            );

            $sort++;
        }

        $this->call([
            PostSeeder::class,
            ProgramSeeder::class,
            AlurStepSeeder::class,
            GallerySeeder::class,
            HeroSlideSeeder::class,
            PartnerCampusSeeder::class,
            ContactSettingSeeder::class,
            SeoSettingSeeder::class,
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function pages(): array
    {
        return [
            [
                'type' => 'beranda',
                'slug' => 'beranda',
                'title_id' => 'Beranda',
                'title_ja' => 'ホーム',
                'sections' => [
                    [
                        'key' => 'hero',
                        'heading_id' => 'Dari Kendari, bekerja di Jepang',
                        'heading_ja' => 'クンダリから、日本の職場へ',
                        'body_id' => 'Kizuna berarti ikatan. Kami melatih bahasa, keterampilan, dan budaya kerja, lalu mendampingi peserta sampai di tempat kerjanya di Jepang.',
                        'body_ja' => '「絆」を名前に掲げ、日本語・技能・職場文化を教え、日本の職場に慣れるまで一人ひとりに寄り添います。',
                    ],
                ],
            ],
            [
                'type' => 'program',
                'slug' => 'program',
                'title_id' => 'Program',
                'title_ja' => 'プログラム',
                'sections' => [
                    [
                        'key' => 'magang',
                        'heading_id' => 'Magang Jepang (Ginou Jisshu)',
                        'heading_ja' => '技能実習',
                        'note_id' => 'Usia 18–28 tahun, D3/sarjana maksimal 29',
                        'note_ja' => '18〜28歳（短大・大卒は29歳まで）',
                        'body_id' => 'Belajar sambil bekerja di perusahaan Jepang untuk lulusan SMA/SMK, D3, dan sarjana.',
                        'body_ja' => '高校・専門高校・短大・大学の卒業者が、日本の企業で働きながら技能を学びます。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg',
                    ],
                    [
                        'key' => 'internship',
                        'heading_id' => 'Internship kampus',
                        'heading_ja' => '大学インターンシップ',
                        'note_id' => '1 tahun, mahasiswa aktif semester 4–6',
                        'note_ja' => '1年間、4〜6学期の在学生',
                        'body_id' => 'Magang di perusahaan permesinan Jepang. Kegiatan dapat dikonversi menjadi SKS sesuai aturan kampus.',
                        'body_ja' => '日本の機械関連企業でのインターンシップです。大学の規定により単位に認定されます。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna04.jpg',
                    ],
                    [
                        'key' => 'tokutei',
                        'heading_id' => 'Tokutei Ginou',
                        'heading_ja' => '特定技能',
                        'note_id' => 'Hingga 5 tahun, bahasa Jepang minimal N4',
                        'note_ja' => '最長5年、日本語N4以上',
                        'body_id' => 'Bekerja dengan visa keterampilan khusus, termasuk bagi eks magang yang ingin kembali ke Jepang.',
                        'body_ja' => '特定技能の在留資格で働きます。元技能実習生の再渡航も支援します。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg',
                    ],
                    [
                        'key' => 'bahasa',
                        'heading_id' => 'Belajar bahasa Jepang',
                        'heading_ja' => '日本語研修',
                        'note_id' => 'Target N4 sampai N3',
                        'note_ja' => 'N4〜N3を目標',
                        'body_id' => 'Bahasa dan budaya kerja Jepang sebagai bekal sebelum ujian, wawancara, dan keberangkatan.',
                        'body_ja' => '試験・面接・渡航に備えて、日本語と日本の職場文化を学びます。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Bahasa-Jepang01.png',
                    ],
                ],
            ],
            [
                'type' => 'alur',
                'slug' => 'alur',
                'title_id' => 'Alur',
                'title_ja' => '参加の流れ',
                'sections' => [
                    ['key' => 'seleksi', 'heading_id' => 'Seleksi', 'heading_ja' => '選考', 'body_id' => 'Pendaftaran, berkas, tes dasar, dan wawancara.', 'body_ja' => '申込、書類審査、基礎テスト、面接。'],
                    ['key' => 'pelatihan', 'heading_id' => 'Pelatihan', 'heading_ja' => '研修', 'body_id' => 'Bahasa Jepang, budaya kerja, dan keterampilan teknis.', 'body_ja' => '日本語、職場文化、専門技能。'],
                    ['key' => 'ujian', 'heading_id' => 'Ujian dan dokumen', 'heading_ja' => '試験・書類', 'body_id' => 'Persiapan ujian, paspor, dan visa.', 'body_ja' => '試験対策、パスポート、ビザ。'],
                    ['key' => 'berangkat', 'heading_id' => 'Keberangkatan', 'heading_ja' => '渡航', 'body_id' => 'Penempatan di perusahaan mitra di Jepang.', 'body_ja' => '日本の提携企業へ配属。'],
                    ['key' => 'damping', 'heading_id' => 'Pendampingan', 'heading_ja' => '定着支援', 'body_id' => 'Bantuan adaptasi selama di tempat kerja.', 'body_ja' => '現地での適応をサポート。'],
                ],
            ],
            [
                'type' => 'persyaratan',
                'slug' => 'persyaratan',
                'title_id' => 'Persyaratan',
                'title_ja' => '応募条件',
                'sections' => [
                    [
                        'key' => 'syarat',
                        'heading_id' => 'Persyaratan magang',
                        'heading_ja' => '技能実習の応募条件',
                        'body_id' => "Lulusan SMA/SMK usia 18–28 tahun, atau D3/sarjana usia maksimal 29 tahun\nSehat, tinggi badan minimal 160 cm, berat badan proporsional\nTidak bertato dan tidak bertindik, termasuk bekasnya\nLulus tes karakter, IQ, fisik, dan pemeriksaan kesehatan\nTes fisik: lari 3 km maksimal 15 menit, push up 35 kali, sit up 25 kali\nIzin orang tua bermeterai\nTidak pernah terlibat kasus kepolisian\nBelum pernah ke Jepang dengan visa magang",
                        'body_ja' => "高校・専門高校卒は18〜28歳、短大・大卒は29歳まで\n健康で身長160cm以上、標準的な体重\nタトゥー・ピアス（痕を含む）がないこと\n適性・IQ・体力・健康診断に合格すること\n体力テスト: 3km走15分以内、腕立て35回、腹筋25回\n保護者の同意書（収入印紙付き）\n犯罪歴がないこと\n技能実習ビザでの渡日歴がないこと",
                    ],
                ],
            ],
            [
                'type' => 'profil',
                'slug' => 'profil',
                'title_id' => 'Profil',
                'title_ja' => '紹介',
                'sections' => [
                    [
                        'key' => 'visi',
                        'heading_id' => 'Visi',
                        'heading_ja' => 'ビジョン',
                        'body_id' => 'Menjadi lembaga pelatihan kerja terdepan dan terpercaya dalam mencetak sumber daya manusia unggul, berkarakter, dan berdaya saing global.',
                        'body_ja' => '人格と世界で競える力を備えた人材を育てる、最も信頼される職業訓練機関を目指します。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/kizuna0.jpg',
                    ],
                    [
                        'key' => 'misi',
                        'heading_id' => 'Misi',
                        'heading_ja' => '使命',
                        'body_id' => "Pelatihan bahasa, keterampilan, dan budaya kerja sesuai standar industri Jepang\nMembekali peserta agar mampu bersaing di dunia kerja global\nKerja sama dengan perusahaan, kampus, dan organisasi di Jepang dan Indonesia\nProgram yang legal, transparan, dan beretika\nDisiplin, tanggung jawab, kerja sama, dan kejujuran\nPendampingan dari seleksi sampai adaptasi di tempat kerja",
                        'body_ja' => "日本の産業基準に沿った日本語・技能・職場文化の研修\n世界で通用する人材の育成\n日本とインドネシアの企業・大学・団体との連携\n適法で透明性のある、倫理的な運営\n規律・責任感・協調性・誠実さの育成\n選考から就労先での適応までの一貫した支援",
                    ],
                ],
            ],
            [
                'type' => 'galeri',
                'slug' => 'galeri',
                'title_id' => 'Galeri',
                'title_ja' => 'ギャラリー',
                'sections' => [
                    ['key' => 'berangkat', 'heading_id' => 'Keberangkatan peserta magang ke Jepang', 'heading_ja' => '日本へ出発する実習生', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/1MhgB6a9EhmTc2YajhbWkQisU1jPoQHcDK15rjTCPWCNPz35G3-1693883590.jpg'],
                    ['key' => 'wawancara', 'heading_id' => 'Wawancara peserta', 'heading_ja' => '参加者の面接', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg'],
                    ['key' => 'peserta', 'heading_id' => 'Peserta bersama tim LPK', 'heading_ja' => '研修生とスタッフ', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg'],
                    ['key' => 'kunjungan', 'heading_id' => 'Kunjungan dan penyerahan dokumen', 'heading_ja' => '訪問と書類の授受', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna04.jpg'],
                    ['key' => 'tim', 'heading_id' => 'Tim LPK Kizuna Wawonii', 'heading_ja' => 'LPKキズナ・ワウォニのスタッフ', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/kizuna0.jpg'],
                    ['key' => 'pengajar', 'heading_id' => 'Pengajar dan staf', 'heading_ja' => '講師と職員', 'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna02.jpg'],
                ],
            ],
            [
                'type' => 'blog',
                'slug' => 'blog',
                'title_id' => 'Blog',
                'title_ja' => 'ブログ',
                'sections' => [
                    [
                        'key' => 'pemagangan',
                        'heading_id' => 'Program pemagangan ke Jepang',
                        'heading_ja' => '日本への技能実習プログラム',
                        'note_id' => '13 Agustus 2025',
                        'note_ja' => '2025年8月13日',
                        'body_id' => 'Dua jalur magang ke Jepang, siapa yang bisa ikut, dan syarat yang perlu disiapkan.',
                        'body_ja' => '日本で実習する2つの方法と、対象者・応募条件をご紹介します。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/1MhgB6a9EhmTc2YajhbWkQisU1jPoQHcDK15rjTCPWCNPz35G3-1693883590.jpg',
                    ],
                    [
                        'key' => 'tokutei',
                        'heading_id' => 'Sekilas tentang Tokutei Ginou',
                        'heading_ja' => '特定技能について',
                        'note_id' => '11 Agustus 2025',
                        'note_ja' => '2025年8月11日',
                        'body_id' => 'Visa kerja untuk tenaga terampil: perbedaan tipe 1 dan 2, syarat, dan keuntungannya.',
                        'body_ja' => '特定技能1号と2号の違い、条件、メリットを説明します。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg',
                    ],
                    [
                        'key' => 'internship',
                        'heading_id' => 'Program internship bersama LPK Kizuna Wawonii',
                        'heading_ja' => 'LPKキズナ・ワウォニのインターンシップ',
                        'note_id' => '11 Agustus 2025',
                        'note_ja' => '2025年8月11日',
                        'body_id' => 'Magang 1 tahun di industri permesinan Jepang yang diakui sebagai SKS.',
                        'body_ja' => '単位として認定される、日本の機械産業での1年間の実習です。',
                        'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg',
                    ],
                ],
            ],
            [
                'type' => 'kontak',
                'slug' => 'kontak',
                'title_id' => 'Kontak',
                'title_ja' => 'お問い合わせ',
                'sections' => [
                    [
                        'key' => 'hubungi',
                        'heading_id' => 'Hubungi kami',
                        'heading_ja' => 'お問い合わせ',
                        'note_id' => 'Senin–Jumat, 08.00–16.00 WITA',
                        'note_ja' => '月〜金 8:00〜16:00（インドネシア中部時間）',
                        'body_id' => "Tanyakan jadwal pelatihan, biaya, atau program yang cocok untuk Anda.\nTelepon: 0852-6666-8894\nWhatsApp: https://wa.me/6285266668894\nEmail: kizuna.wawonii.indonesia01@gmail.com\nAlamat: Puwatu, Kendari 93114, Sulawesi Tenggara",
                        'body_ja' => "研修日程、費用、プログラムの選び方など、お気軽にご相談ください。\n電話: 0852-6666-8894\nWhatsApp: https://wa.me/6285266668894\nメール: kizuna.wawonii.indonesia01@gmail.com\n所在地: インドネシア 南東スラウェシ州クンダリ市プワトゥ 93114",
                    ],
                ],
            ],
        ];
    }
}
