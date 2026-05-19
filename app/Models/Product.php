<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the PRODUCT table — each row is a product sold by a shop
// Definition: Product extends Model
class Product extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: PRODUCT
    protected $table = 'PRODUCT';
    // Primary key column: product_id
    protected $primaryKey = 'product_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: PRODUCT_SEQ
    public $sequence = 'PRODUCT_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: shop_id, category_id, product_name, price, product_description, allergens, quantity_per_item, stock_available, minimum_order, maximum_order, is_available, image_url
    protected $fillable = [
        'shop_id',
        'category_id',
        'product_name',
        'price',
        'product_description',
        'allergens',
        'quantity_per_item',
        'stock_available',
        'minimum_order',
        'maximum_order',
        'is_available',
        'image_url',
    ];
    // Type casting: price, is_available
    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];
    // Relationship: product belongs to a shop
    // Method: shop — define belongsTo relationship
    public function shop()
    // Begin: shop method body
    {
        return $this->belongsTo(Shop::class, 'shop_id', 'shop_id');
    // End: shop method
    }
    // Relationship: product belongs to a category
    // Method: category — define belongsTo relationship
    public function category()
    // Begin: category method body
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    // End: category method
    }
    // Relationship: product has many order products
    // Method: orderProducts — define hasMany relationship
    public function orderProducts()
    // Begin: orderProducts method body
    {
        return $this->hasMany(OrderProduct::class, 'product_id', 'product_id');
    // End: orderProducts method
    }
    // Relationship: product has many reviews
    // Method: reviews — define hasMany relationship
    public function reviews()
    // Begin: reviews method body
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    // End: reviews method
    }
    // Relationship: product belongs to many offers
    // Method: offers — define belongsToMany relationship
    public function offers()
    // Begin: offers method body
    {
        return $this->belongsToMany(Offer::class, 'OFFER_PRODUCT', 'product_id', 'offer_id');
    // End: offers method
    }
    // Relationship: product has many cart products
    // Method: cartProducts — define hasMany relationship
    public function cartProducts()
    // Begin: cartProducts method body
    {
        return $this->hasMany(CartProduct::class, 'product_id', 'product_id');
    // End: cartProducts method
    }
    // Relationship: product has many wishlist products
    // Method: wishlistProducts — define hasMany relationship
    public function wishlistProducts()
    // Begin: wishlistProducts method body
    {
        return $this->hasMany(WishlistProduct::class, 'product_id', 'product_id');
    // End: wishlistProducts method
    }
}
// End: class body
