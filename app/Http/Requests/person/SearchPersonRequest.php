<?php

namespace App\Http\Requests\person;

use Illuminate\Foundation\Http\FormRequest;

class SearchPersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Authorization will be handled in the service using policy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'  => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ];
    }

    /**
     * Prepare the data for validation.
     * You can sanitize inputs here if needed.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'name'  => $this->name ? trim($this->name) : null,
            'email' => $this->email ? trim($this->email) : null,
            'phone' => $this->phone ? trim($this->phone) : null,
        ]);
    }
}
