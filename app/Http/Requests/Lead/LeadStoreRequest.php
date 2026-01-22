<?php

namespace App\Http\Requests\Lead;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class LeadStoreRequest extends FormRequest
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
        'title' => 'required|string|unique:leads,title',
        'description' => 'nullable|string|max:1000',
        'source_id' => 'required|exists:lead_sources,id',
        'type_id' => 'required|exists:lead_types,id',
        'sales_owner_id' => ['required','exists:users,id',function ($attribute, $value, $fail) {
                $user = User::find($value);
                // Check if the user specifically has the 'Sales Owner' role
                if (!$user || !$user->hasRole('Sales Owner')) {
                    $fail('The selected user must be assigned the "Sales Owner" role.');
                }
            },
        ],          
            'person_id' => 'nullable|exists:people,id', // إذا اختار شخص موجود
                
            // Nested person object validation
            'person' => 'required_without:person_id|array',
            'person.name' => 'required_without:person_id|string|unique:people,name',
            'person.emails' => 'required_without:person_id|array|min:1',
            'person.emails.*.email' => 'required|email',
            'person.emails.*.type' => 'required|in:work,home',
            'person.phones' => 'required_without:person_id|array|min:1',
            'person.phones.*.phone_number' => 'required|numeric',
            'person.phones.*.type' => 'required|in:work,home',

            'pipeline_id' => 'nullable|exists:pipelines,id',
            'stage_id'    => 'nullable|exists:stages,id',
        ];
    }
}
