<?php
// ──────────────────────────────────────────

namespace App\Providers;
// (blank line)

// Import: Base ServiceProvider class from Illuminate
use Illuminate\Support\ServiceProvider;
// (blank line)

// Definition: Application service provider for registering and bootstrapping services
class AppServiceProvider extends ServiceProvider
// Begin: AppServiceProvider class definition
{
// Begin: class body
    /**
     * Register any application services.
     *
     * Currently no custom bindings or singletons are registered.
     */
    // Method: Register application services (currently empty)
    public function register(): void
    // Begin: register method signature
    {
    // Begin: register method body
        // (no custom registrations)
        //
    // End: register method body
    }
    // (blank line)

    /**
     * Bootstrap any application services.
     *
     * Loads FormatHelper.php which provides global helper functions
     * for formatting prices, dates, and other display values.
     */
    // Method: Bootstrap application services — load global helper functions
    public function boot(): void
    // Begin: boot method signature
    {
    // Begin: boot method body
        // Require: Load FormatHelper.php which provides global helper functions
        require_once app_path('Helpers/FormatHelper.php');
    // End: boot method body
    }
// End: class body
}
