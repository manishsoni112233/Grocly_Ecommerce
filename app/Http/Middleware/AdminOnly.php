<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Middleware;

// Import: Closure class for next request handler
use Closure;
// Import: Request class from Illuminate HTTP
use Illuminate\Http\Request;
// Import: Response class from Symfony HTTP Foundation
use Symfony\Component\HttpFoundation\Response;

// Definition: Middleware that only allows admin users to pass through
class AdminOnly
// Begin: AdminOnly class definition
{
// Begin: class body
    /**
     * Gate: only allow users with the 'admin' role; redirect others to login or home
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Method: Handle incoming request and gate access for admin users only
    public function handle(Request $request, Closure $next): Response
    // Begin: handle method signature
    {
    // Begin: handle method body
        // Check: If user is not authenticated
        if (! auth()->check()) {
        // Begin: user not authenticated block
            // Return: Redirect to login page with error message
            return redirect()->route('login')->with('error', 'Please login first.');
        // End: user not authenticated block
        }

        // Check: If authenticated user's role is not 'admin'
        if (strtolower(auth()->user()->urole) !== 'admin') {
        // Begin: user is not admin block
            // Return: Redirect to home page with authorization error
            return redirect('/')->with('error', 'You are not authorized to access this page.');
        // End: user is not admin block
        }

        // Return: Pass request to next middleware/handler
        return $next($request);
    // End: handle method body
    }
// End: class body
}
