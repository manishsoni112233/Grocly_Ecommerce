<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Pivot model for the ORDER_PRODUCT table — links products to an order with pricing
// Definition: OrderProduct extends Model
class OrderProduct extends Model
// Begin: class body
{
    // Map to DB table: ORDER_PRODUCT
    protected $table = 'ORDER_PRODUCT';
    // Auto-increment: false (composite key)
    public $incrementing = false;
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: order_id, product_id, shop_id, offer_id, quantity, unitprice, subtotal
    protected $fillable = [
        'order_id',
        'product_id',
        'shop_id',
        'offer_id',
        'quantity',
        'unitprice',
        'subtotal',
    ];
    // Type casting: unitprice, subtotal
    protected $casts = [
        'unitprice' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];
    // Relationship: order product belongs to an order
    // Method: order — define belongsTo relationship
    public function order()
    // Begin: order method body
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    // End: order method
    }
    // Relationship: order product belongs to a product
    // Method: product — define belongsTo relationship
    public function product()
    // Begin: product method body
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    // End: product method
    }
    // Relationship: order product belongs to a shop
    // Method: shop — define belongsTo relationship
    public function shop()
    // Begin: shop method body
    {
        return $this->belongsTo(Shop::class, 'shop_id', 'shop_id');
    // End: shop method
    }
    // Relationship: order product belongs to an offer
    // Method: offer — define belongsTo relationship
    public function offer()
    // Begin: offer method body
    {
        return $this->belongsTo(Offer::class, 'offer_id', 'offer_id');
    // End: offer method
    }
}
// End: class body
