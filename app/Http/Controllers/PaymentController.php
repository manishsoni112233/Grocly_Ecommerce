<?php
// ──────────────────────────────────────────────────────────────
// Declare namespace
namespace App\Http\Controllers;
// Import: Payment model for payment queries
use App\Models\Payment;
// Import: Auth facade for authentication
use Illuminate\Support\Facades\Auth;
// Definition: PaymentController — handles payment history display
class PaymentController extends Controller
// Begin: PaymentController class
{
    // Show paginated payment history for the authenticated customer
// Method: Display payment history
    public function index()
// Begin: index method
    {
// Check: forbid traders from viewing payments
        $this->forbidTrader();
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is not logged in
        if (! $user) {
// Begin: not authenticated block
// Redirect: to login page
            return redirect()->route('login');
// End: redirect
        }
// Set: query payments belonging to this customer's orders
        $payments = Payment::whereHas('order', function ($q) use ($user) {
// Begin: whereHas callback
// Set: filter by customer ID
            $q->where('customer_id', $user->customer?->customer_id);
// End: whereHas callback
        })
            ->with('order')
            ->orderBy('paid_at', 'desc')
            ->paginate(15);
// Render view: payments index page
        return view('payments.index', compact('payments'));
// End: index method
    }
// End: PaymentController class
}
