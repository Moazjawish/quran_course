<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInstructorRequest extends FormRequest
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
            'name' => ['required', Rule::unique('instructors', 'name')->ignore($this->route('id')),'regex:/^[\p{Arabic} ]{6,}$/u'],
            'email' => ['required',   Rule::unique('instructors', 'email')->ignore($this->route('id')) ],
            'password' => ['required', 'min:5', 'confirmed'],
            'certificate' => ['required','regex:/^[\p{Arabic} ]{6,}$/u'],
            'instructor_img' => ['required'],
            'phone_number' => ['required','regex:/(0)[0-9]{9}/'],
            'quran_memorized_parts' => ['required','array'],
            'quran_passed_parts' => ['required','array'],
            'religious_qualifications' => ['required','array'],
            'address' => ['required','regex:/^[\p{Arabic} ]{6,}$/u'],
            'birth_date' => ['required','date' ,'date_format:Y-m-d'],
        ];
    }

public function messages(): array
{
    return [
        'name.required' => 'الاسم مطلوب.',
        'name.unique' => 'الاسم مستخدم بالفعل.',
        'name.regex' => 'يجب أن يحتوي الاسم على أحرف فقط ويمكن أن يتبعها أرقام.',
        'name.min' => 'يجب ألا يقل الاسم عن 7 أحرف.',
        'name.regex' => 'الملاحظات يجب أن تكون باللغة العربية وبحد أدنى 4 أحرف.',

        'email.required' => 'البريد الإلكتروني مطلوب.',
        'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',

        'password.required' => 'كلمة المرور مطلوبة.',
        'password.min' => 'يجب ألا تقل كلمة المرور عن 5 أحرف.',
        'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',

        'certificate.required' => 'الشهادة مطلوبة.',

        'instructor_img.required' => 'صورة المعلم مطلوبة.',

        'phone_number.required' => 'رقم الهاتف مطلوب.',
        'phone_number.regex' => 'يجب أن يكون رقم الهاتف مكونًا من 10 أرقام ويبدأ بـ 0.',

        'quran_memorized_parts.required' => 'عدد أجزاء القرآن المحفوظة مطلوب.',

        'quran_passed_parts.required' => 'عدد أجزاء القرآن المجتازة مطلوب.',

        'religious_qualifications.required' => 'المؤهلات الدينية مطلوبة.',

        'address.required' => 'العنوان مطلوب.',

        'birth_date.required' => 'تاريخ الميلاد مطلوب.',
        'birth_date.date' => 'تاريخ الميلاد غير صالح.',
        'birth_date.date_format' => 'يجب أن يكون تنسيق تاريخ الميلاد على الشكل: YYYY-MM-DD.',
    ];
}

}
