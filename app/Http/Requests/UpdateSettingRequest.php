<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use App\Rules\CheckFaviconDimensions;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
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
            // 'name_ar' => 'required|max:125|unique:settings,siteName->ar',
            // 'name_en' => 'required|max:125|unique:settings,siteName->en',
            'name_en' => [
                // 'required', 'string',
                Rule::unique('settings', 'siteName->en')->ignore($this->id),
            ],
            'name_en' => 'required|max:125',
            'name_ar' => [
                // 'required', 'string',
                Rule::unique('settings', 'siteName->ar')->ignore($this->id),
            ],
            'name_ar' => 'required|max:125',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'soondate' => 'nullable|date',
            'favicon' => ['nullable', 'mimes:ico,png,gif', new CheckFaviconDimensions],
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
            'name_ar.required' => trans('validation.required'),
            'name_en.required' => trans('validation.required'),
            'name_ar.max' => trans('validation.max'),
            'name_en.max' => trans('validation.max'),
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
