<?php

namespace App\Actions\Auth;

use App\Models\Administrator;

class ChangePasswordAction
{
    /**
     * Set a new password for the given administrator.
     *
     * The plain-text password is hashed automatically by the 'hashed' cast on the Administrator model.
     */
    public function handle(Administrator $administrator, string $newPassword): void
    {
        $administrator->update([
            'password' => $newPassword,
        ]);
    }
}
