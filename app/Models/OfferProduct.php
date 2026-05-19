<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Pivot model for the OFFER_PRODUCT table — links products to an offer
// Definition: OfferProduct extends Model
class OfferProduct extends Model
// Begin: class body
{
    // Map to DB table: OFFER_PRODUCT
    protected $table = 'OFFER_PRODUCT';
    // Auto-increment: false (composite key)
    public $incrementing = false;
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: offer_id, product_id
    protected $fillable = [
        'offer_id',
        'product_id',
    ];
    // Relationship: offer product belongs to an offer
    // Method: offer — define belongsTo relationship
    public function offer()
    // Begin: offer method body
    {
        return $this->belongsTo(Offer::class, 'offer_id', 'offer_id');
    // End: offer method
    }
    // Relationship: offer product belongs to a product
    // Method: product — define belongsTo relationship
    public function product()
    // Begin: product method body
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    // End: product method
    }
}
// End: class body
