<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

/**
 * Trait TaskRules
 *
 * Shared validation rules for creating and updating task records.
 */
trait TaskRules
{
    /**
     * Get the validation rules for task attributes.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function taskRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')->whereNull('deleted_at'),
            ],
            'duration' => ['required', 'integer', 'min:0'],
        ];
    }
}
