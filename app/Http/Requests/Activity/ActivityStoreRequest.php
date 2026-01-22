<?php

namespace App\Http\Requests\Activity;

use Illuminate\Foundation\Http\FormRequest;

class ActivityStoreRequest extends FormRequest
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
        'title'            => 'required|string|max:255',
        'description'      => 'nullable|string',
        'activity_type_id' => 'required|exists:activity_types,id',
        'schedule_from'    => 'required|date|after_or_equal:now',
        'schedule_to'      => 'required|date|after:schedule_from',
        'location'         => 'required|string',
        'user_id' => [
            'required',
            'exists:users,id',
            function ($attribute, $value, $fail) {
                $user = \App\Models\User::find($value);
                if (!$user || !$user->hasAnyRole(['Admin', 'Sales Owner'])) {
                    $fail('The participant must be an Admin or a Sales Owner.');
                }
            },
        ], 
        'status'           => 'required|in:Pending,Completed,Cancelled',
        // fields for polymorphic linking
        'activitable_id'   => 'required|integer',
        'activitable_type' => 'required|string|in:lead,person', 
        ];
    }
}
