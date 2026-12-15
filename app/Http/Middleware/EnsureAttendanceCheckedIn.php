<?php

namespace App\Http\Middleware;

use App\Models\Attendance;
use App\Support\AttendanceAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAttendanceCheckedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $attendance = Attendance::query()
            ->where('user_id', $request->user()->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if (AttendanceAccess::requestMayReenter($request, $attendance)) {
            return $next($request);
        }

        if (!$attendance || !$attendance->check_in_time || $attendance->check_out_time) {
            return response()->json([
                'message' => $attendance?->check_out_time
                    ? 'Absensi pulang sudah tercatat. Silakan keluar dari aplikasi.'
                    : 'Silakan absen masuk sebelum mengakses fitur.',
                'code' => $attendance?->check_out_time ? 'attendance_completed' : 'attendance_required',
            ], 403);
        }

        return $next($request);
    }
}
