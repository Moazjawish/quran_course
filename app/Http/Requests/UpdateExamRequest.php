<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExamRequest extends FormRequest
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
            'course_id'=>['required'],
            'title' => ['required','regex:/^[\p{Arabic} ]{4,}$/u'], Rule::unique('exams', 'title')->ignore($this->route('id')),
            'exam_date'=>['required' ,'date' ,'date_format:Y-m-d',],
            'max_mark'=>['required'],
            'passing_mark'=>['required'],
        ];
    }
public function messages(): array
{
    return [
        'course_id.required' => 'معرّف الدورة مطلوب.',

        'title.required' => 'عنوان الامتحان مطلوب.',
        'title.unique' => 'عنوان الدرس موجود.',

        'exam_date.required' => 'تاريخ الامتحان مطلوب.',
        'exam_date.date' => 'تاريخ الامتحان غير صالح.',
        'exam_date.date_format' => 'يجب أن يكون تاريخ الامتحان بالتنسيق: YYYY-MM-DD.',

        'max_mark.required' => 'الدرجة القصوى مطلوبة.',
        'passing_mark.required' => 'درجة النجاح مطلوبة.',
    ];
}

}
