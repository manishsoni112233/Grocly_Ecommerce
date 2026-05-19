<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Admin;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: User model
use App\Models\User;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Auth facade
use Illuminate\Support\Facades\Auth;
// Import: Hash facade
use Illuminate\Support\Facades\Hash;


// Definition: AdminLoginController handles admin authentication
class AdminLoginController extends Controller
{
// Begin: class body

    // Show the admin login form
    public function show()
// Method: display the admin login form view
    {
// Begin: show method body
        // Render view: admin login form
        return view('admin.login');
    }
// End: show method

    // Handle admin login form submission
    // Validates credentials, checks role=admin, checks active status,
    // then logs the user in and redirects to admin dashboard
    public function store(Request $request)
// Method: process admin login submission
    {
// Begin: store method body
        // Validate input: extract credentials with validation rules
        $credentials = $request->validate([
            // Validation: email must be present and valid
            'email' => 'required|email',
            // Validation: password is required
            'password' => 'required',
        ]);
// End: validation rules array

        // Set: query user by email from credentials
        $user = User::where('email', $credentials['email'])->first();

        // Check: if user not found or password does not match hash
        if (! $user || ! Hash::check($credentials['password'], $user->passwrd)) {
            // Return: redirect back with invalid credentials error
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
// End: credentials check block

        // Check: if user role is not admin
        if (strtolower($user->urole) !== 'admin') {
            // Return: redirect back with no admin access error
            return back()->withErrors(['email' => 'This account does not have admin access']);
        }
// End: role check block

        // Check: if account is not active
        if (! $user->isactive) {
            // Return: redirect back with account suspended error
            return back()->withErrors(['email' => 'Your account is suspended']);
        }
// End: active status check block

        // Auth: log in the user
        Auth::login($user);

        // Redirect: go to admin dashboard
        return redirect()->route('admin.dashboard');
    }
// End: store method
}
// End: AdminLoginController class
