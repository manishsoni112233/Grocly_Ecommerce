<?php
// ──────────────────────────────────────────────────────────────
// Declare namespace
namespace App\Http\Controllers;
// Import: OrderConfirmationMail Mailable for sending confirmation emails
use App\Mail\OrderConfirmationMail;
// Import: Cart model for cart operations
use App\Models\Cart;
// Import: CartProduct model for cart item operations
use App\Models\CartProduct;
// Import: CollectionSlot model for slot availability checks
use App\Models\CollectionSlot;
// Import: Customer model for customer lookups
use App\Models\Customer;
// Import: Order model for order creation
use App\Models\Order;
// Import: OrderProduct model for order line items
use App\Models\OrderProduct;
// Import: Payment model for payment records
use App\Models\Payment;
// Import: Carbon for date/time calculations
use Carbon\Carbon;
// Import: Request class for HTTP request handling
use Illuminate\Http\Request;
// Import: Auth facade for authentication
use Illuminate\Support\Facades\Auth;
// Import: DB facade for database transactions
use Illuminate\Support\Facades\DB;
// Import: Log facade for error logging
use Illuminate\Support\Facades\Log;
// Import: Mail facade for sending emails
use Illuminate\Support\Facades\Mail;
// Import: PayPal client for payment processing
use Srmklive\PayPal\Services\PayPal as PayPalClient;
// Definition: PayPalController — handles PayPal payment creation, success, and cancellation
class PayPalController extends Controller
// Begin: PayPalController class
{
    // Create a PayPal order and redirect user to PayPal's approval page
// Method: Initialize PayPal payment
    public function payment(Request $request)
// Begin: payment method
    {
// Check: forbid traders from using payments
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
// Check: if checkout session data is missing
        if (! session()->has('checkout')) {
// Begin: missing checkout block
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Please complete the checkout form first.');
// End: redirect
        }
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
// Redirect: to cart with error
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
// End: redirect
        }
// Set: calculate subtotal from cart items
        $subtotal = $cartItems->sum(fn ($item) => (float) $item->product->price * (int) $item->quantity);
// Set: retrieve checkout session data
        $checkout = session()->get('checkout', []);
// Set: extract discount amount
        $discount = (float) ($checkout['discount'] ?? 0);
// Set: calculate total after discount
        $total = $subtotal - $discount;
// Set: store payment total in checkout session
        session()->put('checkout', array_merge($checkout, ['payment_total' => $total]));
// Set: initialize PayPal client with API credentials
        $provider = new PayPalClient;
// Set: configure PayPal API credentials from config
        $provider->setApiCredentials(config('paypal'));
// Set: obtain access token from PayPal
        $provider->getAccessToken();
// Set: create PayPal order with capture intent
        $order = $provider->createOrder([
// Begin: order creation payload
            'intent' => 'CAPTURE',
            'purchase_units' => [[
// Begin: purchase unit
                'amount' => [
// Begin: amount details
                    'currency_code' => 'USD',
                    'value' => number_format($total, 2, '.', ''),
// End: amount details
                ],
// End: purchase unit
            ]],
            'application_context' => [
// Begin: application context
                'cancel_url' => route('payment.cancel'),
                'return_url' => route('payment.success'),
// End: application context
            ],
// End: order creation payload
        ]);
// Check: if PayPal order was created successfully
        if (isset($order['id']) && $order['id'] != null) {
// Begin: successful order block
// Loop: iterate over PayPal response links
            foreach ($order['links'] as $link) {
// Begin: link loop
// Check: if link is the approval URL
                if ($link['rel'] === 'approve') {
// Begin: approve link found
// Redirect: user to PayPal approval page
                    return redirect()->away($link['href']);
// End: redirect
                }
// End: link check
            }
// End: link loop
        }
// Redirect: back to checkout with PayPal error message
        return redirect()->route('checkout.show')->with('error', 'PayPal error: '.($order['error']['message'] ?? 'Payment failed'));
// End: payment method
    }
    // Handle PayPal return — capture payment, create order in DB, send confirmation email
// Method: Handle successful PayPal return
    public function success(Request $request)
// Begin: success method
    {
// Check: if PayPal token is missing
        if (! $request->token) {
// Begin: missing token block
// Redirect: to cancel page
            return redirect()->route('payment.cancel');
// End: redirect
        }
// Set: initialize PayPal client
        $provider = new PayPalClient;
// Set: configure PayPal API credentials
        $provider->setApiCredentials(config('paypal'));
// Set: obtain access token
        $provider->getAccessToken();
// Set: capture the PayPal payment
        $response = $provider->capturePaymentOrder($request->token);
// Check: if payment was not completed
        if (! isset($response['status']) || $response['status'] !== 'COMPLETED') {
// Begin: failed payment block
// Redirect: to cancel page
            return redirect()->route('payment.cancel');
// End: redirect
        }
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is not logged in
        if (! $user) {
// Begin: not authenticated block
// Redirect: to login page
            return redirect()->route('login');
// End: redirect
        }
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
// Redirect: to cart with error
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
// End: redirect
        }
// Set: retrieve checkout session data
        $checkout = session()->get('checkout');
// Check: if checkout session is missing collection slot
        if (! $checkout || ! isset($checkout['collection_slot_id'])) {
// Begin: expired session block
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Checkout session expired. Please try again.');
// End: redirect
        }
