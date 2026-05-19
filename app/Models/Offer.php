<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the OFFER table — discounts/promotions on products for a shop
// Definition: Offer extends Model
class Offer extends Model
// Begin: class body
{
    // Map to DB table: OFFER
    protected $table = 'OFFER';
    // Primary key column: offer_id
    protected $primaryKey = 'offer_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: OFFER_SEQ
    public $sequence = 'OFFER_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: shop_id, offer_name, discount_percentage, discountamount, start_date, end_date, is_active, description
    protected $fillable = [
        'shop_id',
        'offer_name',
        'discount_percentage',
        'discountamount',
        'start_date',
        'end_date',
        'is_active',
        'description',
    ];
    // Type casting: discount_percentage, discountamount, start_date, end_date, is_active
    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'discountamount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];
    // Relationship: offer belongs to a shop
    // Method: shop — define belongsTo relationship
    public function shop()
    // Begin: shop method body
    {
        return $this->belongsTo(Shop::class, 'shop_id', 'shop_id');
    // End: shop method
    }
    // Relationship: offer belongs to many products
    // Method: products — define belongsToMany relationship
    public function products()
    // Begin: products method body
    {
        return $this->belongsToMany(Product::class, 'OFFER_PRODUCT', 'offer_id', 'product_id');
    // End: products method
    }
    // Relationship: offer has many order products
    // Method: orderProducts — define hasMany relationship
    public function orderProducts()
    // Begin: orderProducts method body
    {
        return $this->hasMany(OrderProduct::class, 'offer_id', 'offer_id');
    // End: orderProducts method
    }
}
// End: class body
