<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstructorAuthRequest extends FormRequest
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
            'email' => ['required' ,'email', 'exists:instructors'],
            'password' => ['required', 'min:5'],
        ];
    }
    public function messages() : array
    {
    return [
        'email.required' => 'البريد الإلكتروني مطلوب.',
        'email.email' => 'يجب إدخال بريد إلكتروني صالح.',
        'email.exists' => 'هذا البريد الإلكتروني غير مسجل.',
        'password.required' => 'كلمة المرور مطلوبة.',
        'password.min' => 'يجب أن تتكون كلمة المرور من 5 أحرف على الأقل.',
    ];
    }

}

