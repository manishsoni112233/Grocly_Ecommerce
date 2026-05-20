<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Admin;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: Order model
use App\Models\Order;
// Import: Product model
use App\Models\Product;
// Import: Shop model
use App\Models\Shop;
// Import: Trader model
use App\Models\Trader;
// Import: User model
use App\Models\User;
// Import: ApexService for external dashboard integration
use App\Services\ApexService;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Auth facade
use Illuminate\Support\Facades\Auth;
// Import: DB facade for database transactions
use Illuminate\Support\Facades\DB;
// Import: Hash facade for password hashing
use Illuminate\Support\Facades\Hash;
// Import: Mail facade for sending emails
use Illuminate\Support\Facades\Mail;
// Import: Trader approved mail
use App\Mail\TraderApprovedMail;


// Definition: AdminDashboardController handles admin dashboard and trader management
class AdminDashboardController extends Controller
{
// Begin: class body

    // Show admin dashboard — redirects to APEX if configured,
    // otherwise renders a Blade dashboard with trader/shop/order stats
    public function index(Request $request)
// Method: display the admin dashboard view
    {
// Begin: index method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Check: if APEX URL is configured in settings
        if (config('apex.url')) {
            // Redirect: send user to external APEX dashboard URL
            return redirect()->away(ApexService::dashboardUrl());
        }
// End: APEX redirect check block

        // Set: query all traders with their shops, ordered by creation date
        $traders = User::whereRaw('LOWER(urole) = ?', ['trader'])
            // Eager load: shops relationship for each trader
            ->with('shops')
            // Order: sort by creation date descending
            ->orderBy('createdat', 'desc')
            // Execute: retrieve the collection
            ->get();

        // Set: query all customers, ordered by creation date
        $customers = User::whereRaw('LOWER(urole) = ?', ['customer'])
            // Eager load: customer profile
            ->with('customer')
            // Order: sort by creation date descending
            ->orderBy('createdat', 'desc')
            // Execute: retrieve the collection
            ->get();

        // Set: build statistics array for dashboard display
        $stats = [
            // Stat: total count of trader users
            'total_traders' => $traders->count(),
            // Stat: count of verified traders
            'verified_traders' => $traders->where('isverified', true)->count(),
            // Stat: total shops in the system
            'total_shops' => Shop::count(),
            // Stat: total products in the system
            'total_products' => Product::count(),
            // Stat: total orders placed
            'total_orders' => Order::count(),
            // Stat: orders with status Pending
            'pending_orders' => Order::where('status', 'Pending')->count(),
            // Stat: total count of customer users
            'total_customers' => $customers->count(),
        ];
// End: stats array

        // Render view: admin dashboard with traders, customers and stats data
        return view('admin.dashboard', compact('traders', 'customers', 'stats'));
    }
// End: index method

    // Admin manually creates a trader (user + trader profile + shop in one transaction)
    public function store(Request $request)
// Method: create a new trader account manually
    {
// Begin: store method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Validate input: extract and validate trader creation form data
        $data = $request->validate([
            // Validation: first name is required, string, max 100 chars
            'firstname' => 'required|string|max:100',
            // Validation: last name is required, string, max 100 chars
            'lastname' => 'required|string|max:100',
            // Validation: email is required, valid, max 255, unique in USERR table
            'email' => 'required|email|max:255|unique:USERR,email',
            // Validation: password is required, string, minimum 6 chars
            'password' => 'required|string|min:6',
            // Validation: phone is optional, string, max 20 chars
            'phone' => 'nullable|string|max:20',
            // Validation: business name is required, string, max 255 chars
            'business_name' => 'required|string|max:255',
            // Validation: business contact is required, string, max 20 chars
            'business_contact' => 'required|string|max:20',
            // Validation: shop name is required, string, max 150 chars
            'shop_name' => 'required|string|max:150',
            // Validation: shop type is optional, string, max 100 chars
            'shop_type' => 'nullable|string|max:100',
            // Validation: shop address is optional, string, max 255 chars
            'shop_address' => 'nullable|string|max:255',
        ]);
// End: validation rules array

        // Attempt: create user, trader profile, and shop within a DB transaction
        $user = null;
        DB::transaction(function () use ($data, &$user) {
            // Set: create the user record
            $user = User::create([
                // Field: trader first name
                'firstname' => $data['firstname'],
                // Field: trader last name
                'lastname' => $data['lastname'],
                // Field: trader email
                'email' => $data['email'],
                // Field: hashed password
                'passwrd' => Hash::make($data['password']),
                // Field: optional phone number
                'phone' => $data['phone'],
                // Field: role set to Trader
                'urole' => 'Trader',
                // Field: apex password hash
                'apex_password_hash' => hash('sha256', $data['password']),
                // Field: auto-verified by admin
                'isverified' => true,
                // Field: account set as active
                'isactive' => true,
            ]);
// End: user creation array

            // Create: trader profile record linked to the user
            Trader::create([
                // Field: foreign key to user
                'trader_id' => $user->user_id,
                // Field: business name from form
                'business_name' => $data['business_name'],
                // Field: business contact number from form
                'business_contact_number' => $data['business_contact'],
            ]);
// End: trader creation

            // Create: shop record linked to the trader
            Shop::create([
                // Field: foreign key to trader/user
                'trader_id' => $user->user_id,
                // Field: shop name from form
                'shop_name' => $data['shop_name'],
                // Field: shop type from form
                'shop_type' => $data['shop_type'],
                // Field: shop address from form
                'shop_address' => $data['shop_address'],
            ]);
// End: shop creation
        });
// End: DB transaction

        // Mail: send trader approval email
        if ($user) {
            try {
                Mail::to($user->email)->send(new TraderApprovedMail($user));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Trader approval email failed for '.$user->email.': '.$e->getMessage());
            }
        }

        // Redirect: back to admin dashboard with success message
        return redirect()->route('admin.dashboard')
            // Flash session data: trader created confirmation message
            ->with('status', 'Trader "'.$data['firstname'].' '.$data['lastname'].'" created successfully.');
    }
// End: store method

