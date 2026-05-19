<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: Category model for filtering products by category
use App\Models\Category;
// Import: Product model for product queries
use App\Models\Product;
// Import: Shop model for shop-related queries
use App\Models\Shop;
// Import: User model for trader active status
use App\Models\User;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;

// Definition: ProductController extends base Controller
class ProductController extends Controller
{
// Begin: class body
    // Comment: Describe the index method
    // Show paginated product listing with optional category/search/shop filters
    // Method: Display paginated product listing with optional filters
    public function index(Request $request)
    {
// Begin: index method
        // Check: Block traders from accessing customer product listing
        $this->forbidTrader($request);

        // Query: Build base product query with shop and category relations, only from active traders
        $query = Product::with('shop', 'category')
            ->whereHas('shop.trader.user', fn ($q) => $q->where('isactive', true));

        // Set: Initialize current category to null
        $currentCategory = null;
        // Check: If category filter parameter is present in request
        if ($request->has('cat')) {
// Begin: category filter block
            // Query: Find the category by the provided ID
            $currentCategory = Category::find($request->cat);
            // Query: Filter products by the given category_id
            $query->where('category_id', $request->cat);
// End: category filter block
        }

        // Check: If search parameter is present in request
        if ($request->has('search')) {
// Begin: search filter block
            // Query: Apply nested WHERE clause for name or description
            $query->where(function ($q) use ($request) {
// Begin: search where closure
                // Query: Match product name against search term with wildcards
                $q->where('product_name', 'like', '%'.$request->search.'%')
                    // Query: Or match product description against search term
                    ->orWhere('product_description', 'like', '%'.$request->search.'%');
// End: search where closure
            });
// End: search filter block
        }

        // Check: If shop filter parameter is present in request
        if ($request->has('shop')) {
// Begin: shop filter block
            // Query: Filter products by the given shop_id
            $query->where('shop_id', $request->shop);
// End: shop filter block
        }

        // Query: Execute query with pagination (20 products per page)
        $products = $query->paginate(20);
        // Query: Get categories excluding certain common names
        $categories = Category::whereNotIn('category_name', ['Snacks', 'Household', 'Personal Care', 'Frozen Foods', 'Beverages'])->get();
        // Set: Get shops belonging to active traders only
        $activeTraderIds = User::whereRaw('LOWER(urole) = ?', ['trader'])
            ->where('isactive', true)
            ->where('isverified', true)
            ->pluck('user_id');
        $shops = Shop::whereIn('trader_id', $activeTraderIds)->get();

        // Render view: products.index with products, categories, shops, and current category
        return view('products.index', [
// Begin: view data array
            'products' => $products,
            'categories' => $categories,
            'shops' => $shops,
            'category' => $currentCategory,
// End: view data array
        ]);
// End: index method
    }

    // Comment: Describe the show method
    // Show a single product with its approved reviews
    // Method: Display a single product with its approved reviews
    public function show(Product $product, Request $request)
    {
// Begin: show method
        // Check: Block traders from accessing customer product detail
        $this->forbidTrader($request);

        // Query: Eager-load shop, category, approved reviews, and review customer
        $product->load([
// Begin: eager-load array
            'shop',
            'category',
            'reviews' => fn ($q) => $q->approved(),
            'reviews.customer',
// End: eager-load array
        ]);

        // Render view: products.show with the given product
        return view('products.show', ['product' => $product]);
// End: show method
    }
// End: class body
}
