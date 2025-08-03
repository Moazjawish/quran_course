<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLessonRequest extends FormRequest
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
            'lesson_title' => ['required', 'regex:/^[\p{Arabic} ]{6,}$/u', Rule::unique('lessons', 'lesson_title')->ignore($this->route('id'))],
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
            'lesson_title.regex' => 'الملاحظات يجب أن تكون باللغة العربية وبحد أدنى 4 أحرف.',

        ];
    }


}
