<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class AttendanceAccess
{
    public const REENTRY_ABILITY = 'attendance:reentry';

    public static function userMayReenter(User $user, ?Attendance $attendance): bool
    {
        return $attendance !== null
            && $attendance->check_in_time !== null
            && $attendance->check_out_time !== null
            && ($user->isOwner() || $user->isAdmin());
    }

    public static function requestMayReenter(Request $request, ?Attendance $attendance): bool
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();

        return $user !== null
            && self::userMayReenter($user, $attendance)
            && $token instanceof PersonalAccessToken
            && in_array(self::REENTRY_ABILITY, $token->abilities, true);
    }
}
