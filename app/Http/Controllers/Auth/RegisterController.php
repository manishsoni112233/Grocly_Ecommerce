<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Auth;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: WelcomeMail mailable class
use App\Mail\WelcomeMail;
// Import: Customer model
use App\Models\Customer;
// Import: Shop model
use App\Models\Shop;
// Import: Trader model
use App\Models\Trader;
// Import: User model
use App\Models\User;
// Import: Laravel's Registered event
use Illuminate\Auth\Events\Registered;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: DB facade for database transactions
use Illuminate\Support\Facades\DB;
// Import: Hash facade for password hashing
use Illuminate\Support\Facades\Hash;
// Import: Mail facade for sending emails
use Illuminate\Support\Facades\Mail;


// Definition: RegisterController handles customer and trader registration
class RegisterController extends Controller
{
// Begin: class body

    // Show the customer registration form
    public function show()
// Method: display customer registration form
    {
// Begin: show method body
        // Render view: customer registration form
        return view('auth.register');
    }
// End: show method

    // Register a new customer account (urole=Customer, auto-approved)
    public function store(Request $request)
// Method: process customer registration form
    {
// Begin: store method body
        // Validate input: extract and validate customer registration data
        $validated = $request->validate([
            // Validation: first name is required, string, max 100 chars
            'firstname' => 'required|string|max:100',
            // Validation: last name is required, string, max 100 chars
            'lastname' => 'required|string|max:100',
            // Validation: email is required, valid, unique in USERR table
            'email' => 'required|email|unique:USERR,email',
            // Validation: password is required, min 8 chars, must match confirmation
            'password' => 'required|min:8|confirmed',
            // Validation: phone is optional, string, max 20 chars
            'phone' => 'nullable|string|max:20',
            // Validation: address is optional, string, max 100 chars
            'address_line' => 'nullable|string|max:100',
            // Validation: city is optional, string, max 50 chars
            'city' => 'nullable|string|max:50',
            // Validation: post code is optional, string, max 10 chars
            'post_code' => 'nullable|string|max:10',
        ]);
// End: validation rules array

        // Set: create the user record for the new customer
        $user = User::create([
            // Field: customer first name
            'firstname' => $validated['firstname'],
            // Field: customer last name
            'lastname' => $validated['lastname'],
            // Field: customer email
            'email' => $validated['email'],
            // Field: hashed password (bcrypt for Laravel)
            'passwrd' => Hash::make($validated['password']),
            // Field: SHA-256 hash for Oracle APEX auth
            'apex_password_hash' => hash('sha256', $validated['password']),
            // Field: optional phone number
            'phone' => $validated['phone'] ?? null,
            // Field: role set to Customer
            'urole' => 'Customer',
            // Field: auto-verified upon registration
            'isverified' => true,
            // Field: account set as active immediately
            'isactive' => true,
        ]);
// End: user creation array

        // Create: customer profile record linked to the user
        Customer::create([
            // Field: foreign key to user
            'customer_id' => $user->user_id,
            // Field: optional address line
            'address_line' => $validated['address_line'] ?? null,
            // Field: optional city
            'city' => $validated['city'] ?? null,
            // Field: optional post code
            'post_code' => $validated['post_code'] ?? null,
        ]);
// End: customer creation array

        // Event: fire the Registered event for the new user
        event(new Registered($user));

        // Attempt: send welcome email to the new customer
        try {
            // Mail: send WelcomeMail to the user's email with customer flag (false)
            Mail::to($user->email)->send(new WelcomeMail($user, false));
        } catch (\Throwable $e) {
            // Handle error: silently ignore email sending failures
        }
// End: welcome email attempt

        // Redirect: go to login page with success message
        return redirect()->route('login')->with('status', 'Registration successful! Please log in.');
    }
// End: store method

    // Show the trader registration form (separate from customer)
    public function showTraderRegister()
// Method: display trader registration form
    {
// Begin: showTraderRegister method body
        // Render view: trader registration form
        return view('auth.trader-register');
    }
// End: showTraderRegister method

