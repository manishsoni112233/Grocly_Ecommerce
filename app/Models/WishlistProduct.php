<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Pivot model for the WISHLIST_PRODUCT table — links products to a wishlist
// Definition: WishlistProduct extends Model
class WishlistProduct extends Model
// Begin: class body
{
    // Map to DB table: WISHLIST_PRODUCT
    protected $table = 'WISHLIST_PRODUCT';
    // Auto-increment: false (composite key)
    public $incrementing = false;
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: wishlist_id, product_id, added_at
    protected $fillable = [
        'wishlist_id',
        'product_id',
        'added_at',
    ];
    // Relationship: wishlist product belongs to a wishlist
    // Method: wishlist — define belongsTo relationship
    public function wishlist()
    // Begin: wishlist method body
    {
        return $this->belongsTo(Wishlist::class, 'wishlist_id', 'wishlist_id');
    // End: wishlist method
    }
    // Relationship: wishlist product belongs to a product
    // Method: product — define belongsTo relationship
    public function product()
    // Begin: product method body
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    // End: product method
    }
}
// End: class body
