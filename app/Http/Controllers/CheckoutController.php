<?php
// ──────────────────────────────────────────────────────────────
// Declare namespace
namespace App\Http\Controllers;
// Import: Cart model for cart lookup
use App\Models\Cart;
// Import: CartProduct model for cart items
use App\Models\CartProduct;
// Import: CollectionSlot model for available slots
use App\Models\CollectionSlot;
// Import: Customer model for customer lookups
use App\Models\Customer;
// Import: Order model for order creation and loyalty discount checks
use App\Models\Order;
// Import: Product model for stock and price checks
use App\Models\Product;
// Import: Carbon for date/time calculations
use Carbon\Carbon;
// Import: Request class for HTTP request handling
use Illuminate\Http\Request;
// Import: Auth facade for authentication
use Illuminate\Support\Facades\Auth;
// Definition: CheckoutController — handles checkout display and store
class CheckoutController extends Controller
// Begin: CheckoutController class
{
    // Display checkout page with cart items, collection slots, and loyalty discount
// Method: Show the checkout page
    public function show()
// Begin: show method
    {
// Check: forbid traders from accessing checkout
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
// Set: lookup customer record for this user
        $customer = Customer::where('customer_id', $user->user_id)->first();
// Set: initialize empty cart items collection
        $cartItems = collect();
// Check: if customer exists
        if ($customer) {
// Begin: customer found block
// Set: fetch cart for this customer
            $cart = Cart::where('customer_id', $customer->customer_id)->first();
// Check: if cart exists
            if ($cart) {
// Begin: cart found block
// Set: load cart products with product and shop relations
                $cartItems = CartProduct::where('cart_id', $cart->cart_id)
                    ->with('product.shop')
                    ->get();
// End: cart found block
            }
// End: cart existence check
        }
// Check: if cart is empty
        if ($cartItems->isEmpty()) {
// Begin: empty cart block
// Redirect: back to cart with error flash
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
// End: redirect
        }
// Set: calculate availability window (24 hours from now to 2 weeks)
        $windowStart = now()->addHours(24);
        $windowEnd = now()->addWeeks(2);
// Set: ensure upcoming collection slots exist
        $this->ensureUpcomingSlots($windowStart, $windowEnd);
// Set: query available collection slots for Wednesday-Friday
                $collectionSlots = CollectionSlot::where(function ($query) {
                        $query->where('is_available', true)
                                ->orWhereNull('is_available');
                })
                        ->get()
// Begin: filter slots that are within the availability window
                        ->filter(function ($slot) use ($windowStart, $windowEnd) {
// Begin: filter callback
// Set: parse slot date
                                $slotDate = Carbon::parse($slot->slot_date);
// Check: allow only Wednesday through Friday based on slot date
                                $slotDay = $slotDate->format('l');
                                if (! in_array($slotDay, ['Wednesday', 'Thursday', 'Friday'], true)) {
                                        return false;
                                }
// Set: extract start time from time range (supports 10-13 or 10:00-13:00)
                                $timeRange = str_replace(' ', '', $slot->time_range ?? '');
                                $timeParts = explode('-', $timeRange);
                                $startRaw = trim($timeParts[0] ?? '');
                                if ($startRaw !== '' && ! str_contains($startRaw, ':')) {
                                        $startRaw .= ':00';
                                }
// Set: build slot start datetime
                                $slotStart = Carbon::parse($slotDate->format('Y-m-d').' '.$startRaw);
// Return: include if start datetime is within window
                                return $slotStart->betweenIncluded($windowStart, $windowEnd);
// End: filter callback
                        })
                        ->sortBy(fn ($slot) => $slot->slot_date->format('Y-m-d').' '.$slot->time_range)
                        ->values();
// Set: calculate subtotal from cart items
        $subtotal = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);
// Set: check if user is eligible for loyalty discount
        $loyaltyEligible = Order::loyaltyDiscountEligible($user->user_id);
// Set: get loyalty discount rate
        $discountRate = Order::loyaltyDiscountRate();
// Set: calculate discount amount if eligible
        $discount = $loyaltyEligible ? round($subtotal * $discountRate, 2) : 0;
// Set: calculate total after discount
        $total = $subtotal - $discount;
// Render view: checkout page with all computed data
        return view('checkout.show', [
// Begin: view data array
            'cartItems' => $cartItems,
            'collectionSlots' => $collectionSlots,
            'subtotal' => $subtotal,
            'loyaltyEligible' => $loyaltyEligible,
            'discountRate' => $discountRate,
            'discount' => $discount,
            'total' => $total,
// End: view data array
        ]);
// End: show method
    }
    // Validate and store checkout data in session, redirect to PayPal
