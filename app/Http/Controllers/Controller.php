<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;

// Definition: Abstract base Controller for all other controllers
abstract class Controller
{
// Begin: class body
    // Comment: Describe the forbidTrader method
    // Block traders from accessing customer-only pages (aborts with 403)
    // Method: Block traders from accessing customer-only pages
    protected function forbidTrader(?Request $request = null): void
    {
// Begin: forbidTrader method
        // Get: Authenticated user from the request or fall back to auth helper
        $user = $request?->user() ?? auth()->user();

        // Check: If user exists and their role is trader
        if ($user && strtolower($user->urole) === 'trader') {
// Begin: trader role check
            // Abort: Return 403 Forbidden with trader restriction message
            abort(403, 'Traders can only access the trader dashboard.');
// End: trader role check
        }
// End: forbidTrader method
    }
// End: class body
}
