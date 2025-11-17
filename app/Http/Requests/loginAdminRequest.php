<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class loginAdminRequest extends FormRequest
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
            'email'=>['required','email'],
            'password'=>['required','string','max:30']
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'الايميل مطلوب',
            'email.email' => 'الايميل غير صحيح',
            'password.max' => 'الايميل يجب ان لا يزيد عن 30 خانة',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب ان لا تقل عن 6 حرف',
        ];
    }

}