// Set: fetch the selected collection slot
        $collectionSlot = CollectionSlot::find($checkout['collection_slot_id']);
// Check: if slot is not available
        if (! $collectionSlot || ! $collectionSlot->is_available) {
// Begin: unavailable slot block
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Selected collection slot is no longer available.');
// End: redirect
        }
// Check: if slot is full (cap at 20)
        $maxOrders = min($collectionSlot->max_orders ?? 20, 20);
        if (($collectionSlot->current_order_count ?? 0) >= $maxOrders) {
// Begin: full slot block
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Selected collection slot is no longer available.');
// End: redirect
        }
// Set: calculate availability window (24 hours from now to 2 weeks)
        $windowStart = now()->addHours(24);
        $windowEnd = now()->addWeeks(2);
// Set: parse slot date
        $slotDate = Carbon::parse($collectionSlot->slot_date);
// Check: allow only Wednesday through Friday based on slot date
        $slotDay = $slotDate->format('l');
        if (! in_array($slotDay, ['Wednesday', 'Thursday', 'Friday'], true)) {
// Begin: invalid day block
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Selected collection slot is not on an allowed day.');
// End: redirect
        }
// Set: extract start time from time range (supports 10-13 or 10:00-13:00)
        $timeRange = str_replace(' ', '', $collectionSlot->time_range ?? '');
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
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Selected collection slot must be 24 hours from now and within 2 weeks.');
// End: redirect
        }
// Set: recalculate subtotal
        $subtotal = $cartItems->sum(fn ($item) => (float) $item->product->price * (int) $item->quantity);
// Set: extract discount from session
        $discount = (float) ($checkout['discount'] ?? 0);
// Set: extract discount note from session
        $discountNote = $checkout['discount_note'] ?? null;
// Set: calculate final total
        $total = $subtotal - $discount;
// Attempt: begin database transaction for order creation
        DB::beginTransaction();
// Attempt: create order and related records
        try {
// Begin: try block
// Set: create the order record
            $order = Order::create([
// Begin: order attributes
                'customer_id' => $customer->customer_id,
                'collection_slot_id' => $collectionSlot->collection_slot_id,
                'order_date' => now(),
                'totalamount' => number_format($total, 2, '.', ''),
                'status' => 'Pending',
                'verifstatus' => 'Pending',
// End: order attributes
            ]);
// Loop: iterate over cart items to create order products
            foreach ($cartItems as $cartItem) {
// Begin: foreach body
// Set: create order product record
                OrderProduct::create([
// Begin: order product attributes
                    'order_id' => $order->order_id,
                    'product_id' => $cartItem->product_id,
                    'shop_id' => $cartItem->product->shop_id,
                    'quantity' => $cartItem->quantity,
                    'unitprice' => $cartItem->product->price,
                    'subtotal' => $cartItem->product->price * $cartItem->quantity,
// End: order product attributes
                ]);
// Set: decrement available stock
                $cartItem->product->decrement('stock_available', $cartItem->quantity);
// End: foreach body
            }
// Set: increment collection slot order count
            $collectionSlot->increment('current_order_count');
// Set: create payment record
            Payment::create([
// Begin: payment attributes
                'order_id' => $order->order_id,
                'paypaltransactionid' => $response['id'] ?? $request->token,
                'paypalemail' => $response['payer']['email_address'] ?? null,
                'amount' => $total,
                'status' => 'Completed',
                'paid_at' => now(),
// End: payment attributes
            ]);
// Check: if cart exists
            if ($cart) {
// Begin: cart exists block
// Set: clear all products from cart
                CartProduct::where('cart_id', $cart->cart_id)->delete();
// End: clear cart
            }
// Set: remove checkout and payment data from session
            session()->forget(['checkout', 'payment_total']);
// Set: commit the database transaction
            DB::commit();
// Attempt: send order confirmation email
            try {
// Begin: email try block
// Set: send confirmation email
                Mail::to($user->email)->send(new OrderConfirmationMail($order));
// Handle error: log email failure
            } catch (\Exception $e) {
// Begin: email catch block
// Log: record email error
                Log::error('Order confirmation email failed: '.$e->getMessage());
// End: email catch block
            }
// Redirect: to order show page with success message
            return redirect()->route('orders.show', $order)->with('success', 'Payment successful! Your order has been placed.');
// Handle error: catch any exception during order creation
        } catch (\Exception $e) {
// Begin: outer catch block
// Set: roll back database transaction
            DB::rollBack();
// Log: capture order creation failure details for troubleshooting
            Log::error('Order creation failed after PayPal capture.', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'user_id' => $user->user_id ?? null,
                'customer_id' => $customer->customer_id ?? null,
                'collection_slot_id' => $checkout['collection_slot_id'] ?? null,
            ]);
// Redirect: back to checkout with error
            return redirect()->route('checkout.show')->with('error', 'Failed to create order. Please contact support.');
// End: outer catch block
        }
// End: success method
    }
    // Handle cancelled PayPal payment — redirect back to checkout
// Method: Handle PayPal payment cancellation
    public function cancel()
// Begin: cancel method
    {
// Redirect: back to checkout with cancellation message
        return redirect()->route('checkout.show')->with('error', 'Payment cancelled.');
// End: cancel method
    }
// End: PayPalController class
}
