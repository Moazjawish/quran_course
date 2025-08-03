<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required',],
            'title' => ['required', 'regex:/^[\p{Arabic} ]{6,}$/u', Rule::unique('courses', 'title')->ignore($this->route('id'))],
            'description' => ['required','regex:/^[\p{Arabic} ]{2,}$/u' ],
            'level' => ['required', 'regex:/^[\p{Arabic} ]{2,}$/u'],
            'image' => ['required', 'image'],
            'file_name' => ['required','regex:/^[\p{Arabic} ]{2,}$/u'],
            'file_path' => ['required', 'file'],
            'start_date' => ['required','date' ,'date_format:Y-m-d','after:'. Carbon::now()],
            'expected_end_date' => ['date','date_format:Y-m-d','after:start_date'],
            'course_student_id' => ['required','array'],
            'course_student_id.*' => ['exists:students,id'],
            'course_instructor_id' => ['required','array'],
            'course_instructor_id.*' => ['exists:instructors,id'],
        ];
    }


   public function messages(): array
{
    return [
        'type.required' => 'نوع الدورة مطلوب.',
        'type.regex' => 'نوع الدورة يجب أن يحتوي على حروف فقط.',

        'title.required' => 'عنوان الدورة مطلوب.',
        'title.regex' => 'عنوان الدورة يجب أن يحتوي على حروف فقط.',

        'description.required' => 'الوصف مطلوب.',

        'level.required' => 'المستوى مطلوب.',

        'image.required' => 'صورة الدورة مطلوبة.',
        'image.image' => 'يجب أن يكون الملف صورة.',

        'file_name.required' => 'اسم الملف مطلوب.',

        'file_path.required' => 'مسار الملف مطلوب.',
        'file_path.file' => 'يجب أن يكون الملف مرفقاً صالحاً.',

        'start_date.required' => 'تاريخ البدء مطلوب.',
        'start_date.date' => 'تاريخ البدء غير صالح.',
        'start_date.date_format' => 'يجب أن يكون تاريخ البدء بالتنسيق: YYYY-MM-DD.',
        'start_date.after' => 'يجب أن يكون تاريخ البدء بعد التاريخ الحالي.',

        'expected_end_date.date' => 'تاريخ الانتهاء المتوقع غير صالح.',
        'expected_end_date.date_format' => 'يجب أن يكون تاريخ الانتهاء المتوقع بالتنسيق: YYYY-MM-DD.',
        'expected_end_date.after' => 'يجب أن يكون تاريخ الانتهاء المتوقع بعد تاريخ البدء.',

        'course_student_id.required' => 'قائمة الطلاب مطلوبة.',
        'course_student_id.array' => 'قائمة الطلاب يجب أن تكون مصفوفة.',
        'course_student_id.*.exists' => 'أحد الطلاب المحددين غير موجود.',

        'course_instructor_id.required' => 'قائمة المعلمين مطلوبة.',
        'course_instructor_id.array' => 'قائمة المعلمين يجب أن تكون مصفوفة.',
        'course_instructor_id.*.exists' => 'أحد المعلمين المحددين غير موجود.',
    ];
}

}
