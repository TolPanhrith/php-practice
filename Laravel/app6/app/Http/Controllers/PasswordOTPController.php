<?php

namespace App\Http\Controllers;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOTP;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordOTPController extends Controller
{
    //verify OTP
    public function send(Request $request)
    {
        $validate = $request->validate([
            'email' => ['required', 'email']
        ]);

        $user = User::where('email', $validate['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email'
            ], 404);
        }

        // Generate 6-digit OTP
        $otp = random_int(100000, 999999);

        // Delete previous OTP
        PasswordOTP::where('email', $user->email)->delete();

        // Store hashed OTP
        PasswordOTP::create([
            'email' => $user->email,
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(5)
        ]);

        // Send email
        Mail::to($user->email)->send(
            new PasswordOtpMail($otp, $user->name)
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'data' => [
                'email' => $user->email,
                'expired_in' => 300,
            ]
        ]);
    }

    //verify OTP 
    public function verify(Request $request){
        //Validate the user's input
        //This checks the data sent from the frontend
//         test@gmail.com 
        $validate= $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6']
        ]);

        //Find the OTP record
        //This searches the PasswordOTP database table
        $otpRecord = PasswordOTP::where(
            'email', $validate['email']
            )->latest()->first();
        //This code checks whether the OTP record does not exist.
        //It sends a JSON response back to the frontend.
        if(!$otpRecord){
            return response()->json([
                'success' => false,
                'message' => 'OTP not found. Please request a new OTP'
            ],422);
        }

        // check expiration
        // 10:30 > 10:25
        //     ↓
        //     TRUE
        //     ↓
        //     OTP expired
        if(now()->greaterThan($otpRecord->expires_at)){
            $otpRecord->delete();
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired. Please request a new OTP'
            ],422);
        }

        //check OTP 
        if(!Hash::check($validate['otp'], $otpRecord->otp)){
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP'
            ],422);
        }

        // OTP is valid
        $otpRecord->delete();
        //create temporary reset token 
        $resetToken = bin2hex(random_bytes(32));
        random_bytes(32);

        // Generates 32 random bytes.
        // bin2hex()
        // Converts those bytes into hexadecimal characters.
        // So you get something like:
        // a8f42c9d7e...   ← random token

        // OTP = used to verify the user's identity
        // Reset token = used to allow the user to reset the password


        //put(key,value,expiration)
        // Cache::put() is a method provided by Laravel's Cache facade
        //Cache::put() means save data temporarily in Laravel's cache.
        Cache::put(
            'password_reset:' .$resetToken,
            $validate['email'],
            now()->addMinutes(10)
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
            'data' => [
                'reset_token' => $resetToken,
                'expires_at'=> 600,
                //10 minutes × 60 seconds = 600 seconds
            ]
        ]);
    }

    // reset password
    public function reset(Request $request){
        $validate = $request->validate([
            'reset_token' => ['required','string'],
            'password' => [
                'required',
                'confirmed', 
                'min:6',
                'confirmed'],
        ]);

        $email=Cache::get(
            'password_reset:' . $validate['reset_token']
        );
        if(!$email){
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token'
            ], 422);
        };

        $user=User::where('email', $email)->first();

        if(!$user){
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($validate['password'])
        ]);
        //Delete token after successfully reset
        Cache::forget('password_reset:' . $validate['reset_token']);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);

    }

}
