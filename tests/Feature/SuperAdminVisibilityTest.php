<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_tidak_melihat_akun_dan_role_super_admin(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $superAdmin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
        $role = Role::query()->where('name', Role::SUPER_ADMIN)->firstOrFail();
        $permission = Permission::query()->where('name', 'view-users')->firstOrFail();

        $this->actingAs($admin)
            ->getJson(route('users.index'))
            ->assertOk()
            ->assertJsonMissing(['email' => 'superadmin@example.com'])
            ->assertJsonFragment(['email' => 'admin@example.com']);

        $this->actingAs($admin)
            ->getJson(route('roles.index'))
            ->assertOk()
            ->assertJsonMissing(['name' => Role::SUPER_ADMIN])
            ->assertJsonFragment(['name' => 'admin']);

        $this->actingAs($admin)->get(route('users.show', $superAdmin))->assertNotFound();
        $this->actingAs($admin)->get(route('users.edit', $superAdmin))->assertNotFound();
        $this->actingAs($admin)->get(route('roles.show', $role))->assertNotFound();
        $this->actingAs($admin)->get(route('roles.edit', $role))->assertNotFound();

        $this->actingAs($admin)
            ->get(route('users.create'))
            ->assertOk()
            ->assertDontSee(Role::SUPER_ADMIN);

        $this->actingAs($admin)
            ->get(route('permissions.show', $permission))
            ->assertOk()
            ->assertDontSee(Role::SUPER_ADMIN)
            ->assertSee('admin');
    }

    public function test_super_admin_melihat_akun_dan_role_super_admin(): void
    {
        $superAdmin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
        $role = Role::query()->where('name', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($superAdmin)
            ->getJson(route('users.index'))
            ->assertOk()
            ->assertJsonFragment(['email' => 'superadmin@example.com']);

        $this->actingAs($superAdmin)
            ->getJson(route('roles.index'))
            ->assertOk()
            ->assertJsonFragment(['name' => Role::SUPER_ADMIN]);

        $this->actingAs($superAdmin)->get(route('users.show', $superAdmin))->assertOk();
        $this->actingAs($superAdmin)->get(route('roles.show', $role))->assertOk()->assertSee(Role::SUPER_ADMIN);

        $this->actingAs($superAdmin)
            ->get(route('users.create'))
            ->assertOk()
            ->assertSee(Role::SUPER_ADMIN);
    }

    public function test_admin_tidak_bisa_menempelkan_role_super_admin(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
        $role = Role::query()->where('name', Role::SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->put(route('users.update', $editor), [
                'name' => $editor->name,
                'email' => $editor->email,
                'roles' => [$role->id],
            ])
            ->assertNotFound();

        $this->assertFalse($editor->fresh()->isSuperAdmin());
    }
}
