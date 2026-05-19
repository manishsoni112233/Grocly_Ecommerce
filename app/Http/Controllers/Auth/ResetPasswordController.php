<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Auth;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Hash facade for password hashing
use Illuminate\Support\Facades\Hash;
// Import: Password facade for password reset functionality
use Illuminate\Support\Facades\Password;


// Definition: ResetPasswordController handles password reset form and submission
class ResetPasswordController extends Controller
{
// Begin: class body

    // Show the password-reset form (user arrives here from email link)
    public function show(string $token)
// Method: display the password reset form with token
    {
// Begin: show method body
        // Render view: reset password form with the reset token
        return view('auth.reset-password', ['token' => $token]);
    }
// End: show method

    // Process the password reset — updates the user's password in the DB
    public function reset(Request $request)
// Method: process the password reset form submission
    {
// Begin: reset method body
        // Validate input: token, email, and password with confirmation
        $request->validate([
            // Validation: reset token is required
            'token' => 'required',
            // Validation: email must be present and valid
            'email' => 'required|email',
            // Validation: new password required, min 8 chars, must match confirmation
            'password' => 'required|min:8|confirmed',
        ]);
// End: validation rules array

        // Set: attempt to reset the password via Password facade
        $status = Password::reset(
            // Input: extract email, password, confirmation, and token from request
            $request->only('email', 'password', 'password_confirmation', 'token'),
            // Set: callback to update the user's password in the database
            function ($user, $password) {
                // Set: update the user's password hash
                $user->update([
                    // Field: store the newly hashed password
                    'passwrd' => Hash::make($password),
                ]);
// End: user update array
            }
// End: password update callback
        );

        // Check: if password was reset successfully
        return $status === Password::PASSWORD_RESET
            // Redirect: go to login page with success message
            ? redirect()->route('login')->with('status', __($status))
            // Return: back with error message on failure
            : back()->withErrors(['email' => [__($status)]]);
    }
// End: reset method
}
// End: ResetPasswordController class
