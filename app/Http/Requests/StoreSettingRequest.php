<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingRequest extends FormRequest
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
            // 'siteName' => 'required|max:255',
            'name_ar' => 'required|max:125|unique:settings,siteName->ar',
            'name_en' => 'required|max:125|unique:settings,siteName->en',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'address_ar' => 'nullable|max:125|string',
            'address_en' => 'nullable|max:125|string',
            'meta_description_ar' => 'nullable|string|max:160',
            'meta_description_en' => 'nullable|string|max:160',
            'meta_keywords_ar' => 'nullable|string|max:160',
            'meta_keywords_en' => 'nullable|string|max:160',
            'status' => 'required|in:online,offline',
        ];
    }

    public function messages()
    {
        return [
            'siteName_ar.required' => trans('validation.required'),
            'siteName_en.required' => trans('validation.required'),
            'siteName_ar.max' => trans('validation.max'),
            'siteName_en.max' => trans('validation.max'),
            'address_ar.max' => trans('validation.max'),
            'address_en.max' => trans('validation.max'),
            'logo.image' => trans('validation.image'),
            'logo.mimes' => trans('validation.mimes'),
            'logo.max' => trans('validation.max'),
            'favicon.image' => trans('validation.image'),
            'favicon.mimes' => trans('validation.mimes'),
            'favicon.max' => trans('validation.max'),
            'meta_description_ar.max' => trans('validation.max'),
            'meta_description_en.max' => trans('validation.max'),
            'meta_keywords_ar.max' => trans('validation.max'),
            'meta_keywords_en.max' => trans('validation.max'),
            'status.required' => trans('validation.required'),
            'status.in' => trans('validation.in'),
        ];
    }
    
}
