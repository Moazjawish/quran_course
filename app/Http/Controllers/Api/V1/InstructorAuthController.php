<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstructorAuthRequest;
use App\Http\Resources\V1\InstructorResource;
use App\Models\Instructor;
use App\Notifications\InstructorPasswordNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class InstructorAuthController extends Controller
{
    public function login(InstructorAuthRequest $request)
    {
        $validated  = $request->all();
        $instructor = Instructor::where('email', $validated['email'])->first();
        if(!$instructor || !Hash::check($validated['password'], $instructor->password))
        {
            throw ValidationException::withMessages([
                'error' => ['المعلومات غير صحيحة'],
            ]);
        }
        return response()->json([
            'instructor' => new InstructorResource($instructor),
            'token' => $instructor->createToken('instructor_token' , ['role:instructor'])->plainTextToken,
            'message' => 'login succeessfully'
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return[
            'message' => $request->user()->name .' instructor Logged out successfully',
        ];
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $instructor = Instructor::where('email', $request->email)->first();
        if (!$instructor) {
            return response()->json(['message' => 'instructor not found'], 404);
        }
        $otp = rand(100000, 999999);
        $instructor->reset_otp = $otp;
        $instructor->otp_expires_at = Carbon::now()->addMinutes(10);
        $instructor->otp_verified_at = null;
        $instructor->save();
        $instructor->notify(new InstructorPasswordNotification($otp));
        $request->session()->put('password_reset_email', $instructor->email);
        return response()->json(['message' => 'OTP sent to your email.']);
    }


    public function checkOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string'
        ]);
        $email = $request->email;
        if (!$email) {
            return response()->json(['message' => 'Email required.'], 400);
        }
        $instructor = Instructor::where('email', $email)->first();
        if (!$instructor ||!$instructor->reset_otp ||$instructor->reset_otp !== $request->otp ||now()->greaterThan($instructor->otp_expires_at))
        {
            return response()->json(['message' => 'Invalid or expired OTP.'], 400);
        }
        $instructor->otp_verified_at = now();
        $instructor->save();
        return response()->json(['message' => 'OTP is valid.']);
    }


    // user click the link that send in email
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:5|confirmed'
        ]);
        $email = $request->email;
        if (!$email)
        {
            return response()->json(['message' => 'Email required.'], 400);
        }
        $instructor = Instructor::where('email', $email)->first();
        if (!$instructor ||!$instructor->otp_verified_at ||Carbon::parse($instructor->otp_verified_at)->addMinutes(10)->isPast())
        {
            return response()->json(['message' => 'OTP verification expired or invalid.'], 403);
        }
        $instructor->password = Hash::make($request->password);
        $instructor->reset_otp = null;
        $instructor->otp_expires_at = null;
        $instructor->otp_verified_at = null;
        $instructor->save();
        $request->session()->forget('password_reset_email');
        return response()->json(['message' => 'Password reset successfully.']);
    }


}
