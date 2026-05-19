<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers\Trader;

// Import: Base Controller class
use App\Http\Controllers\Controller;
// Import: ManagesTraderShop trait for shared shop logic
use App\Http\Controllers\Traits\ManagesTraderShop;
// Import: Category model
use App\Models\Category;
// Import: Product model
use App\Models\Product;
// Import: Shop model
use App\Models\Shop;
// Import: HTTP Request class
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// Definition: TraderProductController extends base Controller
class TraderProductController extends Controller
// Begin: class body
{

    // Trait: Inject ManagesTraderShop helper methods
    use ManagesTraderShop;

    // List all products belonging to the active shop
    // Method: List all products for the active shop
    public function index(Request $request)
// Begin: index method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Query: Get all products for this shop ordered by newest first
        $products = Product::where('shop_id', $shop->shop_id)->latest('product_id')->get();

        // Return: Render the products index view
        return view('trader.products.index', compact('shop', 'products'));
// End: view() call
    }
// End: index method

    // Show the create-product form with category list
    // Method: Show the create product form
    public function create(Request $request)
// Begin: create method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Query: Get all categories ordered by name
        $categories = Category::orderBy('category_name')->get();

        // Return: Render the product creation form
        return view('trader.products.create', compact('shop', 'categories'));
// End: view() call
    }
// End: create method

    // Store a new product (with optional image upload) for the active shop
    // Method: Store a newly created product
    public function store(Request $request)
// Begin: store method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);

        // Validate input: Validate all incoming product data
        $validated = $request->validate([
            // Rule: Product name is required
            'product_name' => 'required|string|max:150',
            // Rule: Category must exist in the CATEGORYS table
            'category_id' => 'required|integer|exists:CATEGORYS,category_id',
            // Rule: Price must be numeric and non-negative
            'price' => 'required|numeric|min:0',
            // Rule: Quantity per item is required
            'quantity_per_item' => 'required|integer|min:1',
            // Rule: Stock available is required
            'stock_available' => 'required|integer|min:0',
            // Rule: Minimum order quantity is required
            'minimum_order' => 'required|integer|min:1',
            // Rule: Maximum order quantity is optional
            'maximum_order' => 'nullable|integer|min:1',
            // Rule: Product description is optional
            'product_description' => 'nullable|string|max:500',
            // Rule: Allergens info is optional
            'allergens' => 'nullable|string|max:200',
            // Rule: Image URL is optional
            'image_url' => 'nullable|url|max:500',
            // Rule: Uploaded image file is optional
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            // Rule: Availability flag is optional
            'is_available' => 'nullable|boolean',
        // End: validation rules array
        ]);

        // Set: Build the product data array from validated input
        $productData = [
            // Set: Shop ID from the active shop
            'shop_id' => $shop->shop_id,
            // Set: Category ID
            'category_id' => $validated['category_id'],
            // Set: Product name
            'product_name' => $validated['product_name'],
            // Set: Product price
            'price' => $validated['price'],
            // Set: Quantity per item
            'quantity_per_item' => $validated['quantity_per_item'],
            // Set: Available stock quantity
            'stock_available' => $validated['stock_available'],
            // Set: Minimum order quantity
            'minimum_order' => $validated['minimum_order'],
            // Set: Maximum order quantity or null
            'maximum_order' => $validated['maximum_order'] ?? null,
            // Set: Product description or null
            'product_description' => $validated['product_description'] ?? null,
            // Set: Allergens info defaulting to 'None'
            'allergens' => $validated['allergens'] ?? 'None',
            // Set: Availability flag defaulting to true
            'is_available' => (bool) ($validated['is_available'] ?? true),
        // End: product data array
        ];

        // Check: If an image file was uploaded
        if ($request->hasFile('image')) {
            $productData['image_url'] = $this->storeProductImage($request->file('image'));
        // End: if block
        }

        // Query: Create the product record in the database
        Product::create($productData);

        // Redirect: Back to products index with success message
        return redirect()->route('trader.products.index')->with('status', 'Product added successfully.');
// End: redirect chain
    }
// End: store method

    // Show the edit-product form
    // Method: Show the edit product form
    public function edit(Request $request, Product $product)
// Begin: edit method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Call: Ensure the product belongs to this shop
        $this->ensureProductOwnership($shop, $product);

        // Query: Get all categories ordered by name
        $categories = Category::orderBy('category_name')->get();

        // Return: Render the product edit form
        return view('trader.products.edit', compact('shop', 'product', 'categories'));
// End: view() call
    }
// End: edit method

    // Update an existing product's details
    // Method: Update an existing product
    public function update(Request $request, Product $product)
