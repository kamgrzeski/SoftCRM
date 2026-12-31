<?php

namespace App\Http\Requests;

use App\Models\Administrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * No Policy is used on purpose: the operation always targets the currently authenticated
     * administrator (there is no route parameter identifying another record), so there is no
     * object to authorize against. The route is additionally protected by the 'auth' middleware.
     */
    public function authorize(): bool
    {
        return $this->user() instanceof Administrator;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'old_password' => ['required', 'string', 'current_password'],
            'new_password' => ['required', 'string', 'different:old_password', Password::min(12)],
            'confirm_password' => ['required', 'string', 'same:new_password'],
        ];
    }
}
