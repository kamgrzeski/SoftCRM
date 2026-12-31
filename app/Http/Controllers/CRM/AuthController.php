<?php

namespace App\Http\Controllers\CRM;

use App\Actions\Auth\ChangePasswordAction;
use App\Actions\Auth\LoginAdminAction;
use App\Actions\Auth\LogoutAdminAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginAdminRequest;
use App\Models\Administrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Class AuthController
 *
 * Controller for handling authentication operations (login, logout, password change) in the CRM.
 */
class AuthController extends Controller
{
    /**
     * Show the login form for admin.
     */
    public function showLoginForm(): View
    {
        // Render the login form.
        return view('crm.auth.login');
    }

    /**
     * Process the admin login.
     */
    public function processLoginAdmin(LoginAdminRequest $request, LoginAdminAction $loginAdminAction): RedirectResponse
    {
        // Credentials have already been validated by LoginAdminRequest.
        if (! $loginAdminAction->handle($request->validated())) {
            return redirect()->back()->with('message_error', 'Wrong email or password!');
        }

        // Regenerate the session id after a successful login to prevent session fixation.
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    /**
     * Logout the admin from the system.
     */
    public function logout(Request $request, LogoutAdminAction $logoutAdminAction): RedirectResponse
    {
        // Log the administrator out of the guard.
        $logoutAdminAction->handle();

        // Invalidate the whole session and issue a new CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('message_success', 'You have been logged out from system.');
    }

    /**
     * Render the view for changing the password.
     */
    public function renderChangePasswordView(): View
    {
        // Render the change password view.
        return view('crm.auth.passwords.reset');
    }

    /**
     * Process the password change request.
     */
    public function processChangePassword(ChangePasswordRequest $request, ChangePasswordAction $changePasswordAction): RedirectResponse
    {
        // Get validated data (old password, new password and its uniqueness/length are checked by the request).
        $validatedData = $request->validated();

        /** @var Administrator $administrator */
        $administrator = Auth::user();

        // Change the password.
        $changePasswordAction->handle($administrator, $validatedData['new_password']);

        // Log out the administrator from all other devices, which invalidates their sessions.
        Auth::logoutOtherDevices($validatedData['new_password']);

        // Regenerate the session id for the current device.
        $request->session()->regenerate();

        // Redirect to change password page.
        return redirect()->route('password.reset')->with('message_success', 'Your password has been changed.');
    }
}
