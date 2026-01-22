<?php

namespace App\Http\Requests\person;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('add person');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
        {
            return [
                'name' => 'required|string|unique:people,name',
                'job_title' => 'nullable|string',
                'sales_owner_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                ],

                'emails' => 'required|array|min:1',
                'emails.*.email' => 'required|email',
                'emails.*.type' => 'required|in:Work,Home',

                'phones' => 'nullable|array',
                'phones.*.phone_number' => 'required|string',
                'phones.*.type' => 'required|in:Work,Home',
            ];
        }

    public function messages(): array
    {
        return [
            'emails.required' => 'At least one email is required',
            'emails.*.type.in' => 'Email type must be Work or Home',
        ];
    }

    public function withValidator($validator)
    {
    $validator->after(function ($validator) {
        $salesOwnerId = $this->input('sales_owner_id');
        if ($salesOwnerId) {
            $user = User::find($salesOwnerId);
            if (!$user || !$user->hasRole('Sales Owner')) {
                $validator->errors()->add('sales_owner_id', 'Selected user is not a valid Sales Owner.');
            }
        }
    });
}

}
