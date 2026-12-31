<?php

namespace App\Http\Controllers\CRM;

use App\Actions\Auth\ChangePasswordAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginAdminRequest;
use App\Models\Administrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Class AdminController
 *
 * Controller for handling admin-related operations in the CRM.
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
     *
     * @return RedirectResponse
     */
    public function processLoginAdmin(LoginAdminRequest $request)
    {
        // Validate the request.
        if (auth()->attempt($request->validated())) {
            return redirect()->to('/');
        } else {
            return redirect()->back()->with('message_error', 'Wrong email or password!');
        }
    }

    /**
     * Logout the admin from the system.
     */
    public function logout(): RedirectResponse
    {
        // Logout from system
        auth()->logout();

        // Redirect to login page
        return redirect()->to('login')->with('message_success', 'You have been logged out from system.');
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
        $administrator = auth()->user();

        // Change the password.
        $changePasswordAction->handle($administrator, $validatedData['new_password']);

        // Log out the administrator from all other devices, which invalidates their sessions.
        Auth::logoutOtherDevices($validatedData['new_password']);

        // Regenerate the session id for the current device.
        $request->session()->regenerate();

        // Redirect to change password page.
        return redirect()->to('password/reset')->with('message_success', 'Your password has been changed.');
    }
}
