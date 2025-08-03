<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
            'name' => ['required', 'regex:/^[\p{Arabic} ]{6,}$/u', Rule::unique('students', 'name')->ignore($this->route('id'))],
            'email' => ['required' , 'email', Rule::unique('students', 'email')->ignore($this->route('id'))],
            'password' => ['required' , 'min:3','confirmed'],
            'certificate' => ['required' ,  'regex:/^[\p{Arabic} ]{6,}$/u'],
            'student_img' => ['required','image'],
            'birth_date' => ['required'],
            'quran_memorized_parts' => ['required' ],
            'quran_passed_parts' => ['required' ],
            'phone_number' => ['required','regex:/^[0-9]{10,15}$/'   ],
            'address' => ['required' ,  'regex:/^[\p{Arabic} ]{6,}$/u'],
            'enroll_date' => ['required'],
            'notes' => ['nullable', 'regex:/^[\p{Arabic} ]{6,}$/u'],
        ];
    }
/*

*/
 public function messages(): array
{
    return [
        'name.required' => 'الاسم مطلوب.',
        'name.regex' => 'يجب أن يحتوي الاسم على أحرف فقط ويمكن أن يتبعها أرقام.',
        'name.min' => 'يجب ألا يقل الاسم عن 7 أحرف.',
        'name.unique' => 'الاسم مستخدم بالفعل.',
        'name.regex' => 'الملاحظات يجب أن تكون باللغة العربية وبحد أدنى 4 أحرف.',

        'email.required' => 'البريد الإلكتروني مطلوب.',
        'email.email' => 'يجب إدخال بريد إلكتروني صالح.',
        'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',

        'password.required' => 'كلمة المرور مطلوبة.',
        'password.min' => 'يجب ألا تقل كلمة المرور عن 3 أحرف.',
        'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',

        'certificate.required' => 'الشهادة مطلوبة.',
        'certificate.min' => 'يجب ألا تقل الشهادة عن 3 أحرف.',

        'student_img.required' => 'صورة الطالب مطلوبة.',

        'birth_date.required' => 'تاريخ الميلاد مطلوب.',

        'quran_memorized_parts.required' => 'عدد أجزاء القرآن المحفوظة مطلوب.',

        'quran_passed_parts.required' => 'عدد أجزاء القرآن المجتازة مطلوب.',

        'phone_number.required' => 'رقم الهاتف مطلوب.',

        'address.required' => 'العنوان مطلوب.',
        'address.min' => 'يجب ألا يقل العنوان عن 3 أحرف.',

        'enroll_date.required' => 'تاريخ التسجيل مطلوب.',

    ];
}

}
