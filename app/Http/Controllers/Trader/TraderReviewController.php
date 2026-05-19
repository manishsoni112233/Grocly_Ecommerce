<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ManagesTraderShop;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class TraderReviewController extends Controller
{
    use ManagesTraderShop;

    public function index(Request $request)
    {
        $shop = $this->getTraderShop($request);

        $productIds = Product::where('shop_id', $shop->shop_id)->pluck('product_id');
        $productReviews = Review::whereIn('product_id', $productIds)
            ->with(['product', 'customer'])
            ->latest('created_at')
            ->get();

        $shopReviews = collect();

        return view('trader.reviews.index', compact('shop', 'shopReviews', 'productReviews'));
    }

    public function toggleHidden(Request $request, Review $review)
    {
        $shop = $this->getTraderShop($request);

        $newStatus = $review->status === 'Approved' ? 'Rejected' : 'Approved';

        $review->update([
            'status' => $newStatus,
        ]);

        return back()->with('status', $newStatus === 'Approved'
            ? 'Review approved and visible to customers.'
            : 'Review rejected and hidden from customers.');
    }
}
