<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the WISHLIST table — one wishlist per customer
// Definition: Wishlist extends Model
class Wishlist extends Model
// Begin: class body
{
    // Map to DB table: WISHLIST
    protected $table = 'WISHLIST';
    // Primary key column: wishlist_id
    protected $primaryKey = 'wishlist_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: WISHLIST_SEQ
    public $sequence = 'WISHLIST_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Custom created_at column: created_at
    const CREATED_AT = 'created_at';
    // Custom updated_at column: null (not used)
    const UPDATED_AT = null;
    // Use timestamps: true
    public $timestamps = true;
    // Mass-assignable fields: customer_id
    protected $fillable = [
        'customer_id',
    ];
    // Relationship: wishlist belongs to a customer
    // Method: customer — define belongsTo relationship
    public function customer()
    // Begin: customer method body
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    // End: customer method
    }
    // Relationship: wishlist has many wishlist products
    // Method: products — define hasMany relationship
    public function products()
    // Begin: products method body
    {
        return $this->hasMany(WishlistProduct::class, 'wishlist_id', 'wishlist_id');
    // End: products method
    }
}
// End: class body
