<?php

namespace App\Http\Requests\Activity;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ActivityUpdateRequest
 *
 * Handles validation rules for updating an existing Activity.
 */
class ActivityUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Authorization can be handled via Policies if needed
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Activity basic info
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',

            // Activity type reference
            'activity_type_id' => 'required|exists:activity_types,id',

            // Scheduling
            'schedule_from'    => 'required|date',
            'schedule_to'      => 'required|date|after:schedule_from',

            // Location of the activity
            'location'         => 'required|string',

            /**
             * The system user assigned to the activity.
             * Must be either an Admin or a Sales Owner.
             */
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

            // Current activity status
            'status' => 'required|in:Pending,Completed,Cancelled',

            /**
             * Polymorphic relationship fields
             * Used to link the activity to a Lead or a Person
             */
            'activitable_id'   => 'required|integer',
            'activitable_type' => 'required|string|in:lead,person',
        ];
    }
}
