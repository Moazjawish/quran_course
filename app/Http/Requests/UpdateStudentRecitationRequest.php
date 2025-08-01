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
            'recitations' => 'required|array',
            'recitations.*.student_id' => 'required|exists:students,id',
            'recitations.*.recitation_per_page' => 'required|array',
            'recitations.*.recitation_per_page.*' => 'integer|min:1',
            'recitations.*.recitation_evaluation' => 'required|string',
            'recitations.*.current_juz' => 'required|string',
            'recitations.*.current_juz_page' => 'required|string',
            'recitations.*.recitation_notes' => 'required|string|regex:/^[\p{Arabic} ]{3,}$/u',
            'recitations.*.homework' => 'required|array',
            'recitations.*.homework.*' => 'integer|min:1',
        ];
    }

    /**
     * Customize the error messages.
     */
public function messages(): array
{
    return [
        'recitations.required' => 'بيانات التسميع مطلوبة.',
        'recitations.array' => 'بيانات التسميع يجب أن تكون مصفوفة.',

        'recitations.*.student_id.required' => 'معرّف الطالب مطلوب لكل تسميع.',
        'recitations.*.student_id.exists' => 'أحد الطلاب المحددين غير موجود.',

        'recitations.*.recitation_per_page.required' => 'عدد صفحات التسميع مطلوب لكل طالب.',
        'recitations.*.recitation_per_page.array' => 'عدد صفحات التسميع يجب أن يكون مصفوفة.',
        'recitations.*.recitation_per_page.*.integer' => 'صفحة التسميع يجب أن تكون رقماً صحيحاً.',
        'recitations.*.recitation_per_page.*.min' => 'صفحة التسميع يجب أن تكون على الأقل 1.',

        'recitations.*.recitation_evaluation.required' => 'تقييم التسميع مطلوب لكل طالب.',
        'recitations.*.recitation_evaluation.string' => 'تقييم التسميع يجب أن يكون نصاً.',

        'recitations.*.current_juz.required' => 'جزء القرآن الحالي مطلوب لكل طالب.',
        'recitations.*.current_juz.string' => 'جزء القرآن الحالي يجب أن يكون نصاً.',

        'recitations.*.current_juz_page.required' => 'صفحة الجزء الحالي مطلوب لكل طالب.',
        'recitations.*.current_juz_page.string' => 'صفحة الجزء الحالي يجب أن تكون نصاً.',
    ];
}

}
