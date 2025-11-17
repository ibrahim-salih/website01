<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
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
            // 'fullname_ar' => 'required|max:125|unique:teams,fullname->ar',
            // 'fullname_en' => 'required|max:125|unique:teams,fullname->en',
            'fullname_en' => [
                // 'required', 'string',
                Rule::unique('testimonials', 'fullname->en')->ignore($this->id),
            ],
            'fullname_en' => 'required|max:125',
            'fullname_ar' => [
                // 'required', 'string',
                Rule::unique('testimonials', 'fullname->ar')->ignore($this->id),
            ],
            'fullname_ar' => 'required|max:125',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:5096',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'country_ar' => 'nullable|string|max:80',
            'country_en' => 'nullable|string|max:80',
            'faceLink' => 'nullable|string|max:255',
            'twLink' => 'nullable|string|max:255',
            'linLink' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:15',
            // 'link' => 'nullable|string|max:255',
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