    // Register a new trader — creates User + Trader + Shop in one transaction
    // Limited to 5 active traders; requires admin approval (isverified=false)
    public function storeTraderRegister(Request $request)
// Method: process trader registration form
    {
// Begin: storeTraderRegister method body
        // Set: count currently active traders in the system
        $currentTraderCount = User::whereRaw('LOWER(urole) = ?', ['trader'])
            // Filter: only active traders
            ->where('isactive', 1)
            // Execute: count the results
            ->count();

        // Check: if the platform has reached its maximum of 5 active traders
        if ($currentTraderCount >= 5) {
            // Return: redirect back to registration form with capacity error
            return redirect()->route('auth.trader-register')
                // Flash session data: explain maximum capacity reached
                ->withErrors(['status' => 'The platform has reached its maximum capacity of 5 traders. Trader registration is currently unavailable. Please check back later.'])
                // Input: preserve previous form input
                ->withInput();
        }
// End: trader capacity check block

        // Validate input: extract and validate trader registration data
        $validated = $request->validate([
            // Validation: first name is required, string, max 100 chars
            'firstname' => 'required|string|max:100',
            // Validation: last name is required, string, max 100 chars
            'lastname' => 'required|string|max:100',
            // Validation: email is required, valid, unique in USERR table
            'email' => 'required|email|unique:USERR,email',
            // Validation: password is required, min 8 chars, must match confirmation
            'password' => 'required|min:8|confirmed',
            // Validation: phone is optional, string, max 20 chars
            'phone' => 'nullable|string|max:20',
            // Validation: shop name is required, string, max 150 chars
            'shop_name' => 'required|string|max:150',
            // Validation: shop category is required, string, max 100 chars
            'shop_category' => 'required|string|max:100',
            // Validation: shop address is required, string, max 255 chars
            'shop_address' => 'required|string|max:255',
            // Validation: shop description is optional, string, max 500 chars
            'shop_description' => 'nullable|string|max:500',
            // Validation: delivery distance is optional, integer between 1 and 100
            'delivery_distance' => 'nullable|integer|min:1|max:100',
        ]);
// End: validation rules array

        // Attempt: create user, trader profile, and shop within a DB transaction
        DB::transaction(function () use ($validated) {
            // Set: create the user record for the new trader
            $user = User::create([
                // Field: trader first name
                'firstname' => $validated['firstname'],
                // Field: trader last name
                'lastname' => $validated['lastname'],
                // Field: trader email
                'email' => $validated['email'],
                // Field: hashed password (bcrypt for Laravel)
                'passwrd' => Hash::make($validated['password']),
                // Field: SHA-256 hash for Oracle APEX auth
                'apex_password_hash' => hash('sha256', $validated['password']),
                // Field: optional phone number
                'phone' => $validated['phone'] ?? null,
                // Field: role set to Trader
                'urole' => 'Trader',
                // Field: not verified yet (requires admin approval)
                'isverified' => false,
                // Field: account set as active
                'isactive' => true,
            ]);
// End: user creation array

            // Create: trader profile record linked to the user
            Trader::create([
                // Field: foreign key to user
                'trader_id' => $user->user_id,
                // Field: business name from shop_name field
                'business_name' => $validated['shop_name'],
                // Field: business contact from phone or empty string
                'business_contact_number' => $validated['phone'] ?? '',
            ]);
// End: trader creation array

            // Create: shop record linked to the trader
            Shop::create([
                // Field: foreign key to trader/user
                'trader_id' => $user->user_id,
                // Field: shop name from form
                'shop_name' => $validated['shop_name'],
                // Field: shop type/category from form
                'shop_type' => $validated['shop_category'],
                // Field: optional shop description
                'shop_description' => $validated['shop_description'] ?? null,
                // Field: shop address from form
                'shop_address' => $validated['shop_address'],
            ]);
// End: shop creation array
        });
// End: DB transaction

        // Set: notify all admin users about the new trader application
        $this->notifyAdminsAboutTrader(User::where('email', $validated['email'])->first());

        // Attempt: send welcome email to the new trader
        try {
            // Set: re-fetch the user record
            $user = User::where('email', $validated['email'])->first();
            // Mail: send WelcomeMail with trader flag (true)
            Mail::to($user->email)->send(new WelcomeMail($user, true));
        } catch (\Throwable $e) {
            // Handle error: silently ignore email sending failures
        }
// End: welcome email attempt for trader

        // Redirect: go to login page with pending approval message
        return redirect()->route('login')->with('status', 'Registration submitted! You can login after Admin approves you.');
    }
// End: storeTraderRegister method

    // Email all admins that a new trader needs approval
    private function notifyAdminsAboutTrader(User $user): void
// Method: send email notification to all admins about pending trader
    {
// Begin: notifyAdminsAboutTrader method body
        // Set: query all users with admin role
        $admins = User::whereRaw('LOWER(urole) = ?', ['admin'])->get();

        // Check: if no admin users exist
        if ($admins->isEmpty()) {
            // Return: exit early, nothing to notify
            return;
        }
// End: empty admins check

        // Loop: iterate over each admin user to send notification
        foreach ($admins as $admin) {
            // Attempt: send raw email to this admin
            try {
                // Mail: send plain text email about new trader application
                Mail::raw(
                    // Content: details of the new trader application
                    "A new trader application needs review:\n\nName: {$user->firstname} {$user->lastname}\nEmail: {$user->email}",
                    // Set: configure email recipient and subject
                    function ($message) use ($admin) {
                        // Set: recipient email address
                        $message->to($admin->email)
                            // Set: email subject line
                            ->subject('New Trader Application (Approval Needed)');
                    }
// End: message configuration closure
                );
            } catch (\Throwable $e) {
                // Handle error: silently ignore email sending failures per admin
            }
// End: email attempt for this admin
        }
// End: admin loop
    }
// End: notifyAdminsAboutTrader method
}
// End: RegisterController class
