<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRecitationRequest extends FormRequest
{
/**
     *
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
        $lesson_id = $this->lesson_id;
        return [
            'lesson_id' => ['exists:lessons,id'],
            'recitations' => 'required|array',
            'recitations.*.student_id' => [
            'required','exists:students,id',
                Rule::unique('student_recitation')->where(function ($query) use ($lesson_id) {
                    return $query->where('lesson_id', $lesson_id);
                }),
            ],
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
        'lesson_id.exists' => 'الدرس المحدد غير موجود.',

        'recitations.required' => 'بيانات التسميع مطلوبة.',
        'recitations.array' => 'يجب أن تكون بيانات التسميع مصفوفة.',

        'recitations.*.student_id.exists' => 'أحد الطلاب المحددين غير موجود.',

        'recitations.*.recitation_per_page.required' => 'عدد صفحات التسميع مطلوب لكل طالب.',
        'recitations.*.recitation_per_page.array' => 'عدد صفحات التسميع يجب أن يكون مصفوفة.',
        'recitations.*.recitation_per_page.*.integer' => 'صفحة التسميع يجب أن تكون رقمًا صحيحًا.',
        'recitations.*.recitation_per_page.*.min' => 'صفحة التسميع يجب أن تكون رقمًا صحيحًا على الأقل 1.',

        'recitations.*.recitation_evaluation.required' => 'تقييم التسميع مطلوب لكل طالب.',
        'recitations.*.recitation_evaluation.string' => 'تقييم التسميع يجب أن يكون نصًا.',

        'recitations.*.current_juz.required' => 'جزء القرآن الحالي مطلوب لكل طالب.',
        'recitations.*.current_juz.string' => 'جزء القرآن الحالي يجب أن يكون نصًا.',

        'recitations.*.current_juz_page.required' => 'صفحة الجزء الحالي مطلوب لكل طالب.',
        'recitations.*.current_juz_page.string' => 'صفحة الجزء الحالي يجب أن تكون نصًا.',
        'recitations.*.recitation_notes.regex' => 'الملاحظات يجب أن تكون باللغة العربية وبحد أدنى 4 أحرف.',

    ];
}


}
