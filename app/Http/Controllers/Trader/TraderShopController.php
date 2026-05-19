<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers\Trader;

// Import: Base Controller class
use App\Http\Controllers\Controller;
// Import: ManagesTraderShop trait for shared shop logic
use App\Http\Controllers\Traits\ManagesTraderShop;
// Import: OrderProduct pivot model
use App\Models\OrderProduct;
// Import: Shop model
use App\Models\Shop;
// Import: HTTP Request class
use Illuminate\Http\Request;

// Definition: TraderShopController extends base Controller
class TraderShopController extends Controller
// Begin: class body
{

    // Trait: Inject ManagesTraderShop helper methods
    use ManagesTraderShop;

    // List all shops owned by the trader and show which one is active
    // Method: List all shops for the trader
    public function index(Request $request)
// Begin: index method
    {

        // Set: Get all shops owned by the trader
        $shops = $this->getTraderShops($request);
        // Set: Get the currently active shop
        $activeShop = $this->getActiveShop($request);

        // Return: Render the shops index view
        return view('trader.shops.index', compact('shops', 'activeShop'));
// End: view() call
    }
// End: index method

    // Switch the active shop (stored in session) for the trader
    // Method: Switch the active shop in session
    public function switch(Request $request, Shop $shop)
// Begin: switch method
    {

        // Set: Attempt to switch the active shop to the given shop ID
        $switched = $this->switchActiveShop($request, $shop->shop_id);

        // Check: If the switch was unsuccessful
        if (! $switched) {
            // Redirect: Back to shops index with error message
            return redirect()->route('trader.shops.index')
                // Flash session data: Flash error message about shop not found
                ->withErrors(['status' => 'Shop not found.']);
        // End: if block
        }

        // Redirect: To dashboard with success message
        return redirect()->route('trader.dashboard')
            // Flash session data: Flash success message with shop name
            ->with('status', 'Switched to "'.$shop->shop_name.'".');
// End: redirect chain
    }
// End: switch method

    // Delete a shop (blocked if it has order history)
    // Method: Delete a shop
    public function destroy(Request $request, Shop $shop)
// Begin: destroy method
    {

        // Set: Get the authenticated user
        $user = $request->user();

        // Check: If the shop does not belong to this user
        if ((int) $shop->trader_id !== (int) $user->user_id) {
            // Abort: Return 403 Forbidden with error message
            abort(403, 'This shop does not belong to you.');
        // End: if block
        }

        // Query: Check if the shop has any order history
        $hasOrders = OrderProduct::where('shop_id', $shop->shop_id)->exists();

        // Check: If the shop has order history
        if ($hasOrders) {
            // Redirect: Back to shops index with error message
            return redirect()->route('trader.shops.index')
                // Flash session data: Flash error about existing order history
                ->withErrors(['status' => 'Cannot delete "'.$shop->shop_name.'" because it has order history. Set it to inactive instead.']);
        // End: if block
        }

        // Set: Check if this shop is the currently active one in session
        $wasActive = session('trader_active_shop_id') === $shop->shop_id;

        // Query: Delete all products belonging to this shop
        $shop->products()->delete();
        // Query: Delete the shop record
        $shop->delete();

        // Check: If the deleted shop was the active one
        if ($wasActive) {
            // Session: Remove the active shop ID from session
            session()->forget('trader_active_shop_id');
        // End: if block
        }

        // Redirect: Back to shops index with success message
        return redirect()->route('trader.shops.index')
            // Flash session data: Flash success message with shop name
            ->with('status', '"'.$shop->shop_name.'" has been deleted.');
// End: redirect chain
    }
// End: destroy method

    // Method: Show the create shop form
    public function create(Request $request)
// Begin: create method
    {

        // Set: Get the currently active shop
        $activeShop = $this->getActiveShop($request);
        // Query: Count how many shops the trader already has
        $shopCount = Shop::where('trader_id', $request->user()->user_id)->count();

        // Check: If the trader already has 2 shops (maximum allowed)
        if ($shopCount >= 2) {
            // Redirect: Back to shops index with error message
            return redirect()->route('trader.shops.index')
                // Flash session data: Flash error about maximum shop limit
                ->withErrors(['status' => 'You already have 2 shops. Delete one before adding another.']);
        // End: if block
        }

        // Return: Render the create shop form
        return view('trader.shops.create', compact('activeShop'));
// End: view() call
    }
// End: create method

    // Method: Store a newly created shop
    public function store(Request $request)
// Begin: store method
    {

        // Set: Get the authenticated user
        $user = $request->user();
        // Call: Ensure the user is a verified trader
        $this->ensureTraderUser($request);

        // Query: Count existing shops for this trader
        $existingCount = Shop::where('trader_id', $user->user_id)->count();
        // Check: If the trader already has 2 shops (maximum allowed)
        if ($existingCount >= 2) {
            // Redirect: Back to shops index with error message
            return redirect()->route('trader.shops.index')
                // Flash session data: Flash error about maximum shop limit
                ->withErrors(['status' => 'You already have 2 shops.']);
        // End: if block
        }

        // Validate input: Validate the incoming shop data
        $data = $request->validate([
            // Rule: Shop name is required
            'shop_name' => ['required', 'string', 'max:150'],
            // Rule: Shop type is optional
            'shop_type' => ['nullable', 'string', 'max:100'],
            // Rule: Shop description is optional
            'shop_description' => ['nullable', 'string', 'max:1000'],
            // Rule: Shop address is optional
            'shop_address' => ['nullable', 'string', 'max:255'],
            // Rule: Shop phone is optional
            'shop_phone' => ['nullable', 'string', 'max:20'],
            // Rule: Shop email is optional
            'shop_email' => ['nullable', 'email', 'max:255'],
        // End: validation rules array
        ]);

        // Query: Create the new shop record
        $shop = Shop::create([
            // Set: Trader ID from authenticated user
            'trader_id' => $user->user_id,
            // Set: Shop name from validated data
            'shop_name' => $data['shop_name'],
            // Set: Shop type or null
            'shop_type' => $data['shop_type'] ?? null,
            // Set: Shop description or null
            'shop_description' => $data['shop_description'] ?? null,
            // Set: Shop address or null
            'shop_address' => $data['shop_address'] ?? null,
            // Set: Shop phone number or null
            'shop_phone_number' => $data['shop_phone'] ?? null,
            // Set: Shop email or null
            'shop_email' => $data['shop_email'] ?? null,
        // End: shop create data array
        ]);

        // Redirect: Back to shops index with success message
        return redirect()->route('trader.shops.index')
            // Flash session data: Flash success message with shop name
            ->with('status', '"'.$shop->shop_name.'" has been created. You can now manage it from the dashboard.');
// End: redirect chain
    }
// End: store method

    // Method: Show the edit shop form
    public function edit(Request $request, Shop $shop)
// Begin: edit method
    {

        // Set: Get the authenticated user
        $user = $request->user();

        // Check: If the shop does not belong to this user
        if ((int) $shop->trader_id !== (int) $user->user_id) {
            // Abort: Return 403 Forbidden with error message
            abort(403, 'This shop does not belong to you.');
        // End: if block
        }

        // Set: Get the currently active shop
        $activeShop = $this->getActiveShop($request);

        // Return: Render the edit shop form
        return view('trader.shops.edit', compact('shop', 'activeShop'));
// End: view() call
    }
// End: edit method

    // Method: Update a shop's details
    public function update(Request $request, Shop $shop)
// Begin: update method
    {

        // Set: Get the authenticated user
        $user = $request->user();

        // Check: If the shop does not belong to this user
        if ((int) $shop->trader_id !== (int) $user->user_id) {
            // Abort: Return 403 Forbidden with error message
            abort(403, 'This shop does not belong to you.');
        // End: if block
        }

        // Validate input: Validate the incoming shop update data
        $data = $request->validate([
            // Rule: Shop name is required
            'shop_name' => ['required', 'string', 'max:150'],
            // Rule: Shop type is optional
            'shop_type' => ['nullable', 'string', 'max:100'],
            // Rule: Shop description is optional
            'shop_description' => ['nullable', 'string', 'max:1000'],
            // Rule: Shop address is optional
            'shop_address' => ['nullable', 'string', 'max:255'],
            // Rule: Shop phone is optional
            'shop_phone' => ['nullable', 'string', 'max:20'],
            // Rule: Shop email is optional
            'shop_email' => ['nullable', 'email', 'max:255'],
        // End: validation rules array
        ]);

        // Query: Update the shop record with validated data
        $shop->update($data);

        // Redirect: Back to shops index with success message
        return redirect()->route('trader.shops.index')
            // Flash session data: Flash success message with shop name
            ->with('status', '"'.$shop->shop_name.'" has been updated.');
// End: redirect chain
    }
// End: update method
}
// End: class definition
