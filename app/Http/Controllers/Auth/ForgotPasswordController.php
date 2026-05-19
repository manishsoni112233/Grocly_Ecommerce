<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Auth;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Password facade for password reset link functionality
use Illuminate\Support\Facades\Password;


// Definition: ForgotPasswordController handles password reset link requests
class ForgotPasswordController extends Controller
{
// Begin: class body

    // Show the "forgot password" form where user enters their email
    public function show()
// Method: display the forgot password form view
    {
// Begin: show method body
        // Render view: forgot password form
        return view('auth.forgot-password');
    }
// End: show method

    // Send a password-reset link to the given email
    public function sendResetLink(Request $request)
// Method: process forgot password form and send reset link
    {
// Begin: sendResetLink method body
        // Validate input: email must be present and valid
        $request->validate(['email' => 'required|email']);
// End: validation call

        // Set: send password reset link via Password facade
        $status = Password::sendResetLink($request->only('email'));

        // Check: if reset link was sent successfully
        return $status === Password::RESET_LINK_SENT
            // Return: back with success status message
            ? back()->with('status', __($status))
            // Return: back with error message on failure
            : back()->withErrors(['email' => __($status)]);
    }
// End: sendResetLink method
}
// End: ForgotPasswordController class
