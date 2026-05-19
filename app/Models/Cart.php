<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the CART table — one cart per customer
// Definition: Cart extends Model
class Cart extends Model
// Begin: class body
{
    // Map to DB table: CART
    protected $table = 'CART';
    // Primary key column: cart_id
    protected $primaryKey = 'cart_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: CART_SEQ
    public $sequence = 'CART_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Custom created_at column: created_at
    const CREATED_AT = 'created_at';
    // Custom updated_at column: updated_at
    const UPDATED_AT = 'updated_at';
    // Use timestamps: true
    public $timestamps = true;
    // Mass-assignable fields: customer_id
    protected $fillable = [
        'customer_id',
    ];
    // Relationship: cart belongs to a customer
    // Method: customer — define belongsTo relationship
    public function customer()
    // Begin: customer method body
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    // End: customer method
    }
    // Relationship: cart has many cart products
    // Method: products — define hasMany relationship
    public function products()
    // Begin: products method body
    {
        return $this->hasMany(CartProduct::class, 'cart_id', 'cart_id');
    // End: products method
    }
}
// End: class body
