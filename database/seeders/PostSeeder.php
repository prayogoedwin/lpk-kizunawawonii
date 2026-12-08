<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            Post::query()->firstOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function posts(): array
    {
        return [
            [
                'slug' => 'pemagangan',
                'title_id' => 'Program pemagangan ke Jepang',
                'title_ja' => '日本への技能実習プログラム',
                'excerpt_id' => 'Dua jalur magang ke Jepang, siapa yang bisa ikut, dan syarat yang perlu disiapkan.',
                'excerpt_ja' => '日本で実習する2つの方法と、対象者・応募条件をご紹介します。',
                'body_id' => <<<'TXT'
Ada dua jalur magang ke Jepang di LPK Kizuna Wawonii: Ginou Jisshu untuk pemuda-pemudi, dan internship untuk mahasiswa.

# Ginou Jisshu (技能実習)

Program magang bagi pemuda-pemudi usia 18 sampai 28 tahun.

# Internship

Program 1 tahun (2 semester) untuk mahasiswa aktif semester 4–6. Pelatihan dan pekerjaan berjalan terpadu, dengan bimbingan instruktur atau pekerja yang lebih berpengalaman di perusahaan Jepang.

# Persyaratan umum Ginou Jisshu

- Lulusan SMA/SMK usia 18–28 tahun, atau D3/sarjana usia maksimal 29 tahun
- Sehat, tinggi badan minimal 160 cm, berat badan proporsional
- Tidak bertato dan tidak bertindik, termasuk bekasnya
- Lulus tes karakter, IQ, fisik, dan pemeriksaan kesehatan
- Lari 3 km maksimal 15 menit, push up 35 kali, sit up 25 kali
- Izin orang tua yang ditandatangani di atas meterai
- Tidak pernah terlibat kasus kepolisian
- Belum pernah ke Jepang dengan visa magang
TXT,
                'body_ja' => <<<'TXT'
当校から日本で実習するには、若者向けの技能実習と、学生向けのインターンシップの2つの道があります。

# 技能実習

18〜28歳の若者を対象としたプログラムです。

# インターンシップ

4〜6学期の在学生を対象とした、1年間(2学期)のプログラムです。日本企業の指導員や経験豊富な社員のもとで、研修と実務を一体的に行います。

# 技能実習の応募条件

- 高校・専門高校卒は18〜28歳、短大・大卒は29歳まで
- 健康で身長160cm以上、標準的な体重
- タトゥー・ピアス(痕を含む)がないこと
- 適性・IQ・体力・健康診断に合格すること
- 3km走15分以内、腕立て35回、腹筋25回
- 保護者が署名した同意書(収入印紙付き)
- 犯罪歴がないこと
- 技能実習ビザでの渡日歴がないこと
TXT,
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/1MhgB6a9EhmTc2YajhbWkQisU1jPoQHcDK15rjTCPWCNPz35G3-1693883590.jpg',
                'published_at' => '2025-08-13',
                'is_published' => true,
            ],
            [
                'slug' => 'tokutei-ginou',
                'title_id' => 'Sekilas tentang Tokutei Ginou',
                'title_ja' => '特定技能について',
                'excerpt_id' => 'Visa kerja untuk tenaga terampil: perbedaan tipe 1 dan 2, syarat, dan keuntungannya.',
                'excerpt_ja' => '特定技能1号と2号の違い、条件、メリットを説明します。',
                'body_id' => <<<'TXT'
Tokutei Ginou (特定技能) adalah visa kerja dari pemerintah Jepang untuk tenaga kerja asing dengan keterampilan khusus. Pekerja mendapat kontrak yang jelas dan hak yang setara dengan pekerja Jepang.

# Dua kategori

- <b>Tipe 1 (SSW-1):</b> masa kerja maksimal 5 tahun dan tidak dapat membawa keluarga.
- <b>Tipe 2 (SSW-2):</b> untuk keterampilan lebih tinggi. Masa tinggal dapat diperpanjang dan dapat membawa keluarga.

# Syarat umum

- Lulus ujian keterampilan sesuai bidang pekerjaan
- Bahasa Jepang minimal setara JLPT N4 untuk SSW-1
- Eks magang dapat dibebaskan dari sebagian ujian

# Keuntungan

- Gaji sesuai standar pekerja Jepang
- Karier jangka panjang di Jepang
- Peluang membawa keluarga pada SSW-2

Peserta yang telah menyelesaikan magang berpeluang melanjutkan ke jalur ini.
TXT,
                'body_ja' => <<<'TXT'
特定技能は、専門的な技能を持つ外国人のための就労資格です。明確な雇用契約のもと、日本人と同等の権利が保障されます。

# 2つの区分

- <b>特定技能1号:</b>在留は通算5年まで。家族の帯同はできません。
- <b>特定技能2号:</b>より熟練した技能が対象。在留期間を更新でき、家族の帯同も可能です。

# 主な条件

- 分野別の技能試験に合格
- 1号はJLPT N4相当以上の日本語力
- 元技能実習生は試験の一部が免除される場合があります

# メリット

- 日本人と同等の給与水準
- 日本での長期的なキャリア
- 2号では家族の帯同も可能

実習を修了した方は、特定技能へ進む可能性が開けます。
TXT,
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg',
                'published_at' => '2025-08-11',
                'is_published' => true,
            ],
            [
                'slug' => 'internship',
                'title_id' => 'Program internship bersama LPK Kizuna Wawonii',
                'title_ja' => 'LPKキズナ・ワウォニのインターンシップ',
                'excerpt_id' => 'Magang 1 tahun di industri permesinan Jepang yang diakui sebagai SKS.',
                'excerpt_ja' => '単位として認定される、日本の機械産業での1年間の実習です。',
                'body_id' => <<<'TXT'
Merdeka Belajar Kampus Merdeka (MBKM) memberi mahasiswa kesempatan belajar di luar kampus. Salah satu bentuknya magang internasional, dan LPK Kizuna Wawonii menjembatani mahasiswa untuk magang di industri permesinan Jepang.

# Kegiatan selama 1 tahun

- Pelatihan prakeberangkatan: bahasa Jepang, etos kerja, dan teknis permesinan
- Penempatan di perusahaan mitra dengan pendampingan mentor
- Evaluasi dan sertifikasi setelah program selesai

# Keunggulan

- Diakui sebagai SKS sesuai ketentuan kampus
- Pengalaman kerja di lingkungan internasional
- Kemampuan bahasa Jepang di tempat kerja
- Peluang lanjut ke Tokutei Ginou
TXT,
                'body_ja' => <<<'TXT'
インドネシアのMBKMは、学生が学外で学べる制度です。当校はその一つである海外インターンシップを通じ、学生と日本の機械産業をつないでいます。

# 1年間の活動

- 渡航前研修:日本語、仕事への姿勢、機械の基礎
- 提携企業での実習と指導員によるサポート
- 修了後の評価と修了証

# 特長

- 大学の規定により単位として認定
- 国際的な環境での就業経験
- 職場で使える日本語力
- 特定技能へ進む可能性
TXT,
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg',
                'published_at' => '2025-08-11',
                'is_published' => true,
            ],
        ];
    }
}