// Method: Store checkout data and redirect to payment
    public function store(Request $request)
// Begin: store method
    {
// Check: forbid traders from storing checkout
        $this->forbidTrader($request);
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is not logged in
        if (! $user) {
// Begin: not authenticated block
// Redirect: to login page
            return redirect()->route('login');
// End: redirect
        }
// Validate input: collection slot, payment method, and notes
        $validated = $request->validate([
// Begin: validation rules
            'collection_slot_id' => 'nullable|exists:COLLECTION_SLOT,collection_slot_id',
            'slot' => 'nullable|string',
            'payment_method' => 'required|in:paypal',
            'notes' => 'nullable|string|max:500',
// End: validation rules
        ]);
// Set: lookup customer record
        $customer = Customer::where('customer_id', $user->user_id)->first();
// Set: initialize empty cart items collection
        $cartItems = collect();
// Check: if customer exists
        if ($customer) {
// Begin: customer found block
// Set: fetch cart for this customer
            $cart = Cart::where('customer_id', $customer->customer_id)->first();
// Check: if cart exists
            if ($cart) {
// Begin: cart found block
// Set: load cart products with product relation
                $cartItems = CartProduct::where('cart_id', $cart->cart_id)
                    ->with('product')
                    ->get();
// End: cart found block
            }
// End: cart existence check
        }
// Check: if cart is empty
        if ($cartItems->isEmpty()) {
// Begin: empty cart block
// Redirect: back with error
            return back()->with('error', 'Cart is empty');
// End: redirect
        }
// Set: initialize subtotal counter
        $subtotal = 0;
// Loop: iterate over each cart item
        foreach ($cartItems as $cartItem) {
// Begin: foreach body
// Set: find the product
            $product = Product::find($cartItem->product_id);
// Check: if product not found or not available
            if (! $product || ! $product->is_available) {
// Begin: unavailable product block
// Redirect: back with error about unavailable product
                return back()->with('error', "Product '{$cartItem->product->product_name}' is no longer available.");
// End: error
            }
// Check: if stock is insufficient
            if ($product->stock_available < $cartItem->quantity) {
// Begin: insufficient stock block
// Redirect: back with error about insufficient stock
                return back()->with('error', "Insufficient stock for '{$product->product_name}'. Available: {$product->stock_available}, requested: {$cartItem->quantity}.");
// End: error
            }
// Set: add to subtotal
            $subtotal += (float) $product->price * (int) $cartItem->quantity;
// End: foreach body
        }
// Set: check loyalty discount eligibility
        $loyaltyEligible = Order::loyaltyDiscountEligible($user->user_id);
// Set: get discount rate
        $discountRate = Order::loyaltyDiscountRate();
// Set: calculate discount
        $discount = $loyaltyEligible ? round($subtotal * $discountRate, 2) : 0;
// Set: calculate total
        $total = $subtotal - $discount;
// Set: get collection slot ID from validated input or null
        $collectionSlotId = $validated['collection_slot_id'] ?? null;
// Check: if no direct slot ID but slot string provided
        if (! $collectionSlotId && ! empty($validated['slot'])) {
// Begin: parse slot string block
// Set: split slot string into date and range
            [$date, $range] = explode('|', $validated['slot'].'|');
// Set: look up collection slot by date and time range
            $slot = CollectionSlot::whereDate('slot_date', $date)->where('time_range', $range)->first();
// Check: if slot found
            if ($slot) {
// Begin: slot found block
// Set: use found slot ID
                $collectionSlotId = $slot->collection_slot_id;
// End: assignment
            }
// End: slot lookup
        }
// Check: if no valid collection slot ID
        if (! $collectionSlotId) {
// Begin: missing slot block
// Redirect: back with error
            return back()->with('error', 'Please select a valid collection slot.');
// End: error
        }
// Set: fetch the selected collection slot model
        $slotModel = CollectionSlot::find($collectionSlotId);
// Check: if slot not available or full
        $maxOrders = min($slotModel->max_orders ?? 20, 20);
        if (! $slotModel || ! $slotModel->is_available || ($slotModel->current_order_count ?? 0) >= $maxOrders) {
// Begin: unavailable slot block
// Redirect: back with error
            return back()->with('error', 'Selected collection slot is no longer available.');
// End: error
        }
// Set: calculate availability window (24 hours from now to 2 weeks)
        $windowStart = now()->addHours(24);
        $windowEnd = now()->addWeeks(2);
// Set: parse the slot date
        $slotDate = Carbon::parse($slotModel->slot_date);
// Check: allow only Wednesday through Friday based on slot date
        $slotDay = $slotDate->format('l');
        if (! in_array($slotDay, ['Wednesday', 'Thursday', 'Friday'], true)) {
// Begin: invalid day block
// Redirect: back with error
            return back()->with('error', 'Selected collection slot is not on an allowed day.');
// End: error
        }
// Set: extract start time from time range (supports 10-13 or 10:00-13:00)
        $timeRange = str_replace(' ', '', $slotModel->time_range ?? '');
        $timeParts = explode('-', $timeRange);
        $startRaw = trim($timeParts[0] ?? '');
        if ($startRaw !== '' && ! str_contains($startRaw, ':')) {
            $startRaw .= ':00';
        }
// Set: build slot start datetime
        $slotStart = Carbon::parse($slotDate->format('Y-m-d').' '.$startRaw);
// Check: if slot start is outside the window
        if (! $slotStart->betweenIncluded($windowStart, $windowEnd)) {
// Begin: out of window block
// Redirect: back with error
            return back()->with('error', 'Selected collection slot must be 24 hours from now and within 2 weeks.');
// End: error
        }
// Set: store checkout data in session
        session()->put('checkout', [
// Begin: checkout session data
            'collection_slot_id' => $collectionSlotId,
            'notes' => $validated['notes'] ?? null,
            'discount' => $discount,
            'discount_note' => $loyaltyEligible ? 'Loyalty Discount ('.($discountRate * 100).'% off)' : null,
// End: checkout session data
        ]);
// Redirect: to PayPal payment page
        return redirect()->route('payment.paypal');
// End: store method
    }
        // Ensure collection slots exist for Wed–Fri within the window
        private function ensureUpcomingSlots($windowStart, $windowEnd): void
        {
                $startDate = Carbon::parse($windowStart)->startOfDay();
                $endDate = Carbon::parse($windowEnd)->startOfDay();
                $timeRanges = ['10:00-13:00', '13:00-16:00', '16:00-19:00'];

                for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                        $dayName = $date->format('l');
                        if (! in_array($dayName, ['Wednesday', 'Thursday', 'Friday'], true)) {
                                continue;
                        }

                        foreach ($timeRanges as $range) {
                                $exists = CollectionSlot::whereDate('slot_date', $date->toDateString())
                                        ->where('time_range', $range)
                                        ->exists();

                                if (! $exists) {
                                        CollectionSlot::create([
                                                'slot_date' => $date->toDateString(),
                                                'time_range' => $range,
                                                'day_of_week' => $dayName,
                                                'max_orders' => 20,
                                                'current_order_count' => 0,
                                                'is_available' => true,
                                        ]);
                                }
                        }
                }
        }
// End: CheckoutController class
}
