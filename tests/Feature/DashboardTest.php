<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/dashboard')->assertStatus(200);
    }

    public function test_dashboard_menampilkan_pengguna_blog_dan_pengunjung(): void
    {
        Post::query()->create([
            'slug' => 'tulisan-uji',
            'title_id' => 'Tulisan uji dashboard',
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        $this->get('/')->assertOk();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Total pengguna')
            ->assertSee('Total blog')
            ->assertSee('Total pengunjung')
            ->assertSee('Tulisan uji dashboard')
            ->assertSee('Update blog')
            ->assertViewHas('postCount', 1)
            ->assertViewHas('visitorCount', 1);
    }

    public function test_dashboard_tidak_menghitung_super_admin(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('userCount', 3);
    }
}
