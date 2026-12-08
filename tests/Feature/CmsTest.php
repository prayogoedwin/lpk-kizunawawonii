<?php

namespace Tests\Feature;

use App\Models\AlurStep;
use App\Models\ContactSetting;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PartnerCampus;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            CmsSeeder::class,
        ]);
    }

    public function test_beranda_menampilkan_menu_tetap(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Dari Kendari, bekerja di Jepang')
            ->assertSee('Program')
            ->assertSee('Kontak');
    }

    public function test_halaman_tetap_bisa_dibuka(): void
    {
        $this->get('/program')->assertOk()->assertSee('Magang Jepang');
        $this->get('/beranda')->assertOk()->assertSee('Dari Kendari, bekerja di Jepang');
    }

    public function test_halaman_tetap_tidak_bisa_dihapus(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $page = Page::query()->where('slug', 'profil')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.pages.index'))
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('status', 'Halaman tetap tidak bisa dihapus.');

        $this->assertTrue(Page::query()->where('slug', 'profil')->exists());
    }

    public function test_admin_membuat_dan_menghapus_halaman_dinamis(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title_id' => 'Beasiswa',
                'title_ja' => '奨学金',
                'slug' => 'beasiswa',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $page = Page::query()->where('slug', 'beasiswa')->first();

        $this->assertNotNull($page);
        $this->assertFalse($page->is_locked);
        $this->assertSame(Page::TYPE_CUSTOM, $page->type);

        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee(route('home'))
            ->assertSee(route('site.page', 'beasiswa'))
            ->assertSee('Salin');

        $this->get('/beasiswa')->assertOk()->assertSee('Beasiswa');

        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'));

        $this->assertFalse(Page::query()->where('slug', 'beasiswa')->exists());
    }

    public function test_halaman_dinamis_menampilkan_berkas_sebagai_iframe(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title_id' => 'Legalitas uji',
                'slug' => 'legalitas-uji',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $page = Page::query()->where('slug', 'legalitas-uji')->firstOrFail();
        $section = $page->sections()->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title_id' => 'Legalitas uji',
                'slug' => 'legalitas-uji',
                'is_published' => '1',
                'sections' => [
                    $section->id => [
                        'heading_id' => 'Izin S.O',
                        'body_id' => 'Keputusan direktur.',
                        'file' => UploadedFile::fake()->create('izin.pdf', 120, 'application/pdf'),
                    ],
                ],
            ])
            ->assertRedirect(route('admin.pages.edit', $page));

        $this->assertNotNull($section->fresh()->file_path);

        $this->get('/legalitas-uji')
            ->assertOk()
            ->assertSee('Izin S.O')
            ->assertSee('Keputusan direktur.')
            ->assertSee('<iframe', false)
            ->assertSee('Unduh berkas')
            ->assertSee('footer-logo.webp', false)
            ->assertSee('LPK Kizuna Wawonii Indonesia')
            ->assertSee('© 2019–2026 LPK Kizuna Wawonii')
            ->assertSee('許認可情報');
    }

    public function test_menu_bawaan_tidak_bisa_dihapus_dan_bisa_dijadikan_submenu(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $program = Menu::query()->where('label_id', 'Program')->firstOrFail();
        $profil = Menu::query()->where('label_id', 'Profil')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee('Menu baru')
            ->assertDontSee('Generate Google Translate');

        $this->actingAs($admin)
            ->get(route('admin.menus.edit', $program))
            ->assertOk()
            ->assertSee('Generate Google Translate');

        $this->actingAs($admin)
            ->delete(route('admin.menus.destroy', $program))
            ->assertSessionHas('status', 'Menu bawaan tidak bisa dihapus.');

        $this->assertTrue(Menu::query()->whereKey($program->id)->exists());

        $this->actingAs($admin)
            ->put(route('admin.menus.update', $profil), [
                'label_id' => 'Profil',
                'label_ja' => 'プロフィール',
                'page_id' => $profil->page_id,
                'parent_id' => $program->id,
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.menus.edit', $profil));

        $this->assertSame($program->id, $profil->fresh()->parent_id);
    }

    public function test_menu_tanpa_halaman_bisa_punya_url(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.menus.store'), [
                'label_id' => 'WhatsApp',
                'label_ja' => 'ワッツアップ',
                'url' => 'https://wa.me/6285266668894',
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.menus.index'));

        $menu = Menu::query()->where('label_id', 'WhatsApp')->first();

        $this->assertNotNull($menu);
        $this->assertNull($menu->page_id);
        $this->assertSame('https://wa.me/6285266668894', $menu->url);
        $this->assertTrue($menu->opensInNewTab());

        $this->actingAs($admin)
            ->get(route('admin.menus.create'))
            ->assertOk()
            ->assertSee('URL');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('https://wa.me/6285266668894', false);
    }

    public function test_terjemahan_tanpa_api_key_memakai_endpoint_publik(): void
    {
        config(['services.google.translate_key' => null]);

        Http::fake([
            'clients5.google.com/*' => Http::response(['テスト']),
        ]);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->postJson(route('admin.translate'), [
                'text' => 'Tes',
                'source' => 'id',
                'target' => 'ja',
            ])
            ->assertOk()
            ->assertJson(['translation' => 'テスト']);
    }

    public function test_tombol_terjemahan_mengisi_teks_jepang(): void
    {
        config(['services.google.translate_key' => 'test-key']);

        Http::fake([
            'translation.googleapis.com/*' => Http::response([
                'data' => [
                    'translations' => [
                        ['translatedText' => 'こんにちは'],
                    ],
                ],
            ]),
        ]);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->postJson(route('admin.translate'), [
                'text' => 'Halo',
                'source' => 'id',
                'target' => 'ja',
            ])
            ->assertOk()
            ->assertJson(['translation' => 'こんにちは']);
    }

    public function test_urutan_menu_bergeser_lewat_post(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $blog = Menu::query()->where('label_id', 'Blog')->firstOrFail();
        $kontak = Menu::query()->where('label_id', 'Kontak')->firstOrFail();
        $blogSort = $blog->sort;

        $this->actingAs($admin)
            ->post(route('admin.menus.move', [$blog, 'down']))
            ->assertRedirect();

        $this->assertSame($kontak->sort, $blog->fresh()->sort);
        $this->assertSame($blogSort, $kontak->fresh()->sort);
    }

    public function test_tamu_tidak_bisa_membuka_admin_halaman(): void
    {
        $this->get(route('admin.pages.index'))->assertRedirect(route('login'));
    }

    public function test_blog_dibuka_sebagai_daftar_post(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $blog = Page::query()->where('slug', 'blog')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Program pemagangan ke Jepang')
            ->assertDontSee('Bagian pemagangan');

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', $blog))
            ->assertRedirect(route('admin.posts.index'));
    }

    public function test_admin_bisa_menambah_post_dan_tampil_di_beranda(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title_id' => 'Jadwal pelatihan Desember',
                'title_ja' => '12月の研修日程',
                'excerpt_id' => 'Pendaftaran dibuka minggu depan.',
                'body_id' => "Kelas pagi mulai pukul delapan.\n\n# Tempat\n\nKampus Puwatu.",
                'published_at' => '2026-12-08',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title_id', 'Jadwal pelatihan Desember')->first();

        $this->assertNotNull($post);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jadwal pelatihan Desember')
            ->assertSee('Pendaftaran dibuka minggu depan.')
            ->assertSee('Kampus Puwatu.');
    }

    public function test_program_dan_alur_bisa_ditambah_dan_diurutkan(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', Page::query()->where('slug', 'program')->firstOrFail()))
            ->assertRedirect(route('admin.programs.index'));

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', Page::query()->where('slug', 'alur')->firstOrFail()))
            ->assertRedirect(route('admin.alur.index'));

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), [
                'title_id' => 'Program tambahan',
                'title_ja' => '追加プログラム',
                'excerpt_id' => 'Ringkasan program tambahan.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.programs.index'));

        $this->actingAs($admin)
            ->post(route('admin.alur.store'), [
                'title_id' => 'Kepulangan',
                'title_ja' => '帰国',
                'body_id' => 'Peserta kembali setelah kontrak selesai.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.alur.index'));

        $seleksi = AlurStep::query()->where('slug', 'seleksi')->firstOrFail();
        $pelatihan = AlurStep::query()->where('slug', 'pelatihan')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.alur.move', [$seleksi, 'down']))
            ->assertRedirect();

        $this->assertSame($pelatihan->sort, $seleksi->fresh()->sort);
        $this->assertSame(0, $pelatihan->fresh()->sort);

        $this->get('/')
            ->assertOk()
            ->assertSee('Program tambahan')
            ->assertSee('Ringkasan program tambahan.')
            ->assertSee('Kepulangan')
            ->assertSee('Peserta kembali setelah kontrak selesai.')
            ->assertSee('Magang Jepang (Ginou Jisshu)');
    }

    public function test_galeri_punya_banyak_foto_dan_satu_cover(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', Page::query()->where('slug', 'galeri')->firstOrFail()))
            ->assertRedirect(route('admin.galleries.index'));

        $this->actingAs($admin)
            ->post(route('admin.galleries.store'), [
                'title_id' => 'Album uji',
                'title_ja' => 'テストアルバム',
                'photos' => [
                    UploadedFile::fake()->image('satu.jpg'),
                    UploadedFile::fake()->image('dua.jpg'),
                ],
                'is_published' => '1',
            ]);

        $gallery = Gallery::query()->where('title_id', 'Album uji')->first();

        $this->assertNotNull($gallery);
        $this->assertCount(2, $gallery->photos);
        $this->assertSame(1, $gallery->photos()->where('is_cover', true)->count());

        $second = $gallery->photos()->where('is_cover', false)->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.galleries.update', $gallery), [
                'title_id' => 'Album uji',
                'cover' => $second->id,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.galleries.edit', $gallery));

        $this->assertTrue($second->fresh()->is_cover);
        $this->assertSame(1, $gallery->photos()->where('is_cover', true)->count());

        $this->get('/')
            ->assertOk()
            ->assertSee('Album uji')
            ->assertSee('Keberangkatan peserta magang ke Jepang')
            ->assertSee('data-photos', false);
    }

    public function test_slider_kampus_dan_kontak_bisa_diedit(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.slides.store'), [
                'image' => UploadedFile::fake()->image('hero.jpg'),
                'title_id' => 'Slide tanpa tombol',
                'description_id' => 'Hanya judul dan deskripsi.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.slides.index'));

        $plain = HeroSlide::query()->where('title_id', 'Slide tanpa tombol')->first();
        $this->assertNotNull($plain);
        $this->assertFalse($plain->hasButton());

        $this->actingAs($admin)
            ->post(route('admin.partners.store'), [
                'name_id' => 'Universitas Uji',
                'name_ja' => 'テスト大学',
                'city_id' => 'Kendari',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.partners.index'));

        $this->assertNotNull(PartnerCampus::query()->where('name_id', 'Universitas Uji')->first());

        $this->actingAs($admin)
            ->put(route('admin.contact.update'), [
                'heading_id' => 'Hubungi kami',
                'phone_label' => '0812-0000-1111',
                'phone_href' => 'tel:+6281200001111',
                'organization' => 'LPK Kizuna Wawonii Indonesia',
                'address_id' => 'Alamat baru untuk footer',
                'copyright' => '© Uji',
                'email' => 'kizuna.wawonii.indonesia01@gmail.com',
                'whatsapp_label_id' => 'Kirim WhatsApp',
                'whatsapp_url' => 'https://wa.me/6285266668894',
            ])
            ->assertRedirect(route('admin.contact.edit'));

        $this->assertSame('0812-0000-1111', ContactSetting::query()->first()->phone_label);

        $home = $this->get('/')->assertOk();
        $home->assertSee('Slide tanpa tombol');
        $home->assertSee('Universitas Uji');
        $home->assertSee('Universitas Halu Oleo');
        $home->assertSee('0812-0000-1111');
        $home->assertSee('Alamat baru untuk footer');
        $home->assertSee('Dari Kendari, bekerja di Jepang');
        $home->assertDontSee('>Slide tanpa tombol</span></a>');
    }
}
