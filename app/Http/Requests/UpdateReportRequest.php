<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReportRequest extends FormRequest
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
            'campaign' => 'required|exists:campaigns,id',
            'themonth' => 'required|date',
            'rich' => 'required|max:100',
            'platform' => 'required|max:100',
            'interaction' => 'required|max:100',
            'followersBefore' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'followersAfter' => 'required|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages()
    {
        return [
            'campaign.required' => trans('validation.required'),
            'campaign.numeric' => trans('validation.numeric'),
            'campaign.exists' => trans('validation.exists'),
            'themonth.required' => trans('validation.required'),
            'themonth.date' => trans('validation.date'),
            'rich.required' => trans('validation.required'),
            'rich.max' => trans('validation.max'),
            'platform.required' => trans('validation.required'),
            'platform.max' => trans('validation.max'),
            'interaction.required' => trans('validation.required'),
            'interaction.max' => trans('validation.max'),
            'followersBefore.required' => trans('validation.required'),
            'followersBefore.regex' => trans('validation.regex'),
            'followersAfter.required' => trans('validation.required'),
            'followersAfter.regex' => trans('validation.regex'),
        ];
    }
}
