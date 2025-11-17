<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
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
            'title_en' => [
                // 'required', 'string',
                Rule::unique('sections', 'title->en')->ignore($this->id),
            ],
            'title_en' => 'required|max:125',
            'title_ar' => [
                // 'required', 'string',
                Rule::unique('sections', 'title->ar')->ignore($this->id),
            ],
            'title_ar' => 'required|max:125',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:5096',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'meta_description_ar' => 'nullable|string|max:160',
            'meta_description_en' => 'nullable|string|max:160',
            'meta_keywords_ar' => 'nullable|string|max:160',
            'meta_keywords_en' => 'nullable|string|max:160',
            'status' => 'required|in:"active","inactive"',
        ];
    }

    public function messages()
    {
        return [
            'title_ar.required' => trans('validation.required'),
            'title_ar.unique' => trans('validation.unique'),
            'title_ar.max' => trans('validation.max'),
            'title_en.required' => trans('validation.required'),
            'title_en.unique' => trans('validation.unique'),
            'title_en.max' => trans('validation.max'),
            'image.required' => trans('validation.required'),
            'image.image' => trans('validation.image'),
            'image.mimes' => trans('validation.mimes'),
            'image.max' => trans('validation.max'),
            'description_ar.max' => trans('validation.max'),
            'description_en.max' => trans('validation.max'),
            'meta_description_ar.max' => trans('validation.max'),
            'meta_description_en.max' => trans('validation.max'),
            'meta_keywords_ar.max' => trans('validation.max'),
            'meta_keywords_en.max' => trans('validation.max'),
            'status.required' => trans('validation.required'),
            'status.in' => trans('validation.in'),
        ];
    }
}
