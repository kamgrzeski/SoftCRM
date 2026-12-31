<?php

namespace App\Actions\Auth;

use App\Models\Administrator;
use Illuminate\Support\Facades\Hash;

class ChangePasswordAction
{
    /**
     * Set a new password for the given administrator.
     */
    public function handle(Administrator $administrator, string $newPassword): void
    {
        $administrator->update([
            'password' => Hash::make($newPassword),
        ]);
    }
}
