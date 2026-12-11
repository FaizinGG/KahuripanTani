<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManagementModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_management_dashboard_stats(): void
    {
        $role = Role::firstOrCreate(['name' => 'owner'], ['display_name' => 'Owner']);
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->recordCheckIn($user);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/management/stats');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'stats',
                'users',
            ]);
    }

    public function test_non_admin_cannot_access_management_stats(): void
    {
        $role = Role::firstOrCreate(['name' => 'employee'], ['display_name' => 'Employee']);
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->recordCheckIn($user);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/management/stats');

        $response->assertStatus(403);
    }

    public function test_owner_can_create_cashier_account_and_gudang_role_is_rejected(): void
    {
        $role = Role::firstOrCreate(['name' => 'owner'], ['display_name' => 'Owner']);
        $owner = User::factory()->create();
        $owner->assignRole($role);
        $this->recordCheckIn($owner);

        $payload = [
            'name' => 'Nama Karyawan',
            'username' => '',
            'email' => 'karyawan@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '',
            'address' => '',
            'position' => '',
            'role' => 'gudang',
            'status' => 'active',
            'joined_at' => '',
        ];

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/management/users', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('role');

        Role::create(['name' => 'kasir', 'guard_name' => 'sanctum']);
        Role::create(['name' => 'employee', 'guard_name' => 'sanctum']);
        $payload['role'] = 'kasir';

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/management/users', $payload)
            ->assertCreated()
            ->assertJsonPath('user.username', 'nama-karyawan')
            ->assertJsonPath('user.roles.0.name', 'kasir');

        $this->assertDatabaseHas('roles', ['name' => 'kasir', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'employee', 'guard_name' => 'web']);
    }

    public function test_owner_can_edit_employee_account(): void
    {
        $ownerRole = Role::firstOrCreate(['name' => 'owner'], ['display_name' => 'Owner']);
        $owner = User::factory()->create();
        $owner->assignRole($ownerRole);
        $this->recordCheckIn($owner);

        $cashierRole = Role::firstOrCreate(['name' => 'kasir'], ['display_name' => 'Kasir']);
        $employee = User::factory()->create();
        $employee->assignRole($cashierRole);

        $this->actingAs($owner, 'sanctum')
            ->putJson('/api/management/users/' . $employee->id, [
                'name' => 'Nama Diperbarui',
                'email' => 'updated-employee@example.test',
                'position' => 'Kasir Senior',
                'status' => 'inactive',
                'role' => 'admin',
            ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Nama Diperbarui')
            ->assertJsonPath('user.roles.0.name', 'admin');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'email' => 'updated-employee@example.test',
            'position' => 'Kasir Senior',
            'status' => 'inactive',
        ]);
    }
}
