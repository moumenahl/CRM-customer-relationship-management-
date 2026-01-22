<?php

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class LeadUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|unique:leads,title,' . $this->route('id'),
            'description' => 'nullable|string|max:1000',
            'source_id' => 'required|exists:lead_sources,id',
            'type_id' => 'required|exists:lead_types,id',
            'sales_owner_id' => ['required','exists:users,id', function ($attribute, $value, $fail) {
                $user = User::find($value);
                if (!$user || !$user->hasRole('Sales Owner')) {
                    $fail('The selected user must be assigned the "Sales Owner" role.');
                }
            }],
            'person' => 'nullable|array',
            'person.name' => 'required_with:person|string|unique:people,name,' . optional($this->person)['id'] ?? 'NULL',
            'person.emails' => 'required_with:person|array|min:1',
            'person.emails.*.email' => 'required|email',
            'person.emails.*.type' => 'required|in:work,home',
            'person.phones' => 'required_with:person|array|min:1',
            'person.phones.*.phone_number' => 'required|numeric',
            'person.phones.*.type' => 'required|in:work,home',

            'pipeline_id' => 'nullable|exists:pipelines,id',
            'stage_id'    => 'nullable|exists:stages,id',
        ];
    }
}
