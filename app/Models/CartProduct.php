<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Pivot model for the CART_PRODUCT table — links products to a cart with quantity
// Definition: CartProduct extends Model
class CartProduct extends Model
// Begin: class body
{
    // Map to DB table: CART_PRODUCT
    protected $table = 'CART_PRODUCT';
    // Auto-increment: false (composite key)
    public $incrementing = false;
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: cart_id, product_id, quantity, unitprice, addedat
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'unitprice',
        'addedat',
    ];
    // Type casting: unitprice
    protected $casts = [
        'unitprice' => 'decimal:2',
    ];
    // Relationship: cart product belongs to a cart
    // Method: cart — define belongsTo relationship
    public function cart()
    // Begin: cart method body
    {
        return $this->belongsTo(Cart::class, 'cart_id', 'cart_id');
    // End: cart method
    }
    // Relationship: cart product belongs to a product
    // Method: product — define belongsTo relationship
    public function product()
    // Begin: product method body
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    // End: product method
    }
}
// End: class body
