<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRecitationRequest;
use App\Http\Requests\UpdateStudentRecitationRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\StudentRecitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentRecitationController extends Controller
{
    public function index()
    {
        $student_recitation = StudentRecitation::all();
        return response()->json([
            'student_recitation' => $student_recitation
        ]);
    }

    public function show($lesson_id)
    {
        // $lesson_recitations = DB::table('student_recitation')
        // ->where('lesson_id', $lesson_id)
        // ->pluck('*')->toArray();

        $lesson_recitations = DB::select('select * from student_recitation where lesson_id = ?',[$lesson_id]);

        // $attended_students = DB::table('attendances')
        // ->where('lesson_id', $lesson_id)
        // ->where('student_attendance', true)
        // ->pluck('student_id')->toArray();

        return response()->json([
            'lesson_recitations' => $lesson_recitations
        ]);
    }


    public function showByCourse($course_id)
    {
        $course = Course::findOrFail($course_id);

    if ($course->type !== 'TahfeezCourse') {
        return response()->json([
            'message' => 'Not a Tahfeez course.',
        ], 403);
    }

    // استرجاع جميع الدروس المرتبطة بالكورس (علاقة many-to-many)
    $lessons = $course->lessons; // يفترض أن العلاقة موجودة في نموذج Course

    $grouped = [];

    foreach ($lessons as $lesson) {
        // استرجاع IDs الطلاب الحاضرين لهذا الدرس
        $presentStudentIds = Attendance::where('lesson_id', $lesson->id)
            ->where('student_attendance', true)
            ->pluck('student_id');

        // استرجاع تسميعات الطلاب الحاضرين فقط في هذا الدرس وهذا الكورس
        $recitations = StudentRecitation::with('students')
            ->where('lesson_id', $lesson->id)
            ->where('course_id', $course_id)
            ->whereIn('student_id', $presentStudentIds)
            ->get();

        if ($recitations->isEmpty()) {
            continue; // لا تضف الدرس إذا لم يكن فيه أي تسميع لطالب حاضر
        }

        $grouped[] = [
            'lesson_id' => $lesson->id,
            'lesson_title' => $lesson->lesson_title,
            'lesson_date' => $lesson->lesson_date,
            'recitations' => $recitations->map(function ($rec) {
                return [
                    'student_id' => $rec->student_id,
                    'student_name' => optional($rec->students)->name,
                    'recitation_per_page' => $rec->recitation_per_page,
                    'recitation_evaluation' => $rec->recitation_evaluation,
                    'current_juz' => $rec->current_juz,
                    'current_juz_page' => $rec->current_juz_page,
                    'recitation_notes' => $rec->recitation_notes,
                    'homework' => $rec->homework,
                ];
            })->values(),
        ];
    }

    return response()->json([
        'course_id' => $course_id,
        'course_title' => $course->title,
        'recitations_by_lesson' => $grouped,
    ]);
    }


    public function store(StoreStudentRecitationRequest $request,$course_id ,$lesson_id)
    {
    // Step 1: Load the specific Tahfeez course and make sure it's valid
    $course = Course::with('students')->findOrFail($course_id);

    if ($course->type !== 'TahfeezCourse') {
        return response()->json(['message' => 'Not a Tahfeez course.'], 403);
    }

    // Step 2: Load the lesson
    $lesson = Lesson::findOrFail($lesson_id);

    // Step 3: Get students enrolled in the course
    $enrolledStudentIds = $course->students->pluck('id')->toArray();

    // Step 4: Get students who attended the lesson and are enrolled in the course
    $attendedStudentIds = DB::table('attendances')
        ->where('lesson_id', $lesson_id)
        ->where('student_attendance', true)
        ->whereIn('student_id', $enrolledStudentIds)
        ->pluck('student_id')
        ->toArray();

    // Step 5: Handle storing recitations
    $validated = $request->all();
    $created = [];

    foreach ($validated['recitations'] as $recitation) {
        $studentId = $recitation['student_id'];

        if (in_array($studentId, $attendedStudentIds)) {
            $alreadyExists = StudentRecitation::where('lesson_id', $lesson_id)
                ->where('course_id', $course_id)
                ->where('student_id', $studentId)
                ->exists();

            if (!$alreadyExists) {
                $created[] = StudentRecitation::create([
                    'lesson_id' => $lesson_id,
                    'course_id' => $course_id,
                    'student_id' => $studentId,
                    'recitation_per_page' => $recitation['recitation_per_page'], // must be array
                    'recitation_evaluation' => $recitation['recitation_evaluation'],
                    'current_juz' => $recitation['current_juz'],
                    'current_juz_page' => $recitation['current_juz_page'],
                    'recitation_notes' => $recitation['recitation_notes'],
                    'homework' =>  $recitation['homework'],
                ]);
            }
        }
    }
    return response()->json([
        'data' => $created,
        'message' => 'Recitations stored for attended students in selected Tahfeez course.',
    ], 200);
}


    public function update(UpdateStudentRecitationRequest $request, $course_id, $lesson_id)
    {
            // Load course
        $course = Course::with('students')->findOrFail($course_id);
        if ($course->type !== 'TahfeezCourse') {
            return response()->json(['message' => 'Not a Tahfeez course.'], 403);
        }

        // Load lesson
        $lesson = Lesson::findOrFail($lesson_id);

        // Get enrolled student IDs
        $enrolledStudentIds = $course->students->pluck('id')->toArray();

        // Get attended students from attendance table
        $attendedStudentIds = DB::table('attendances')
            ->where('lesson_id', $lesson_id)
            ->where('student_attendance', true)
            ->whereIn('student_id', $enrolledStudentIds)
            ->pluck('student_id')
            ->toArray();

        $validated = $request->all();
        $updated = [];

        foreach ($validated['recitations'] as $recitation) {
            $studentId = $recitation['student_id'];

            if (in_array($studentId, $attendedStudentIds)) {
                $record = StudentRecitation::where('lesson_id', $lesson_id)
                    ->where('course_id', $course_id)
                    ->where('student_id', $studentId)
                    ->first();

                if ($record) {
                    $record->update([
                        'recitation_per_page' => $recitation['recitation_per_page'],
                        'recitation_evaluation' => $recitation['recitation_evaluation'],
                        'current_juz' => $recitation['current_juz'],
                        'current_juz_page' => $recitation['current_juz_page'],
                        'recitation_notes' => $recitation['recitation_notes'],
                        'homework' =>  $recitation['homework'],
                    ]);
                    $updated[] = $record;
                }
            }
        }

        return response()->json([
            'data' => $updated,
            'message' => 'Recitations updated successfully.',
        ], 200);
    }

    public function delete($lesson_id)
    {
        $record = StudentRecitation::where('lesson_id',$lesson_id);
        if($record)
        {
            $record->delete();
            return response()->json([
                'message' => 'lesson recitaion was deleted successfully'
            ]);
        }
        return response()->json([
            'message' => 'lesson recitaion was not found'
        ]);
    }
}
