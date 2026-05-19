<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: Customer model for fetching customer record
use App\Models\Customer;
// Import: Review model for creating reviews
use App\Models\Review;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;
// Import: Auth facade for authenticated user
use Illuminate\Support\Facades\Auth;

// Definition: ReviewController extends base Controller
class ReviewController extends Controller
{
// Begin: class body
    // Comment: Describe the store method
    // Submit a product review (status=Pending until admin approves)
    // Method: Submit a new product review
    public function store(Request $request)
    {
// Begin: store method
        // Check: Block traders from submitting reviews
        $this->forbidTrader($request);

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If no user is authenticated
        if (! $user) {
// Begin: unauthenticated check
            // Redirect: Send to login page
            return redirect()->route('login');
// End: unauthenticated check
        }

        // Validate input: Validate product_id, comments, and rating
        $validated = $request->validate([
// Begin: validation rules
            'product_id' => 'required|exists:PRODUCT,product_id',
            'comments' => 'nullable|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
// End: validation rules
        ]);

        // Query: Find customer record matching the authenticated user
        $customer = Customer::where('customer_id', $user->user_id)->first();
        $customerId = $customer?->customer_id;

        // Check: If review already exists for this customer + product, update it
        $existing = Review::where('product_id', $validated['product_id'])
            ->where('customer_id', $customerId)
            ->first();

        if ($existing) {
// Begin: update existing review
            $existing->update([
                'rating' => $validated['rating'],
                'comments' => $validated['comments'] ?? '',
                'status' => 'Approved',
            ]);
// End: update existing review
        } else {
// Begin: create new review
            Review::create([
                'product_id' => $validated['product_id'],
                'customer_id' => $customerId,
                'rating' => $validated['rating'],
                'comments' => $validated['comments'] ?? '',
                'status' => 'Approved',
            ]);
// End: create new review
        }

        // Redirect: Back to the previous page with success flash message
        return back()->with('success', 'Review submitted for approval');
// End: store method
    }
// End: class body
}
