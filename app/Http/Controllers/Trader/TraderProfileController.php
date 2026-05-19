<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers\Trader;

// Import: Base Controller class
use App\Http\Controllers\Controller;
// Import: ManagesTraderShop trait for shared shop logic
use App\Http\Controllers\Traits\ManagesTraderShop;
// Import: HTTP Request class
use Illuminate\Http\Request;

// Definition: TraderProfileController extends base Controller
class TraderProfileController extends Controller
// Begin: class body
{

    // Trait: Inject ManagesTraderShop helper methods
    use ManagesTraderShop;

    // Show trader profile edit form with user info and shop details
    // Method: Show the profile edit form
    public function edit(Request $request)
// Begin: edit method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Set: Get the authenticated user
        $user = $request->user();

        // Return: Render the profile edit form with shop and user data
        return view('trader.profile.edit', compact('shop', 'user'));
// End: view() call
    }
// End: edit method

    // Update both the trader's user profile and their shop details
    // Method: Update the trader's profile and shop details
    public function update(Request $request)
// Begin: update method
    {

        // Set: Get the current trader's shop
        $shop = $this->getTraderShop($request);
        // Set: Get the authenticated user
        $user = $request->user();

        // Validate input: Validate profile and shop fields
        $validated = $request->validate([
            // Rule: First name is required
            'firstname' => 'required|string|max:100',
            // Rule: Last name is required
            'lastname' => 'required|string|max:100',
            // Rule: Phone number is optional
            'phone' => 'nullable|string|max:20',
            // Rule: Shop name is required
            'shop_name' => 'required|string|max:150',
            // Rule: Shop type is optional
            'shop_type' => 'nullable|string|max:100',
            // Rule: Shop address is optional
            'shop_address' => 'nullable|string|max:255',
            // Rule: Shop description is optional
            'shop_description' => 'nullable|string|max:500',
            // Rule: Shop email is optional
            'shop_email' => 'nullable|email|max:255',
            // Rule: Shop phone is optional
            'shop_phone' => 'nullable|string|max:20',
        // End: validation rules array
        ]);

        // Set: Build user update data array
        $userData = [
            // Set: First name from validated input
            'firstname' => $validated['firstname'],
            // Set: Last name from validated input
            'lastname' => $validated['lastname'],
            // Set: Phone from validated input
            'phone' => $validated['phone'],
        // End: user data array
        ];

        // Query: Update the user record
        $user->update($userData);

        // Query: Update the shop record with validated fields
        $shop->update([
            // Set: Shop name
            'shop_name' => $validated['shop_name'],
            // Set: Shop type
            'shop_type' => $validated['shop_type'],
            // Set: Shop address
            'shop_address' => $validated['shop_address'],
            // Set: Shop description
            'shop_description' => $validated['shop_description'],
            // Set: Shop email
            'shop_email' => $validated['shop_email'],
            // Set: Shop phone number (mapped to different column name)
            'shop_phone_number' => $validated['shop_phone'],
        // End: shop update data array
        ]);

        // Redirect: Back to profile edit page with success message
        return redirect()->route('trader.profile.edit')->with('status', 'Profile updated successfully.');
// End: redirect chain
    }
// End: update method
}
// End: class definition
