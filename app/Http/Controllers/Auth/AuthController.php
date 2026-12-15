<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\AttendanceAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Masuk ke akun pengguna.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(
                ['message' => 'Invalid credentials'],
                401
            );
        }

        // Hapus token yang masih aktif
        $user->tokens()->delete();

        DB::transaction(function () use ($user, $request) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'login',
                'description' => 'Login berhasil',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();
        $abilities = ['*'];
        $attendanceReentry = AttendanceAccess::userMayReenter($user, $attendance);

        if ($attendanceReentry) {
            $abilities[] = AttendanceAccess::REENTRY_ABILITY;
        }

        $token = $user->createToken('auth_token', $abilities, now()->addHours(8))->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => new UserResource($user),
            'attendance_reentry' => $attendanceReentry,
        ]);
    }

    /**
     * Mengambil data pengguna yang sedang masuk.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
        ]);
    }

    /**
     * Keluar dari akun pengguna.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if (!$attendance || !$attendance->check_out_time) {
            return response()->json([
                'message' => 'Silakan absen pulang sebelum keluar dari aplikasi.',
                'code' => 'attendance_checkout_required',
            ], 422);
        }

        DB::transaction(function () use ($user, $request) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'description' => 'Logout berhasil',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $user->currentAccessToken()->delete();
        });

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Memperbarui token akses.
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();
        $attendanceReentry = AttendanceAccess::requestMayReenter($request, $attendance);
        $user->tokens()->delete();

        $abilities = ['*'];

        if ($attendanceReentry) {
            $abilities[] = AttendanceAccess::REENTRY_ABILITY;
        }

        $token = $user->createToken('auth_token', $abilities, now()->addHours(8))->plainTextToken;

        return response()->json([
            'message' => 'Token refreshed',
            'token' => $token,
        ]);
    }

    /**
     * Memperbarui profil pengguna.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'username' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Memperbarui kata sandi pengguna.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json(
                ['message' => 'Current password is incorrect'],
                422
            );
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return response()->json([
            'message' => 'Password updated successfully',
        ]);
    }
}