    // Impersonate a trader — logs admin in as that trader to see their view
    public function loginAsTrader(Request $request, User $trader)
// Method: log admin in as a specific trader
    {
// Begin: loginAsTrader method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Check: if targeted user's role is not trader
        if (strtolower($trader->urole) !== 'trader') {
            // Return: redirect back with error message
            return back()->withErrors(['error' => 'Selected user is not a trader.']);
        }
// End: trader role validation

        // Auth: log in as the selected trader
        Auth::login($trader);

        // Redirect: to trader dashboard with impersonation notice
        return redirect()->route('trader.dashboard')
            // Flash session data: confirm successful impersonation
            ->with('status', 'Logged in as '.$trader->firstname.' '.$trader->lastname.'.');
    }
// End: loginAsTrader method

    // Show customer management page — list all customers with enable/disable controls
    public function customerManagement(Request $request)
// Method: display the customer management view
    {
// Begin: customerManagement method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Set: query all customers ordered by creation date
        $customers = User::whereRaw('LOWER(urole) = ?', ['customer'])
            // Eager load: customer profile for address info
            ->with('customer')
            // Order: sort by creation date descending
            ->orderBy('createdat', 'desc')
            // Execute: retrieve the collection
            ->get();

        // Render view: admin customer management page
        return view('admin.customers', compact('customers'));
    }
// End: customerManagement method

    // Toggle customer active status — enable or disable a customer account
    public function toggleCustomerStatus(Request $request, User $user)
// Method: toggle the isactive flag on a customer user
    {
// Begin: toggleCustomerStatus method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Check: if targeted user's role is not customer
        if (strtolower($user->urole) !== 'customer') {
            // Return: redirect back with error message
            return back()->withErrors(['error' => 'Selected user is not a customer.']);
        }
// End: customer role validation

        // Toggle: flip the isactive boolean
        $user->isactive = ! $user->isactive;
        // Persist: save the change to database
        $user->save();

        // Set: human-readable status label
        $status = $user->isactive ? 'enabled' : 'disabled';

        // Redirect: back to admin dashboard with confirmation
        return redirect()->route('admin.dashboard')
            // Flash session data: toggle result message
            ->with('status', 'Customer "'.$user->firstname.' '.$user->lastname.'" has been '.$status.'.');
    }
// End: toggleCustomerStatus method

    // Gate check: only admin role passes
    private function ensureAdmin(Request $request): void
// Method: guard to verify the authenticated user is an admin
    {
// Begin: ensureAdmin method body
        // Set: retrieve the authenticated user from request
        $user = $request->user();
        // Check: if user is not authenticated or role is not admin
        if (! $user || strtolower($user->urole) !== 'admin') {
            // Error: abort with 403 Unauthorized status
            abort(403, 'Unauthorized.');
        }
// End: admin role check block
    }
// End: ensureAdmin method
}
// End: AdminDashboardController class
