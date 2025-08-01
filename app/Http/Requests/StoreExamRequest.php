<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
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
            'course_id'=>['required','exists:courses,id'],
            'title' => ['required','regex:/^[\p{Arabic} ]{6,}$/u'],
            'exam_date'=>['required','date' ,'date_format:Y-m-d',],
            'max_mark'=>['required'],
            'passing_mark'=>['required'],
        ];
    }
public function messages(): array
{
    return [
        'course_id.required' => 'معرّف الدورة مطلوب.',
        'course_id.exists' => 'الدورة المحددة غير موجودة.',

        'title.required' => 'عنوان الاختبار مطلوب.',

        'exam_date.required' => 'تاريخ الاختبار مطلوب.',
        'exam_date.date' => 'تاريخ الاختبار غير صالح.',
        'exam_date.date_format' => 'يجب أن يكون تنسيق تاريخ الاختبار على الشكل: YYYY-MM-DD.',

        'max_mark.required' => 'الدرجة النهائية مطلوبة.',
        'passing_mark.required' => 'درجة النجاح مطلوبة.',
    ];
}

}
