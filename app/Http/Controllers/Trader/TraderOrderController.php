<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers\Trader;

// Import: Base Controller class
use App\Http\Controllers\Controller;
// Import: ManagesTraderShop trait for shared shop logic
use App\Http\Controllers\Traits\ManagesTraderShop;
// Import: Order model
use App\Models\Order;
// Import: OrderProduct pivot model
use App\Models\OrderProduct;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Rule class for validation rules
use Illuminate\Validation\Rule;

// Definition: TraderOrderController extends base Controller
class TraderOrderController extends Controller
// Begin: class body
{

    // Trait: Inject ManagesTraderShop helper methods
    use ManagesTraderShop;

    // Set: Define the allowed order status transitions
    private const ALLOWED_STATUSES = ['Pending', 'Processing', 'Ready', 'Collected', 'Cancelled'];

    // List all orders containing products from this trader's shop
    // Method: List all orders for the trader's shop
    public function index(Request $request)
// Begin: index method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);

        // Query: Get distinct order IDs for this shop
        $orderIds = OrderProduct::where('shop_id', $shop->shop_id)
            // Filter: Ensure unique order IDs
            ->distinct()
            // Execute: Retrieve order_id column values
            ->pluck('order_id');

        // Query: Get all orders with their items for this shop
        $orders = Order::whereIn('order_id', $orderIds)
            // Eager load: Load customer user and filtered items with product
            ->with(['customer.user', 'items' => function ($query) use ($shop) {
                // Filter: Only items belonging to this shop
                $query->where('shop_id', $shop->shop_id)->with('product');
            // End: items sub-query
            }])
            // Order: Sort by order date descending
            ->latest('order_date')
            // Execute: Fetch all results
            ->get();

        // Return: Render the orders index view
        return view('trader.orders.index', compact('shop', 'orders'));
// End: view() call
    }
// End: index method

    // Update the status of an order (Pending Processing Ready Collected)
    // Method: Update the status of an order
    public function update(Request $request, Order $order)
// Begin: update method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);

        // Query: Check if the order belongs to this shop
        $belongsToShop = OrderProduct::where('order_id', $order->order_id)
            // Filter: Match by shop ID
            ->where('shop_id', $shop->shop_id)
            // Execute: Check if any records exist
            ->exists();

        // Check: If order does not belong to this shop
        if (! $belongsToShop) {
            // Abort: Return 403 Forbidden with error message
            abort(403, 'This order does not belong to your shop.');
        // End: if block
        }

        // Validate input: Validate the new status against allowed values
        $validated = $request->validate([
            // Rule: Status is required, must be a string, and must be one of the allowed statuses
            'status' => ['required', 'string', Rule::in(self::ALLOWED_STATUSES)],
        // End: validation rules array
        ]);

        // Query: Update the order status
        $order->update(['status' => $validated['status']]);

        // Redirect: Back to orders index with success message
        return redirect()->route('trader.orders.index')
            // Flash session data: Flash a success status message
            ->with('status', 'Order #'.$order->order_id.' marked as '.$validated['status'].'.');
// End: redirect chain
    }
// End: update method
}
// End: class definition
