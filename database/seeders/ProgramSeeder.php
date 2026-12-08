<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->programs() as $index => $program) {
            Program::query()->firstOrCreate(
                ['slug' => $program['slug']],
                $program + ['sort' => $index, 'is_published' => true],
            );
        }
    }

    /**
     * @return list<array<string, string>>
     */
    private function programs(): array
    {
        return [
            [
                'slug' => 'magang',
                'title_id' => 'Magang Jepang (Ginou Jisshu)',
                'title_ja' => '技能実習',
                'excerpt_id' => 'Belajar sambil bekerja di perusahaan Jepang untuk lulusan SMA/SMK, D3, dan sarjana.',
                'excerpt_ja' => '高校・専門高校・短大・大学の卒業者が、日本の企業で働きながら技能を学びます。',
                'note_id' => 'Usia 18–28 tahun, D3/sarjana maksimal 29',
                'note_ja' => '18〜28歳(短大・大卒は29歳まで)',
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/wawancara.jpg',
                'image_alt' => 'Wawancara peserta / 面接の様子',
                'body_id' => <<<'TXT'
Ginou Jisshu (技能実習) adalah program magang untuk anak muda usia 18–28 tahun. Peserta belajar sambil bekerja langsung di perusahaan Jepang.

# Persyaratan

- Lulusan SMA/SMK usia 18–28 tahun, atau D3/sarjana usia maksimal 29 tahun
- Sehat, tinggi badan minimal 160 cm, berat badan proporsional
- Tidak bertato dan tidak bertindik, termasuk bekasnya
- Lulus tes karakter, IQ, fisik, dan pemeriksaan kesehatan
- Lari 3 km maksimal 15 menit, push up 35 kali, sit up 25 kali
- Izin orang tua yang ditandatangani di atas meterai
- Tidak pernah terlibat kasus kepolisian
- Belum pernah ke Jepang dengan visa magang

# Alur

1. Seleksi: pendaftaran, berkas, tes, dan wawancara
1. Pelatihan bahasa, budaya kerja, dan keterampilan
1. Pengurusan paspor, visa, dan dokumen lain
1. Keberangkatan dan pendampingan di Jepang
TXT,
                'body_ja' => <<<'TXT'
技能実習は、18〜28歳の若者を対象としたプログラムです。日本の企業で実際に働きながら技能を学びます。

# 応募条件

- 高校・専門高校卒は18〜28歳、短大・大卒は29歳まで
- 健康で身長160cm以上、標準的な体重
- タトゥー・ピアス(痕を含む)がないこと
- 適性・IQ・体力・健康診断に合格すること
- 3km走15分以内、腕立て35回、腹筋25回
- 保護者が署名した同意書(収入印紙付き)
- 犯罪歴がないこと
- 技能実習ビザでの渡日歴がないこと

# 流れ

1. 選考:申込、書類、テスト、面接
1. 日本語・職場文化・技能の研修
1. パスポート・ビザなどの手続き
1. 渡航と現地での支援
TXT,
            ],
            [
                'slug' => 'internship',
                'title_id' => 'Internship kampus',
                'title_ja' => '大学インターンシップ',
                'excerpt_id' => 'Magang di perusahaan permesinan Jepang. Kegiatan dapat dikonversi menjadi SKS sesuai aturan kampus.',
                'excerpt_ja' => '日本の機械関連企業でのインターンシップです。大学の規定により単位に認定されます。',
                'note_id' => '1 tahun, mahasiswa aktif semester 4–6',
                'note_ja' => '1年間、4〜6学期の在学生',
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna04.jpg',
                'image_alt' => 'Kerja sama lembaga / 提携の様子',
                'body_id' => <<<'TXT'
Program 1 tahun (2 semester) bagi mahasiswa aktif semester 4–6 dari kampus mitra, melalui skema Merdeka Belajar Kampus Merdeka (MBKM). Penempatannya di perusahaan permesinan Jepang.

# Bidang

Manufaktur, perakitan, perawatan mesin, CNC, pengelasan, dan mesin presisi.

# Manfaat

- Dapat dikonversi menjadi SKS (setara 20–40 SKS) sesuai aturan kampus
- Pengalaman kerja nyata dengan standar industri Jepang
- Kemampuan teknis, disiplin, dan komunikasi lintas budaya
- Peluang kembali bekerja di Jepang setelah lulus

# Tahapan

1. <b>Seleksi:</b> pendaftaran, berkas, tes kemampuan dasar, dan wawancara.
1. <b>Pelatihan pramagang:</b> bahasa Jepang minimal N4, budaya kerja, dan teknis.
1. <b>Keberangkatan:</b> penempatan di perusahaan mitra bidang permesinan.
1. <b>Magang 1 tahun:</b> bekerja sesuai jadwal perusahaan, dengan laporan dan evaluasi berkala.
1. <b>Sertifikat:</b> dari perusahaan Jepang, serta pengakuan SKS oleh kampus.
TXT,
                'body_ja' => <<<'TXT'
提携大学の4〜6学期の在学生を対象とした、1年間(2学期)のプログラムです。インドネシアのMBKM制度を利用し、日本の機械関連企業で実習します。

# 分野

製造、組立、保守、CNC加工、溶接、精密機械。

# メリット

- 大学の規定により単位認定(20〜40単位相当)
- 日本の産業基準での実務経験
- 専門技能、規律、異文化コミュニケーション力
- 卒業後に日本で就労する可能性

# 流れ

1. <b>選考:</b>申込、書類審査、基礎テスト、面接
1. <b>事前研修:</b>日本語(N4以上)、職場文化、専門技能
1. <b>渡航:</b>機械分野の提携企業へ配属
1. <b>1年間の実習:</b>企業の勤務日程で就業し、定期的に報告・評価
1. <b>修了:</b>企業の修了証と大学の単位認定
TXT,
            ],
            [
                'slug' => 'tokutei-ginou',
                'title_id' => 'Tokutei Ginou',
                'title_ja' => '特定技能',
                'excerpt_id' => 'Bekerja dengan visa keterampilan khusus, termasuk bagi eks magang yang ingin kembali ke Jepang.',
                'excerpt_ja' => '特定技能の在留資格で働きます。元技能実習生の再渡航も支援します。',
                'note_id' => 'Hingga 5 tahun, bahasa Jepang minimal N4',
                'note_ja' => '最長5年、日本語N4以上',
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Kizuna03.jpg',
                'image_alt' => 'Peserta dan tim LPK / 研修生とスタッフ',
                'body_id' => <<<'TXT'
Tokutei Ginou atau Specified Skilled Worker (SSW) adalah izin tinggal untuk bekerja di sektor yang kekurangan tenaga kerja di Jepang. Program ini juga terbuka bagi eks magang yang ingin kembali bekerja di Jepang.

# Dua kategori

- <b>Tipe 1 (SSW-1):</b> masa kerja maksimal 5 tahun dan tidak dapat membawa keluarga.
- <b>Tipe 2 (SSW-2):</b> untuk keterampilan lebih tinggi. Masa tinggal dapat diperpanjang dan dapat membawa keluarga.

# Contoh bidang kerja

Perawatan lansia, kebersihan gedung, manufaktur dan permesinan, konstruksi, perkapalan, perbaikan mobil, penerbangan, perhotelan, pertanian, perikanan, produksi makanan, dan restoran.

# Persyaratan

- Usia minimal 18 tahun, sehat jasmani dan rohani
- Bahasa Jepang minimal JLPT N4 atau NAT-TEST level 4
- Lulus ujian keterampilan bidang yang dipilih
- Tidak memiliki catatan kriminal
- Paspor, ijazah, serta sertifikat pelatihan dan hasil ujian

# Alur

1. Pendaftaran dan seleksi awal
1. Pelatihan bahasa Jepang, rata-rata 6–12 bulan
1. Pelatihan teknis sesuai bidang
1. Ujian bahasa dan ujian keterampilan
1. Wawancara dengan perusahaan Jepang
1. Pengurusan visa
1. Orientasi budaya, hukum, dan etika kerja
1. Keberangkatan sesuai kontrak kerja, umumnya 3–5 tahun
TXT,
                'body_ja' => <<<'TXT'
特定技能は、日本で人手が不足している分野で働くための在留資格です。元技能実習生の再就労も支援しています。

# 2つの区分

- <b>特定技能1号:</b>在留は通算5年まで。家族の帯同はできません。
- <b>特定技能2号:</b>より熟練した技能が対象。在留期間を更新でき、家族の帯同も可能です。

# 主な分野

介護、ビルクリーニング、製造・機械、建設、造船、自動車整備、航空、宿泊、農業、漁業、飲食料品製造、外食。

# 応募条件

- 18歳以上で心身ともに健康
- JLPT N4またはNAT-TEST 4級以上
- 希望分野の技能試験に合格
- 犯罪歴がないこと
- パスポート、卒業証書、研修修了証、試験結果

# 流れ

1. 申込・一次選考
1. 日本語研修(平均6〜12か月)
1. 分野別の技能研修
1. 日本語試験・技能試験
1. 日本企業との面接
1. ビザの手続き
1. 文化・法律・職場マナーの事前研修
1. 雇用契約(通常3〜5年)に基づき渡航
TXT,
            ],
            [
                'slug' => 'bahasa-jepang',
                'title_id' => 'Belajar bahasa Jepang',
                'title_ja' => '日本語研修',
                'excerpt_id' => 'Bahasa dan budaya kerja Jepang sebagai bekal sebelum ujian, wawancara, dan keberangkatan.',
                'excerpt_ja' => '試験・面接・渡航に備えて、日本語と日本の職場文化を学びます。',
                'note_id' => 'Target N4 sampai N3',
                'note_ja' => 'N4〜N3を目標',
                'image_url' => 'https://kizunawawonii.id/wp-content/uploads/2025/08/Bahasa-Jepang01.png',
                'image_alt' => '日本語',
                'body_id' => <<<'TXT'
Pelatihan bahasa sebagai bekal sebelum bekerja di Jepang. Targetnya level N4 sampai N3, sesuai kebutuhan program yang dituju.

# Yang dipelajari

- Bahasa Jepang untuk ujian JLPT atau NAT-TEST
- Persiapan wawancara dengan perusahaan Jepang
- Budaya, hukum, dan etika kerja di Jepang

# Lama belajar

Untuk jalur Tokutei Ginou, rata-rata 6–12 bulan.
TXT,
                'body_ja' => <<<'TXT'
日本で働く前に必要な日本語を学びます。希望プログラムに合わせ、N4〜N3を目標とします。

# 学習内容

- JLPT・NAT-TEST対策の日本語
- 日本企業との面接対策
- 日本の文化・法律・職場マナー

# 期間

特定技能の場合、平均6〜12か月です。
TXT,
            ],
        ];
    }
}
