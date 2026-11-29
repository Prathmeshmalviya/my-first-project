<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;
use Tests\TestCase;

class PhaseOneFoundationTest extends TestCase
{
    use InteractsWithDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
    }

    public function test_admin_pages_redirect_unauthenticated_visitors_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirectToRoute('admin.login');
    }

    public function test_super_admin_can_sign_in_and_sign_out_with_activity_records(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['password' => 'Valid-password-123']);
        $role = Role::query()->where('name', Role::SUPER_ADMIN)->firstOrFail();
        $user->roles()->attach($role->getKey());

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'Valid-password-123',
        ])->assertRedirectToRoute('admin.dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'admin.login',
        ]);

        $this->post(route('admin.logout'))->assertRedirectToRoute('admin.login');

        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'admin.logout',
        ]);
    }

    public function test_user_without_an_admin_role_cannot_sign_in(): void
    {
        $user = User::factory()->create(['password' => 'Valid-password-123']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'Valid-password-123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseMissing('activity_logs', ['action' => 'admin.login']);
    }

    public function test_admin_login_requires_valid_credentials(): void
    {
        $this->get(route('admin.login'))->assertOk();

        $this->post(route('admin.login.store'), [
            'email' => 'not-an-email',
            'password' => '',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_only_super_admin_can_view_activity_logs(): void
    {
        $this->seed(DatabaseSeeder::class);
        foreach ([Role::EDITOR, Role::ENQUIRY_MANAGER] as $roleName) {
            $user = User::factory()->create();
            $role = Role::query()->where('name', $roleName)->firstOrFail();
            $user->roles()->attach($role->getKey());

            $this->actingAs($user)
                ->get(route('admin.activity-logs.index'))
                ->assertForbidden();
        }

        $superAdmin = User::factory()->create();
        $superAdminRole = Role::query()->where('name', Role::SUPER_ADMIN)->firstOrFail();
        $superAdmin->roles()->attach($superAdminRole->getKey());

        $this->actingAs($superAdmin)
            ->get(route('admin.activity-logs.index'))
            ->assertOk();
    }

    public function test_database_seeder_creates_only_phase_one_roles_and_branding_defaults(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('roles', 3);
        $this->assertDatabaseHas('roles', ['name' => Role::SUPER_ADMIN]);
        $this->assertDatabaseHas('roles', ['name' => Role::EDITOR]);
        $this->assertDatabaseHas('roles', ['name' => Role::ENQUIRY_MANAGER]);
        $this->assertDatabaseHas('site_settings', [
            'group' => 'branding',
            'key' => 'primary_color',
            'value' => '#0A4D9B',
        ]);
        $this->assertDatabaseCount('site_settings', 13);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);

        SiteSetting::query()
            ->where('group', 'branding')
            ->where('key', 'primary_color')
            ->update(['value' => '#123456']);

        $this->seed(SiteSettingSeeder::class);

        $this->assertDatabaseHas('site_settings', [
            'group' => 'branding',
            'key' => 'primary_color',
            'value' => '#123456',
        ]);
    }

    public function test_public_upload_storage_is_the_default_and_upload_directories_exist(): void
    {
        $this->assertSame('public', config('filesystems.default'));
        $this->assertSame(storage_path('app/public'), config('filesystems.disks.public.root'));
        $this->assertDirectoryExists(storage_path('app/public/uploads/media'));
        $this->assertDirectoryExists(storage_path('app/public/uploads/branding'));
        $this->assertDirectoryExists(public_path('storage'));
        $this->assertSame(
            realpath(storage_path('app/public')),
            realpath(public_path('storage')),
        );
    }
}
