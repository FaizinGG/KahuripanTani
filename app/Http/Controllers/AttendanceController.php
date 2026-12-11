<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Support\AttendanceAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function today(Request $request): JsonResponse
    {
        $attendance = $this->todayAttendance($request);

        return response()->json([
            'attendance' => $attendance,
            'can_reenter' => AttendanceAccess::requestMayReenter($request, $attendance),
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $attendance = DB::transaction(function () use ($request) {
            $attendance = $this->todayAttendance($request, true);

            if ($attendance) {
                return null;
            }

            return Attendance::create([
                'user_id' => $request->user()->id,
                'attendance_date' => now()->toDateString(),
                'check_in_time' => now()->format('H:i:s'),
                'status' => 'present',
            ]);
        });

        if (!$attendance) {
            return response()->json([
                'message' => 'Absensi masuk hari ini sudah tercatat.',
                'code' => 'attendance_already_started',
            ], 409);
        }

        return response()->json([
            'message' => 'Absensi masuk berhasil.',
            'attendance' => $attendance,
        ], 201);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $attendance = DB::transaction(function () use ($request) {
            $attendance = $this->todayAttendance($request, true);

            if (!$attendance || !$attendance->check_in_time || $attendance->check_out_time) {
                return null;
            }

            $attendance->check_out_time = now()->format('H:i:s');
            $start = strtotime($attendance->check_in_time);
            $end = strtotime($attendance->check_out_time);
            $attendance->work_hours = max(0, (int) round(($end - $start) / 60));
            $attendance->save();

            return $attendance;
        });

        if (!$attendance) {
            return response()->json([
                'message' => 'Absensi masuk belum tercatat atau absensi pulang sudah dilakukan.',
                'code' => 'attendance_not_active',
            ], 409);
        }

        return response()->json([
            'message' => 'Absensi pulang berhasil.',
            'attendance' => $attendance,
        ]);
    }

    private function todayAttendance(Request $request, bool $lock = false): ?Attendance
    {
        $query = Attendance::query()
            ->where('user_id', $request->user()->id)
            ->whereDate('attendance_date', now()->toDateString());

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }
}
