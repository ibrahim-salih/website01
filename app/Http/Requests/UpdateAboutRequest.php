<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateAboutRequest extends FormRequest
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
            // 'about_title' => 'required|max:255',
            'about_title_en' => [
                // 'required', 'string',
                Rule::unique('abouts', 'about_title->en')->ignore($this->id),
            ],
            'about_title_en' => 'required|max:125',
            'about_title_ar' => [
                // 'required', 'string',
                Rule::unique('abouts', 'about_title->ar')->ignore($this->id),
            ],
            'about_title_ar' => 'required|max:125',
            // 'why_title' => 'required|max:255',
            // 'goals_title' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:5096',
            'vurl' => 'nullable|url|max:255',
            'workfrom' => 'nullable|max:10',
            'endprojects' => 'nullable|max:10',
            'newprojects' => 'nullable|max:10',
            'staf' => 'nullable|max:10',
            'meta_description_ar' => 'nullable|string|max:160',
            'meta_description_en' => 'nullable|string|max:160',
            'meta_keywords_ar' => 'nullable|string|max:160',
            'meta_keywords_en' => 'nullable|string|max:160',
        ];
    }

    public function messages()
    {
        return [
            'about_title_ar.required' => trans('validation.required'),
            'about_title_ar.unique' => trans('validation.unique'),
            'about_title_ar.max' => trans('validation.max'),
            'about_title_en.required' => trans('validation.required'),
            'about_title_en.unique' => trans('validation.unique'),
            'about_title_en.max' => trans('validation.max'),
            'country_ar.max' => trans('validation.max'),
            'country_en.max' => trans('validation.max'),
            'image.required' => trans('validation.required'),
            'image.image' => trans('validation.image'),
            'image.mimes' => trans('validation.mimes'),
            'image.max' => trans('validation.max'),
            'description_ar.max' => trans('validation.max'),
            'description_en.max' => trans('validation.max'),
            'vurl.url' => trans('validation.url'),
            'vurl.max' => trans('validation.max'),
            'workfrom.max' => trans('validation.max'),
            'endprojects.max' => trans('validation.max'),
            'newprojects.max' => trans('validation.max'),
            'staf.max' => trans('validation.max'),
            'status.required' => trans('validation.required'),
            'status.in' => trans('validation.in'),
        ];
    }
}
