<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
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
            'fullname_ar' => 'required|max:125|unique:testimonials,fullname->ar',
            'fullname_en' => 'required|max:125|unique:testimonials,fullname->en',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:5096',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'country_ar' => 'nullable|string|max:80',
            'country_en' => 'nullable|string|max:80',
            'faceLink' => 'nullable|url|max:255',
            'twLink' => 'nullable|url|max:255',
            'linLink' => 'nullable|url|max:255',
            'mobile' => 'nullable|url|max:15',
            // 'link' => 'nullable|url||max:255',
            'status' => 'required|in:"active","inactive"',
        ];
    }

    public function messages()
    {
        return [
            'fullname_ar.required' => trans('validation.required'),
            'fullname_ar.unique' => trans('validation.unique'),
            'fullname_ar.max' => trans('validation.max'),
            'fullname_en.required' => trans('validation.required'),
            'fullname_en.unique' => trans('validation.unique'),
            'fullname_en.max' => trans('validation.max'),
            'country_ar.max' => trans('validation.max'),
            'country_en.max' => trans('validation.max'),
            'image.required' => trans('validation.required'),
            'image.image' => trans('validation.image'),
            'image.mimes' => trans('validation.mimes'),
            'image.max' => trans('validation.max'),
            'description_ar.max' => trans('validation.max'),
            'description_en.max' => trans('validation.max'),
            'faceLink.max' => trans('validation.max'),
            'twLink.max' => trans('validation.max'),
            'linLink.max' => trans('validation.max'),
            'mobile.max' => trans('validation.max'),
            'link.max' => trans('validation.max'),
            'status.required' => trans('validation.required'),
            'status.in' => trans('validation.in'),
        ];
    }
}
