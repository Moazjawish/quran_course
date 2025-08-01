<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentAuthRequest;
use App\Http\Resources\V1\StudentResource;
use App\Models\Student;
use App\Notifications\StudentResetPasswordNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class StudentAuthController extends Controller
{
    public function login(StudentAuthRequest $request)
    {
        $validated = $request->all();
        $student = Student::where('email', $validated['email'])->first();
        if(!$student || !Hash::check($validated['password'], $student->password))
        {
            throw ValidationException::withMessages([
                'email' => ['المعلومات غير صحيحة'],
            ]);
        }
        return response()->json([
            'student' =>new StudentResource($student),
            'token' => $student->createToken('student_token', ['rule:student'])->plainTextToken,
            'message' => 'Login successfully'
        ]);

    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return [
            'message' => $request->user()->name .' logout successfuly',
        ];
    }
    // ............
    // ............

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $student = Student::where('email', $request->email)->first();
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $otp = rand(100000, 999999);
        $student->reset_otp = $otp;
        $student->otp_expires_at = Carbon::now()->addMinutes(10);
        $student->otp_verified_at = null; // reset previous OTP state
        $student->save();
        $student->notify(new StudentResetPasswordNotification($otp));
        $request->session()->put('password_reset_email', $student->email);
        return response()->json(['message' => 'OTP sent to your email.']);
    }


    public function checkOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string',
            'email' => 'required|string|email',
        ]);
        $email = $request->email;
        if (!$email) {
            return response()->json(['message' => 'Email not found in session.'], 400);
        }
        $student = Student::where('email', $email)->first();
        if (!$student ||!$student->reset_otp ||$student->reset_otp !== $request->otp ||now()->greaterThan($student->otp_expires_at))
        {
            return response()->json(['message' => 'Invalid or expired OTP.'], 400);
        }
        $student->otp_verified_at = now();
        $student->save();
        return response()->json(['message' => 'OTP is valid.']);
    }


    // user click the link that send in email
    public function resetPassword(Request $request)
    {
        $request->validate(['password' => 'required|string|min:5|confirmed','email' => 'required|string|email']);
        // $email = $request->session()->get('password_reset_email');
        $email = $request->email;
        if (!$email)
        {
            return response()->json(['message' => 'Email session expired.'], 400);
        }
        $student = Student::where('email', $email)->first();
        if (!$student ||!$student->otp_verified_at ||Carbon::parse($student->otp_verified_at)->addMinutes(10)->isPast())
        {
            return response()->json(['message' => 'OTP verification expired or invalid.'], 403);
        }
        $student->password = Hash::make($request->password);
        $student->reset_otp = null;
        $student->otp_expires_at = null;
        $student->otp_verified_at = null;
        $student->save();
        // ✅ Optional: clear session
        $request->session()->forget('password_reset_email');
        return response()->json(['message' => 'Password reset successfully.']);
    }


}
