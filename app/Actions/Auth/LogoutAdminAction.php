<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutAdminAction
{
    /**
     * Log the currently authenticated administrator out of the guard.
     *
     * Session invalidation and token regeneration require the request, so they are handled by the controller.
     */
    public function handle(): void
    {
        Auth::guard()->logout();
    }
}
