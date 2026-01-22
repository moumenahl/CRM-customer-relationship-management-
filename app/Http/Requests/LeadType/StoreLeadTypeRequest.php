<?php

namespace App\Http\Requests\LeadType;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadTypeRequest extends FormRequest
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
            'name' => 'required|string|unique:lead_types,name|max:255',
            'code' => 'required|string|unique:lead_types,code|max:100|alpha_dash',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
