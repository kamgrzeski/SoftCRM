<?php

namespace App\Http\Requests\Concerns;

/**
 * Trait ClientRules
 *
 * Shared validation rules for creating and updating client records.
 * The section options must match the select options in resources/views/crm/clients/*.blade.php.
 */
trait ClientRules
{
    /**
     * Get the validation rules for client attributes.
     *
     * @return array<string, array<int, string>>
     */
    protected function clientRules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'budget' => ['required', 'integer', 'min:0'],
            'section' => ['required', 'string', 'in:transport,logistic,finances'],
            'email' => ['required', 'email', 'max:255'],
            'location' => ['required', 'string'],
            'zip' => ['required', 'string'],
            'city' => ['required', 'string'],
            'country' => ['required', 'string'],
        ];
    }
}
