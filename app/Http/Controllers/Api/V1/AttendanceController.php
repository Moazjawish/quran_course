<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Attendance;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AttendanceResourse;
use App\Models\Lesson;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /*
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendance = Attendance::all();
        return response()->json([
            'attendance' =>  AttendanceResourse::collection($attendance)
        ]);
    }
    public function getLessonAttendances($lesson_id)
    {
        $lesson = Lesson::with(['attendances.students'])->findOrFail($lesson_id);
        return response()->json([
            'lesson' => $lesson->only(['id', 'lesson_title', 'lesson_date']),
            'attendances' => $lesson->attendances
        ]);
    }
    /*
     * Store a newly created resource in storage.
     */
    public function store($lesson_id)
{
    // Fetch the lesson or return 404 if not found
    $lesson = Lesson::findOrFail($lesson_id);

    // Prevent duplicate attendance records for the same lesson
    if (Attendance::where('lesson_id', $lesson_id)->exists()) {
        return response()->json([
            'message' => 'Attendance for this lesson already exists.'
        ], 200);
    }

    // Gather all unique students from the lesson's courses
    $lesson_students = $lesson->courses
        ->flatMap(function ($course) {
            return $course->students;
        })
        ->unique('id')
        ->values();

    // Prepare the attendance records
    $timestamp = now();
    $attendanceData = [];

    foreach ($lesson_students as $student) {
        $attendanceData[] = [
            'lesson_id' => $lesson->id,
            'student_id' => $student->id,
            'student_attendance' => 0,
            'student_attendance_time' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }

    // Insert attendance records into the database if any students found
    if (!empty($attendanceData)) {
        DB::table('attendances')->insert($attendanceData);
    }

    // Retrieve and return the created attendance records
    $attendances = Attendance::where('lesson_id', $lesson->id)
        ->whereIn('student_id', $lesson_students->pluck('id'))
        ->get();

    return response()->json([
        'message' => 'Attendances created successfully.',
        'count' => count($attendanceData),
        'attendance' => AttendanceResourse::collection($attendances),
    ], 201);
}
    /*
        Update the specified resource in storage.
     */
    public function update($lesson_id, Request $request)
    {
        $validated = $request->validate([
            'qr_code' => 'required|string'
        ]);
        try{
            $decrypted = Crypt::decrypt($validated['qr_code']);
            $student_id = $decrypted['student_id'];
        }catch (\Exception $e) {
            return response()->json(['message' => 'Invalid or tampered QR code.'], 400);
        }

        $attendance = Attendance::where('lesson_id', $lesson_id)->where('student_id', $student_id)->first();
        if (!$attendance) {
            return response()->json(['message' => 'Attendance record not found.'], 404);
        }

        $attendance->update([
            'student_attendance' => true,
            'student_attendance_time' => Carbon::now()->format('H:i'),
        ]);

        return response()->json([
            'message' => 'Attendance updated.',
            'attendance' => new AttendanceResourse($attendance),
        ]);
    }

    /*
     * Remove the specified resource from storage.
     */
    public function destroy($lesson_id, $student_id)
    {
        $student = Attendance::where('lesson_id', $lesson_id)->where('student_id', $student_id)->first();
        if(!$student)
        {
            return response()->json([
                'message' => 'student not found'
            ]);
        }
        $student->delete();
        return response()->json([
            'message' => 'student deleted successfully'
        ]);
    }


}
