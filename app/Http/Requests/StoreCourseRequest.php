<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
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
            'type' => ['required'],
            'title' => ['required', 'regex:/^[\p{Arabic} ]{4,}$/u', Rule::unique('courses', 'title')->ignore($this->route('id'))],
            'description' => ['required','max:500', 'regex:/^[\p{Arabic} ]{6,}$/u'],
            'level' => ['required','regex:/^[\p{Arabic} ]{2,}$/u'],
            'image' => ['required', 'image', 'max:2048'],
            'course_start_time' => ['required'],
            'file_name' => ['required','regex:/^[\p{Arabic} ]{6,}$/u'],
            'file_path' => ['required', 'file'],
            'start_date' => ['required','date' ,'date_format:Y-m-d','after:'. Carbon::now()],
            'expected_end_date' => ['required','date','date_format:Y-m-d','after:start_date'],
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
        'type.regex' => 'يجب أن يحتوي نوع الدورة على أحرف فقط.',
        'title.required' => 'عنوان الدورة مطلوب.',
        'title.regex' => 'يجب أن يحتوي عنوان الدورة على أحرف فقط.',
        'title.regex' => 'الملاحظات يجب أن تكون باللغة العربية وبحد أدنى 4 أحرف.',

        'description.required' => 'الوصف مطلوب.',
        'description.max' => 'يجب ألا يتجاوز الوصف 500 حرف.',

        'level.required' => 'المستوى مطلوب.',

        'image.required' => 'صورة الدورة مطلوبة.',
        'image.image' => 'يجب أن يكون الملف صورة.',
        'image.max' => 'يجب ألا يتجاوز حجم الصورة 2 ميجابايت.',

        'course_start_time.required' => 'وقت بدء الدورة مطلوب.',

        'file_name.required' => 'اسم الملف مطلوب.',
        'file_path.required' => 'مسار الملف مطلوب.',
        'file_path.file' => 'يجب أن يكون الملف مرفقًا صالحًا.',

        'start_date.required' => 'تاريخ البدء مطلوب.',
        'start_date.date' => 'تاريخ البدء غير صالح.',
        'start_date.date_format' => 'يجب أن يكون تنسيق تاريخ البدء على الشكل: YYYY-MM-DD.',
        'start_date.after' => 'يجب أن يكون تاريخ البدء بعد التاريخ الحالي.',

        'expected_end_date.required' => 'تاريخ الانتهاء المتوقع مطلوب.',
        'expected_end_date.date' => 'تاريخ الانتهاء غير صالح.',
        'expected_end_date.date_format' => 'يجب أن يكون تنسيق تاريخ الانتهاء على الشكل: YYYY-MM-DD.',
        'expected_end_date.after' => 'يجب أن يكون تاريخ الانتهاء بعد تاريخ البدء.',

        'course_student_id.required' => 'قائمة الطلاب مطلوبة.',
        'course_student_id.array' => 'يجب أن تكون قائمة الطلاب مصفوفة.',
        'course_student_id.*.exists' => 'أحد الطلاب المحددين غير موجود.',

        'course_instructor_id.required' => 'قائمة المعلمين مطلوبة.',
        'course_instructor_id.array' => 'يجب أن تكون قائمة المعلمين مصفوفة.',
        'course_instructor_id.*.exists' => 'أحد المعلمين المحددين غير موجود.',
    ];
}

}
