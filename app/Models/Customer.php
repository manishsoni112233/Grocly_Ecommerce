<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the CUSTOMER table — customer-specific profile fields
// Definition: Customer extends Model
class Customer extends Model
// Begin: class body
{
    // Map to DB table: CUSTOMER
    protected $table = 'CUSTOMER';
    // Primary key column: customer_id
    protected $primaryKey = 'customer_id';
    // Auto-increment: false (inherits from user)
    public $incrementing = false;
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: customer_id, address_line, city, post_code
    protected $fillable = [
        'customer_id',
        'address_line',
        'city',
        'post_code',
    ];
    // Relationship: customer belongs to a user
    // Method: user — define belongsTo relationship
    public function user()
    // Begin: user method body
    {
        return $this->belongsTo(User::class, 'customer_id', 'user_id');
    // End: user method
    }
    // Relationship: customer has many orders
    // Method: orders — define hasMany relationship
    public function orders()
    // Begin: orders method body
    {
        return $this->hasMany(Order::class, 'customer_id', 'customer_id');
    // End: orders method
    }
    // Relationship: customer has one cart
    // Method: cart — define hasOne relationship
    public function cart()
    // Begin: cart method body
    {
        return $this->hasOne(Cart::class, 'customer_id', 'customer_id');
    // End: cart method
    }
    // Relationship: customer has one wishlist
    // Method: wishlist — define hasOne relationship
    public function wishlist()
    // Begin: wishlist method body
    {
        return $this->hasOne(Wishlist::class, 'customer_id', 'customer_id');
    // End: wishlist method
    }
    // Relationship: customer has many reviews
    // Method: reviews — define hasMany relationship
    public function reviews()
    // Begin: reviews method body
    {
        return $this->hasMany(Review::class, 'customer_id', 'customer_id');
    // End: reviews method
    }
    // Accessor: pull firstname from the related User record
    // Method: getFirstnameAttribute — accessor
    public function getFirstnameAttribute()
    // Begin: getFirstnameAttribute method body
    {
        return $this->user?->firstname;
    // End: getFirstnameAttribute method
    }
    // Accessor: pull lastname from the related User record
    // Method: getLastnameAttribute — accessor
    public function getLastnameAttribute()
    // Begin: getLastnameAttribute method body
    {
        return $this->user?->lastname;
    // End: getLastnameAttribute method
    }
    // Accessor: pull email from the related User record
    // Method: getEmailAttribute — accessor
    public function getEmailAttribute()
    // Begin: getEmailAttribute method body
    {
        return $this->user?->email;
    // End: getEmailAttribute method
    }
    // Accessor: pull user_id from the related User record
    // Method: getUserIdAttribute — accessor
    public function getUserIdAttribute()
    // Begin: getUserIdAttribute method body
    {
        return $this->user?->user_id;
    // End: getUserIdAttribute method
    }
}
// End: class body
