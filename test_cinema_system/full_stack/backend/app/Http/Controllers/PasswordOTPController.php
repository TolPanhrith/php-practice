<?php

namespace App\Http\Controllers;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOTP;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordOTPController extends Controller
{
    /**
     * Send OTP
     */
    public function send(Request $request)
    {
        $validate = $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Find user
        $user = User::where('email', $validate['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email',
            ], 404);
        }

        // Generate 6-digit OTP
        $otp = random_int(100000, 999999);

        // Delete old OTP
        PasswordOTP::where('email', $user->email)->delete();

        // Save new OTP
        PasswordOTP::create([
            'email' => $user->email,
            'otp' => Hash::make((string) $otp),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send email
        Mail::to($user->email)->send(
            new PasswordOtpMail(
                $user->name,
                $otp
            )
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'data' => [
                'email' => $user->email,
                'expired_in' => 300,
            ],
        ]);
    }

    /**
     * Verify OTP
     */
    public function verify(Request $request)
    {
        $validate = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        // Find OTP using email
        $otpRecord = PasswordOTP::where(
            'email',
            $validate['email']
        )->latest()->first();

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'OTP not found. Please request a new OTP',
            ], 422);
        }

        // Check expiration
        if (now()->greaterThan($otpRecord->expires_at)) {

            $otpRecord->delete();

            return response()->json([
                'success' => false,
                'message' => 'OTP has expired. Please request a new OTP',
            ], 422);
        }

        // Check OTP
        if (!Hash::check(
            (string) $validate['otp'],
            $otpRecord->otp
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP',
            ], 422);
        }

        // OTP is correct
        $otpRecord->delete();

        // Generate reset token
        $resetToken = bin2hex(random_bytes(32));

        // Save reset token in cache for 10 minutes
        Cache::put(
            'password_reset:' . $resetToken,
            $validate['email'],
            now()->addMinutes(10)
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
            'data' => [
                'reset_token' => $resetToken,
                'expires_in' => 600,
            ],
        ]);
    }

    /**
     * Reset password
     */
    public function reset(Request $request)
    {
        $validate = $request->validate([
            'reset_token' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                'min:6',
            ],
        ]);

        // Get email from cache
        $email = Cache::get(
            'password_reset:' . $validate['reset_token']
        );

        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Reset token is invalid or has expired. Please request a new OTP',
            ], 422);
        }

        // Find user
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validate['password']),
        ]);

        // Delete reset token
        Cache::forget(
            'password_reset:' . $validate['reset_token']
        );

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully',
        ]);
    }
}
