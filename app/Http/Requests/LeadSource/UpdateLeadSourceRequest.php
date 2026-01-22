<?php

namespace App\Http\Requests\LeadSource;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadSourceRequest extends FormRequest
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
    { $leadSourceId = $this->route('leadSource')->id ?? null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lead_sources', 'name')->ignore($leadSourceId),
            ],
            'code' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('lead_sources', 'code')->ignore($leadSourceId),
            ],
            'description' => 'nullable|string|max:1000',
        ];
}
}