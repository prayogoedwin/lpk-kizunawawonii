<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SeoSetting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_beranda_memakai_judul_dan_meta_bahasa_indonesia(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>'.e(SeoSetting::defaults()['title']).'</title>', false)
            ->assertSee('name="description" content="'.e(SeoSetting::defaults()['description']).'"', false)
            ->assertSee('name="keywords"', false)
            ->assertSee('og:locale" content="id_ID"', false);
    }

    public function test_admin_mengubah_seo_dan_cache_ikut_berubah(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.seo.update'), [
                'site_name' => 'LPK Kizuna',
                'title' => 'Judul baru beranda',
                'description' => 'Deskripsi baru dari admin.',
                'keywords' => 'magang, kendari',
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Pengaturan SEO disimpan.');

        $cached = Cache::get(SeoSetting::CACHE_KEY);

        $this->assertSame('Judul baru beranda', $cached['title']);

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Judul baru beranda</title>', false)
            ->assertSee('Deskripsi baru dari admin.', false)
            ->assertDontSee(SeoSetting::defaults()['title'], false);

        $page = Page::query()->create([
            'type' => 'custom',
            'slug' => 'legalitas-seo',
            'title_id' => 'Legalitas',
            'title_ja' => '許認可',
            'is_published' => true,
            'sort' => 1,
        ]);

        $this->get('/'.$page->slug)
            ->assertOk()
            ->assertSee('<title>Legalitas | LPK Kizuna</title>', false)
            ->assertSee('name="description" content="Deskripsi baru dari admin."', false);
    }

    public function test_admin_bisa_membersihkan_cache(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        Cache::forever('penanda-uji', 'masih-ada');

        $this->actingAs($admin)
            ->post(route('admin.seo.cache.clear'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Cache dibersihkan.');

        $this->assertNull(Cache::get('penanda-uji'));
        $this->assertSame(SeoSetting::defaults()['title'], Cache::get(SeoSetting::CACHE_KEY)['title']);
    }
}
