<?php
// ──────────────────────────────────────────────────────────────
// Declare namespace
namespace App\Http\Controllers;
// Import: Order model for order queries
use App\Models\Order;
// Import: Auth facade for authentication
use Illuminate\Support\Facades\Auth;
// Definition: OrderController — handles order display and history
class OrderController extends Controller
// Begin: OrderController class
{
    // Show a single order's details (only if it belongs to the authenticated customer)
// Method: Display a single order
    public function show(Order $order)
// Begin: show method
    {
// Check: forbid traders from viewing orders
        $this->forbidTrader();
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is not logged in
        if (! $user) {
// Begin: not authenticated block
// Redirect: back with unauthorized error
            return back()->with('error', 'Unauthorized');
// End: error
        }
// Set: get customer relationship from user
        $customer = $user->customer;
// Check: if customer not found or order doesn't belong to this customer
        if (! $customer || (int) $order->customer_id !== (int) $customer->customer_id) {
// Begin: unauthorized block
// Redirect: back with unauthorized error
            return back()->with('error', 'Unauthorized');
// End: error
        }
// Set: eager load order relationships
        $order->load('items.product', 'items.shop', 'collectionSlot', 'payment');
// Set: assume reviews are allowed
        $canReview = true;
// Render view: order details page
        return view('orders.show', ['order' => $order, 'canReview' => $canReview]);
// End: show method
    }
    // Show paginated order history for the authenticated customer
// Method: Display order history
    public function history()
// Begin: history method
    {
// Check: forbid traders from viewing order history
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
// Set: get customer relationship from user
        $customer = $user->customer;
// Set: query orders for this customer with pagination
        $orders = Order::where('customer_id', $customer?->customer_id)
            ->with('collectionSlot')
            ->orderBy('createdat', 'desc')
            ->paginate(15);
// Render view: order history page
        return view('orders.history', ['orders' => $orders]);
// End: history method
    }
// End: OrderController class
}
