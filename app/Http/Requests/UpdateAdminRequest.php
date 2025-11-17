<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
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
            'name' => [
                Rule::unique('admins', 'name')->ignore($this->id),
            ],
            'name' => 'nullable|string|max:60',
            'mobile' => [
                Rule::unique('admins', 'mobile')->ignore($this->id),
            ],
            'mobile' => 'nullable|min:11|max:13|regex:/^([0-9\s\-\+\(\)]*)$/',
            'email' => [
                Rule::unique('admins', 'email')->ignore($this->id),
            ],
            'email' => 'nullable|max:200|email',
            'password' => 'nullable|min:6|nullable',
            'password_confirmation' => 'nullable|same:password',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,jfif|max:5096',
            'status' => 'required|in:"active","inactive"',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trans('validation.required'),
            'name.unique' => trans('validation.unique'),
            'name.max' => trans('validation.max'),
            'image.required' => trans('validation.required'),
            'image.image' => trans('validation.image'),
            'image.mimes' => trans('validation.mimes'),
            'image.max' => trans('validation.max'),
            'email.required' => trans('validation.required'),
            'email.unique' => trans('validation.unique'),
            'email.email' => trans('validation.email'),
            'email.max' => trans('validation.max'),
            'mobile.required' => trans('validation.required'),
            'mobile.unique' => trans('validation.unique'),
            'mobile.regex' => trans('validation.regex'),
            'mobile.min' => trans('validation.min'),
            'mobile.max' => trans('validation.max'),
            'password.required' => trans('validation.required'),
            'password.min' => trans('validation.min'),
            'password.regex' => trans('validation.regex'),
            'password_confirmation.required' => trans('validation.required'),
            // 'password_confirmation.min' => 'تاكيد كلمة المرور يجب ان لا تقل عن 6 حرف',
            'password_confirmation.same' => trans('validation.same'),
            'password_confirmation.regex' => trans('validation.regex'),
            'status.required' => trans('validation.required'),
            'status.in' => trans('validation.in'),
        ];
    }
}
