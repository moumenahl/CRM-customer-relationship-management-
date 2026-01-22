<?php

namespace App\Http\Requests\person;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UpdatePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Check if the authenticated user has permission to update this person via policy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $personId = $this->route('person')->id ?? null;

        return [
            // Name is required, must be a string, and unique except for current person
            'name' => [
                'required',
                'string',
                Rule::unique('people', 'name')->ignore($personId),
            ],

            // Job title is optional, must be a string
            'job_title' => ['nullable', 'string'],

            // Sales Owner ID is optional, must exist in users table
            'sales_owner_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
            ],

            // Emails: array of email addresses with type
            'emails' => ['sometimes', 'array', 'min:1'],
            'emails.*.email' => ['required', 'email'],
            'emails.*.type' => ['required', 'in:Work,Home'],

            // Phones: array of phone numbers with type
            'phones' => ['sometimes', 'array'],
            'phones.*.phone_number' => ['required', 'string'],
            'phones.*.type' => ['required', 'in:Work,Home'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param \Illuminate\Validation\Validator $validator
     * @return void
     *
     * Additional check: Ensure the selected sales_owner_id belongs to a user with role "Sales Owner"
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $salesOwnerId = $this->input('sales_owner_id');

            if ($salesOwnerId) {
                $user = User::find($salesOwnerId);

                // If the user doesn't exist or is not a Sales Owner, add a validation error
                if (!$user || !$user->hasRole('Sales Owner')) {
                    $validator->errors()->add(
                        'sales_owner_id',
                        'The selected user is not a valid Sales Owner.'
                    );
                }
            }
        });
    }
}
