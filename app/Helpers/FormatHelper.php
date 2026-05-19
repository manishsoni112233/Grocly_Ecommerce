<?php
// ──────────────────────────────────────────

// Check: Define formatCurrency only if it does not already exist
if (! function_exists('formatCurrency')) {
// Begin: formatCurrency function definition block
    /**
     * Format a number as a currency string (e.g. £12.50)
     *
     * @param  float  $amount
     * @param  string  $currency
     * @return string
     */
    // Function: Format a number as a currency string with symbol
    function formatCurrency($amount, $currency = '£')
    // Begin: formatCurrency function signature
    {
    // Begin: formatCurrency function body
        // Return: Concatenate currency symbol with number formatted to 2 decimal places
        return $currency.number_format($amount, 2);
    // End: formatCurrency function body
    }
// End: formatCurrency function definition block
}

// Check: Define isLoggedIn only if it does not already exist
if (! function_exists('isLoggedIn')) {
// Begin: isLoggedIn function definition block
    /**
     * Quick helper to check if a user is logged in
     *
     * @return bool
     */
    // Function: Quick helper to check if a user is logged in
    function isLoggedIn()
    // Begin: isLoggedIn function signature
    {
    // Begin: isLoggedIn function body
        // Return: Delegate to auth check helper
        return auth()->check();
    // End: isLoggedIn function body
    }
// End: isLoggedIn function definition block
}
