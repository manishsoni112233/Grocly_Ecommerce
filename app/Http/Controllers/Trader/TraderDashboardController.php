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
// Import: Product model
use App\Models\Product;
// Import: Review model
use App\Models\Review;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: DB facade for raw queries
use Illuminate\Support\Facades\DB;

// Definition: TraderDashboardController extends base Controller
class TraderDashboardController extends Controller
// Begin: class body
{

    // Trait: Inject ManagesTraderShop helper methods
    use ManagesTraderShop;

    // Show trader dashboard with product/order/review counts, low-stock alerts, and monthly sales chart data
    // Method: Display the trader dashboard with aggregated data
    public function index(Request $request)
// Begin: index method
    {

        // Set: Get the authenticated user
        $user = $request->user();
        // Set: Get the currently active shop
        $shop = $this->getActiveShop($request);

        // Query: Count total products in the active shop
        $productCount = Product::where('shop_id', $shop->shop_id)->count();

        // Set: Define low-stock threshold value
        $lowStockThreshold = 5;
        // Query: Find products with stock at or below the threshold
        $lowStockProducts = Product::where('shop_id', $shop->shop_id)
            // Filter: Stock is at or below the low threshold
            ->where('stock_available', '<=', $lowStockThreshold)
            // Filter: Stock is still positive (not out of stock)
            ->where('stock_available', '>', 0)
            // Order: Sort by stock quantity ascending
            ->orderBy('stock_available')
            // Limit: Retrieve only top 10 low-stock products
            ->take(10)
            // Execute: Fetch the results
            ->get();

        // Query: Count products that are completely out of stock
        $outOfStock = Product::where('shop_id', $shop->shop_id)
            // Filter: Stock is zero or negative
            ->where('stock_available', '<=', 0)
            // Execute: Count matching products
            ->count();

        // Query: Get distinct order IDs associated with this shop
        $orderIds = OrderProduct::where('shop_id', $shop->shop_id)
            // Filter: Ensure only unique order IDs
            ->distinct()
            // Execute: Retrieve order_id column values
            ->pluck('order_id');
        // Set: Count the total number of orders
        $orderCount = $orderIds->count();

        // Query: Get all product IDs for this shop
        $productIds = Product::where('shop_id', $shop->shop_id)->pluck('product_id');
        // Query: Count reviews for all products in this shop
        $reviewCount = Review::whereIn('product_id', $productIds)->count();

        // Query: Get the 5 most recent orders for this shop
        $recentOrders = Order::whereIn('order_id', $orderIds)
            // Eager load: Load customer and user relationships
            ->with('customer.user')
            // Order: Sort by order date descending
            ->latest('order_date')
            // Limit: Only retrieve 5 orders
            ->take(5)
            // Execute: Fetch the results
            ->get();

        // Query: Build monthly sales aggregation with revenue and order count
        $monthlySales = OrderProduct::select(
            // Select: Format order date as year-month string
            DB::raw("TO_CHAR(o.order_date, 'YYYY-MM') as month"),
            // Select: Calculate total revenue (unit price * quantity)
            DB::raw('SUM(op.unitprice * op.quantity) as revenue'),
            // Select: Count distinct orders per month
            DB::raw('COUNT(DISTINCT op.order_id) as order_count')
        )
            // From: Use ORDER_PRODUCT table with alias
            ->from('ORDER_PRODUCT as op')
            // Join: ORDERS table on order_id
            ->join('ORDERS as o', 'o.order_id', '=', 'op.order_id')
            // Filter: Only products belonging to this shop
            ->where('op.shop_id', $shop->shop_id)
            // Filter: Exclude cancelled orders
            ->where('o.status', '!=', 'Cancelled')
            // Group: Aggregate results by year-month
            ->groupBy(DB::raw("TO_CHAR(o.order_date, 'YYYY-MM')"))
            // Order: Sort by month descending
            ->orderBy('month', 'desc')
            // Limit: Retrieve last 12 months of data
            ->take(12)
            // Execute: Fetch the results
            ->get();

        // Set: Calculate total revenue from monthly sales data
        $totalRevenue = $monthlySales->sum('revenue');

        // Return: Render the trader dashboard view with all data
        return view('trader.dashboard', compact(
            // Pass: Authenticated user object
            'user',
            // Pass: Active shop object
            'shop',
            // Pass: Product count integer
            'productCount',
            // Pass: Order count integer
            'orderCount',
            // Pass: Review count integer
            'reviewCount',
            // Pass: Recent orders collection
            'recentOrders',
            // Pass: Low-stock products collection
            'lowStockProducts',
            // Pass: Low-stock threshold value
            'lowStockThreshold',
            // Pass: Out-of-stock count integer
            'outOfStock',
            // Pass: Monthly sales collection
            'monthlySales',
            // Pass: Total revenue float
            'totalRevenue'
        ));
// End: compact() call
    }
// End: index method
}
// End: class definition
