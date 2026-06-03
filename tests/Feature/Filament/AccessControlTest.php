<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Permissions\Pages\CreatePermission;
use App\Filament\Resources\Permissions\Pages\ListPermissions;
use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('Administrator');

        $this->actingAs($admin);

        return $admin;
    }

    public function test_admin_can_list_roles(): void
    {
        $this->actingAsAdmin();

        Livewire::test(ListRoles::class)
            ->assertOk()
            ->assertCanSeeTableRecords(Role::all());
    }

    public function test_admin_can_create_role_with_permissions(): void
    {
        $this->actingAsAdmin();
        $permission = Permission::where('name', 'media.view')->firstOrFail();

        Livewire::test(CreateRole::class)
            ->fillForm([
                'name' => 'Editor',
                'guard_name' => 'web',
                'permissions' => [$permission->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $role = Role::where('name', 'Editor')->firstOrFail();
        $this->assertTrue($role->hasPermissionTo('media.view'));
    }

    public function test_admin_can_sync_permissions_when_editing_role(): void
    {
        $this->actingAsAdmin();
        $role = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
        $permission = Permission::where('name', 'users.view')->firstOrFail();

        Livewire::test(EditRole::class, ['record' => $role->id])
            ->fillForm(['permissions' => [$permission->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($role->fresh()->hasPermissionTo('users.view'));
    }

    public function test_admin_can_list_and_create_permissions(): void
    {
        $this->actingAsAdmin();

        Livewire::test(ListPermissions::class)
            ->assertOk()
            ->assertCanSeeTableRecords(Permission::all());

        Livewire::test(CreatePermission::class)
            ->fillForm([
                'name' => 'reports.view',
                'guard_name' => 'web',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('permissions', ['name' => 'reports.view']);
    }

    public function test_admin_can_assign_roles_to_user(): void
    {
        $this->actingAsAdmin();
        $user = User::factory()->create();
        $managerRole = Role::where('name', 'Manager')->firstOrFail();

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->fillForm(['roles' => [$managerRole->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($user->fresh()->hasRole('Manager'));
    }

    public function test_user_password_is_hashed_on_create(): void
    {
        $this->actingAsAdmin();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'New User',
                'email' => 'new@example.com',
                'password' => 'secret-password',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    public function test_editing_user_without_password_keeps_existing_one(): void
    {
        $this->actingAsAdmin();
        $user = User::factory()->create(['password' => Hash::make('original-password')]);

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->fillForm(['name' => 'Renamed', 'password' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));
    }

    public function test_user_without_permission_cannot_access_access_control(): void
    {
        $user = User::factory()->create();
        $user->assignRole('User');
        $this->actingAs($user);

        $this->assertFalse(RoleResource::canAccess());
    }

    public function test_admin_can_access_access_control(): void
    {
        $this->actingAsAdmin();

        $this->assertTrue(RoleResource::canAccess());
    }
}