// Begin: update method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Call: Ensure the product belongs to this shop
        $this->ensureProductOwnership($shop, $product);

        // Validate input: Validate all incoming product update data
        $validated = $request->validate([
            // Rule: Product name is required
            'product_name' => 'required|string|max:150',
            // Rule: Category must exist in the CATEGORYS table
            'category_id' => 'required|integer|exists:CATEGORYS,category_id',
            // Rule: Price must be numeric and non-negative
            'price' => 'required|numeric|min:0',
            // Rule: Quantity per item is required
            'quantity_per_item' => 'required|integer|min:1',
            // Rule: Stock available is required
            'stock_available' => 'required|integer|min:0',
            // Rule: Minimum order quantity is required
            'minimum_order' => 'required|integer|min:1',
            // Rule: Maximum order quantity is optional
            'maximum_order' => 'nullable|integer|min:1',
            // Rule: Product description is optional
            'product_description' => 'nullable|string|max:500',
            // Rule: Allergens info is optional
            'allergens' => 'nullable|string|max:200',
            // Rule: Image URL is optional
            'image_url' => 'nullable|url|max:500',
            // Rule: Uploaded image file is optional
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            // Rule: Availability flag is optional
            'is_available' => 'nullable|boolean',
        // End: validation rules array
        ]);

        // Set: Build the product data array from validated input (excluding shop_id)
        $productData = [
            // Set: Category ID
            'category_id' => $validated['category_id'],
            // Set: Product name
            'product_name' => $validated['product_name'],
            // Set: Product price
            'price' => $validated['price'],
            // Set: Quantity per item
            'quantity_per_item' => $validated['quantity_per_item'],
            // Set: Available stock quantity
            'stock_available' => $validated['stock_available'],
            // Set: Minimum order quantity
            'minimum_order' => $validated['minimum_order'],
            // Set: Maximum order quantity or null
            'maximum_order' => $validated['maximum_order'] ?? null,
            // Set: Product description or null
            'product_description' => $validated['product_description'] ?? null,
            // Set: Allergens info defaulting to 'None'
            'allergens' => $validated['allergens'] ?? 'None',
            // Set: Availability flag defaulting to true
            'is_available' => (bool) ($validated['is_available'] ?? true),
        // End: product data array
        ];

        // Check: If a new image file was uploaded
        if ($request->hasFile('image')) {
            $this->deleteProductImageUrl($product->image_url);
            $productData['image_url'] = $this->storeProductImage($request->file('image'));
        // End: if block for image upload
        }

        // Query: Update the product record in the database
        $product->update($productData);

        // Redirect: Back to products index with success message
        return redirect()->route('trader.products.index')->with('status', 'Product updated successfully.');
// End: redirect chain
    }
// End: update method

    // Delete a product (only if it belongs to the current shop)
    // Method: Delete a product
    public function destroy(Request $request, Product $product)
// Begin: destroy method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Call: Ensure the product belongs to this shop
        $this->ensureProductOwnership($shop, $product);

        // Query: Delete the product record from the database
        $this->deleteProductImageUrl($product->image_url);
        $product->delete();

        // Redirect: Back to products index with success message
        return redirect()->route('trader.products.index')->with('status', 'Product deleted successfully.');
// End: redirect chain
    }
// End: destroy method

    // Method: Verify that a product belongs to the given shop
    private function ensureProductOwnership(Shop $shop, Product $product): void
// Begin: ensureProductOwnership method
    {

        // Check: If product's shop_id does not match the given shop's ID
        if ((int) $product->shop_id !== (int) $shop->shop_id) {
            // Abort: Return 403 Forbidden with ownership details
            abort(403, 'Product does not belong to your shop (yours: '.$shop->shop_id.', product: '.$product->shop_id.').');
        // End: if block
        }
// End: method body
    }
// End: ensureProductOwnership method

    private function storeProductImage(UploadedFile $file): string
    {
        $fileName = $this->buildProductImageFileName($file);

        Storage::disk('product_image')->putFileAs('', $file, $fileName);

        return $this->productImageUrl($fileName);
    }

    private function buildProductImageFileName(UploadedFile $file): string
    {
        $originalName = trim($file->getClientOriginalName());
        $baseName = trim(pathinfo($originalName, PATHINFO_FILENAME));
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);

        if ($baseName === '') {
            $baseName = 'product-image';
        }

        if ($extension === '') {
            $extension = $file->getClientOriginalExtension();
        }

        $fileName = $extension !== '' ? $baseName.'.'.$extension : $baseName;
        $disk = Storage::disk('product_image');

        if ($disk->exists($fileName)) {
            $timestamp = now()->format('YmdHis');
            $fileName = $extension !== ''
                ? $baseName.'-'.$timestamp.'.'.$extension
                : $baseName.'-'.$timestamp;
        }

        return $fileName;
    }

    private function productImageUrl(string $fileName): string
    {
        $baseUrl = rtrim(
            config('filesystems.disks.product_image.url', asset('product_image')),
            '/'
        );

        return $baseUrl.'/'.$fileName;
    }

    private function deleteProductImageUrl(?string $imageUrl): void
    {
        if (!$imageUrl) {
            return;
        }

        $path = parse_url($imageUrl, PHP_URL_PATH);

        if (!$path) {
            return;
        }

        $fileName = basename($path);

        if ($fileName === '') {
            return;
        }

        Storage::disk('product_image')->delete($fileName);
    }
}
// End: class definition
