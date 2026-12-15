<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttendanceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_must_check_in_before_accessing_features_and_check_out_before_logout(): void
    {
        $user = User::factory()->create();
        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk();

        $this->withToken($login->json('token'))
            ->getJson('/api/customers')
            ->assertForbidden()
            ->assertJsonPath('code', 'attendance_required');

        $this->withToken($login->json('token'))
            ->postJson('/api/auth/logout')
            ->assertUnprocessable()
            ->assertJsonPath('code', 'attendance_checkout_required');

        $this->withToken($login->json('token'))
            ->postJson('/api/auth/attendance/check-in')
            ->assertCreated()
            ->assertJsonPath('attendance.user_id', $user->id);

        $this->withToken($login->json('token'))
            ->getJson('/api/customers')
            ->assertOk();

        $this->withToken($login->json('token'))
            ->postJson('/api/auth/attendance/check-out')
            ->assertOk();

        $this->withToken($login->json('token'))
            ->getJson('/api/customers')
            ->assertForbidden()
            ->assertJsonPath('code', 'attendance_completed');

        $this->withToken($login->json('token'))
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->assertNotNull(Attendance::first()->check_out_time);

        $relogin = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('attendance_reentry', false);
        Auth::forgetGuards();

        $this->withToken($relogin->json('token'))
            ->getJson('/api/customers')
            ->assertForbidden()
            ->assertJsonPath('code', 'attendance_completed');
    }

    public function test_login_does_not_automatically_check_in(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_owner_can_reenter_after_logout_on_the_same_day(): void
    {
        $this->assertManagerCanReenterAfterLogout('owner');
    }

    public function test_admin_can_reenter_after_logout_on_the_same_day(): void
    {
        $this->assertManagerCanReenterAfterLogout('admin');
    }

    private function assertManagerCanReenterAfterLogout(string $roleName): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']));

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk();
        $token = $login->json('token');
        Auth::forgetGuards();

        $this->withToken($token)
            ->postJson('/api/auth/attendance/check-in')
            ->assertCreated();
        $this->withToken($token)
            ->postJson('/api/auth/attendance/check-out')
            ->assertOk();
        $this->withToken($token)
            ->getJson('/api/customers')
            ->assertForbidden()
            ->assertJsonPath('code', 'attendance_completed');
        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $relogin = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('attendance_reentry', true);
        $reentryToken = $relogin->json('token');
        Auth::forgetGuards();

        $this->withToken($reentryToken)
            ->getJson('/api/auth/attendance/today')
            ->assertOk()
            ->assertJsonPath('can_reenter', true);
        $this->withToken($reentryToken)
            ->getJson('/api/customers')
            ->assertOk();
        $this->withToken($reentryToken)
            ->postJson('/api/auth/logout')
            ->assertOk();
    }
}
