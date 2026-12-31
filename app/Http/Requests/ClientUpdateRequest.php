<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ClientRules;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;

class ClientUpdateRequest extends FormRequest
{
    use ClientRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $administrator = $this->user();
        $client = $this->route('client');

        return $administrator instanceof Administrator
            && $client instanceof Client
            && $administrator->can('update', $client);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return $this->clientRules();
    }
}
