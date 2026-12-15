<?php

namespace Tests;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function recordCheckIn(User $user): Attendance
    {
        return Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => now()->format('H:i:s'),
            'status' => 'present',
        ]);
    }
}
