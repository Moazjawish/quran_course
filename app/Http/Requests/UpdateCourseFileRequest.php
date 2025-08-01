<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseFileRequest extends FormRequest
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
            // 'course_id' => ['required'],
            'file_name' => ['required'],
            'file_path' => ['required', 'file'],
        ];
    }
 public function messages(): array
{
    return [
        // 'course_id.required' => 'معرّف الدورة مطلوب.',

        'file_name.required' => 'اسم الملف مطلوب.',
        'file_path.required' => 'مسار الملف مطلوب.',
        'file_path.file' => 'يجب أن يكون المرفق ملفًا صالحًا.',
    ];
}

}
