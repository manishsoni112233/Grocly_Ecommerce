<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Admin;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: Shop model
use App\Models\Shop;
// Import: User model
use App\Models\User;
// Import: Trader approved mail
use App\Mail\TraderApprovedMail;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Mail facade for sending emails
use Illuminate\Support\Facades\Mail;


// Definition: TraderApprovalController handles admin approval of pending traders
class TraderApprovalController extends Controller
{
// Begin: class body

    // List all traders awaiting admin approval (isverified = false)
    public function index(Request $request)
// Method: display all pending traders awaiting approval
    {
// Begin: index method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Set: query all unverified traders ordered by creation date
        $pendingTraders = User::whereRaw('LOWER(urole) = ?', ['trader'])
            // Filter: only traders not yet verified
            ->where('isverified', false)
            // Order: newest first
            ->orderBy('createdat', 'desc')
            // Execute: retrieve the collection
            ->get();

        // Set: fetch shops for pending traders, keyed by trader_id
        $shops = Shop::whereIn('trader_id', $pendingTraders->pluck('user_id'))
            // Execute: retrieve the shops collection
            ->get()
            // Map: index shops by their trader_id for easy lookup
            ->keyBy('trader_id');

        // Render view: trader approvals page with pending traders and their shops
        return view('admin.trader-approvals', compact('pendingTraders', 'shops'));
    }
// End: index method

    // Approve a pending trader — sets isverified and isactive to true
    public function approve(Request $request, User $user)
// Method: approve a pending trader account
    {
// Begin: approve method body
        // Set: verify the requesting user is an admin
        $this->ensureAdmin($request);

        // Check: if targeted user's role is not trader
        if (strtolower($user->urole) !== 'trader') {
            // Return: redirect back with error message
            return redirect()->back()->withErrors(['status' => 'Selected user is not a trader.']);
        }
// End: trader role validation

        // Set: update trader verification and active status to true
        $user->update([
            // Field: mark trader as verified
            'isverified' => true,
            // Field: activate the trader account
            'isactive' => true,
        ]);
// End: user update array

        // Mail: send trader approval email
        try {
            Mail::to($user->email)->send(new TraderApprovedMail($user));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Trader approval email failed for '.$user->email.': '.$e->getMessage());
        }

        // Redirect: back to approvals list with success message
        return redirect()->route('admin.trader-approvals')->with('status', 'Trader approved successfully.');
    }
// End: approve method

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
// End: TraderApprovalController class
