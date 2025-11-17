<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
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
            'address_en' => [
                // 'required', 'string',
                Rule::unique('contacts', 'address->en')->ignore($this->id),
            ],
            'address_en' => 'required|max:125',
            'address_ar' => [
                // 'required', 'string',
                Rule::unique('contacts', 'address->ar')->ignore($this->id),
            ],
            'address_ar' => 'required|max:125',
            'mobile' => 'required|digits_between:11,13',
            'watsapp' => 'nullable|max:255',
            'location' => 'nullable|max:500',
            'email' => 'nullable|email|max:255',
            'facebook' => 'nullable|max:255',
            'linkdn' => 'nullable|max:255',
            'google' => 'nullable|max:255',
            'youtube' => 'nullable|max:255',
            'instagram' => 'nullable|max:255',
        ];
    }

    
}
