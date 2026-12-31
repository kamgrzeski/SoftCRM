<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LoginAdminAction
{
    /**
     * Attempt to authenticate the administrator with the given credentials.
     *
     * @param  array<string, mixed>  $credentials
     */
    public function handle(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }
}
