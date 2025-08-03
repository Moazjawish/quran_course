<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRecitationRequest extends FormRequest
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
            'student_id' => 'required|exists:students,id',
            'recitation_per_page' => 'required|array|min:1',
            'recitation_per_page.*' => 'integer|min:1',

            'recitation_evaluation' => 'required|string',

            'current_juz' => 'required|string',
            'current_juz_page' => 'required|string',

            'recitation_notes' => ['required', 'string', 'regex:/^[\p{Arabic} ]{3,}$/u'],

            'homework' => 'required|array|min:1',
            'homework.*' => 'integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'معرّف الطالب مطلوب.',
            'student_id.exists' => 'الطالب غير موجود.',

            'recitation_per_page.required' => 'عدد صفحات التسميع مطلوب.',
            'recitation_per_page.array' => 'عدد صفحات التسميع يجب أن يكون مصفوفة.',
            'recitation_per_page.min' => 'يجب إدخال صفحة واحدة على الأقل.',
            'recitation_per_page.*.integer' => 'صفحات التسميع يجب أن تكون أرقاماً صحيحة.',
            'recitation_per_page.*.min' => 'صفحة التسميع يجب أن تكون على الأقل 1.',

            'recitation_evaluation.required' => 'تقييم التسميع مطلوب.',
            'recitation_evaluation.string' => 'تقييم التسميع يجب أن يكون نصاً.',

            'current_juz.required' => 'الجزء الحالي مطلوب.',
            'current_juz.string' => 'الجزء الحالي يجب أن يكون نصاً.',

            'current_juz_page.required' => 'صفحة الجزء الحالي مطلوبة.',
            'current_juz_page.string' => 'صفحة الجزء الحالي يجب أن تكون نصاً.',

            'recitation_notes.required' => 'ملاحظات التسميع مطلوبة.',
            'recitation_notes.string' => 'ملاحظات التسميع يجب أن تكون نصاً.',
            'recitation_notes.regex' => 'ملاحظات التسميع يجب أن تكون باللغة العربية وبحد أدنى 3 أحرف.',

            'homework.required' => 'الواجب مطلوب.',
            'homework.array' => 'الواجب يجب أن يكون مصفوفة.',
            'homework.min' => 'يجب إدخال عنصر واحد على الأقل في الواجب.',
            'homework.*.integer' => 'الواجب يجب أن يحتوي على أرقام صحيحة فقط.',
            'homework.*.min' => 'كل صفحة في الواجب يجب أن تكون على الأقل 1.',
        ];
    }
}
