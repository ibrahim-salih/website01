<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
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
            'section' => 'required|exists:sections,id',
            'title_ar' => 'required|max:125|unique:services,title->ar',
            'title_en' => 'required|max:125|unique:services,title->en',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:5096',
            'files' => 'nullable|max:20480',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'meta_description_ar' => 'nullable|string|max:80',
            'meta_description_en' => 'nullable|string|max:80',
            'meta_keywords_ar' => 'nullable|string|max:80',
            'meta_keywords_en' => 'nullable|string|max:80',
            'status' => 'required|in:"active","inactive"',
        ];
    }

    public function messages()
    {
        return [
            'section.required' => trans('validation.required'),
            'section.numeric' => trans('validation.numeric'),
            'section.exists' => trans('validation.exists'),
            'files.max' => trans('validation.max'),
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
