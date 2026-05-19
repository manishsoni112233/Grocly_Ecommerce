<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the SHOP table — a trader's storefront
// Definition: Shop extends Model
class Shop extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: SHOP
    protected $table = 'SHOP';
    // Primary key column: shop_id
    protected $primaryKey = 'shop_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: SHOP_SEQ
    public $sequence = 'SHOP_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: trader_id, shop_name, shop_type, shop_description, shop_address, shop_phone_number, shop_email
    protected $fillable = [
        'trader_id',
        'shop_name',
        'shop_type',
        'shop_description',
        'shop_address',
        'shop_phone_number',
        'shop_email',
    ];
    // Relationship: shop belongs to a trader
    // Method: trader — define belongsTo relationship
    public function trader()
    // Begin: trader method body
    {
        return $this->belongsTo(Trader::class, 'trader_id', 'trader_id');
    // End: trader method
    }
    // Relationship: shop has many products
    // Method: products — define hasMany relationship
    public function products()
    // Begin: products method body
    {
        return $this->hasMany(Product::class, 'shop_id', 'shop_id');
    // End: products method
    }
    // Relationship: shop has many offers
    // Method: offers — define hasMany relationship
    public function offers()
    // Begin: offers method body
    {
        return $this->hasMany(Offer::class, 'shop_id', 'shop_id');
    // End: offers method
    }
    // Relationship: shop has many order products
    // Method: orderProducts — define hasMany relationship
    public function orderProducts()
    // Begin: orderProducts method body
    {
        return $this->hasMany(OrderProduct::class, 'shop_id', 'shop_id');
    // End: orderProducts method
    }
    // Relationship: shop has many reviews through its products
    // Method: reviews — define hasManyThrough relationship
    public function reviews()
    // Begin: reviews method body
    {
        return $this->hasManyThrough(Review::class, Product::class, 'shop_id', 'product_id', 'shop_id', 'product_id');
    // End: reviews method
    }
}
// End: class body
