<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLessonRequest extends FormRequest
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
            'course_id' => ['required','exists:courses,id'],
            'instructor_id' => ['required','exists:instructors,id'],
            'lesson_title' => ['required','regex:/^[\p{Arabic} ]{6,}$/u', Rule::unique('lessons','lesson_title')->ignore($this->route('id'))],
            'lesson_date' =>  ['required','date' ,'date_format:Y-m-d','after:'. Carbon::now()],
        ];
    }
    public function messages(): array
{
    return [
        'course_id.required' => 'معرّف الدورة مطلوب.',
        'course_id.exists' => 'الدورة المحددة غير موجودة.',

        'instructor_id.required' => 'معرّف المعلم مطلوب.',
        'instructor_id.exists' => 'المعلم المحدد غير موجود.',

        'lesson_title.required' => 'عنوان الدرس مطلوب.',
        'lesson_title.min' => 'يجب أن يحتوي عنوان الدرس على 3 أحرف على الأقل.',
        'lesson_title.unique' => 'عنوان الدرس مستخدم بالفعل.',

        'lesson_date.required' => 'تاريخ الدرس مطلوب.',
        'lesson_date.date' => 'تاريخ الدرس غير صالح.',
        'lesson_date.date_format' => 'يجب أن يكون تنسيق تاريخ الدرس على الشكل: YYYY-MM-DD.',
        'lesson_date.after' => 'يجب أن يكون تاريخ الدرس بعد التاريخ الحالي.',
    ];
}

}
