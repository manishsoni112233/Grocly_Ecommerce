<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the ORDERS table — a customer's order containing multiple items
// Definition: Order extends Model
class Order extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: ORDERS
    protected $table = 'ORDERS';
    // Primary key column: order_id
    protected $primaryKey = 'order_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: ORDER_SEQ
    public $sequence = 'ORDER_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Custom created_at column: createdat
    const CREATED_AT = 'createdat';
    // Custom updated_at column: null (not used)
    const UPDATED_AT = null;
    // Use timestamps: true
    public $timestamps = true;
    // Mass-assignable fields: customer_id, collection_slot_id, order_date, totalamount, status, verifstatus
    protected $fillable = [
        'customer_id',
        'collection_slot_id',
        'order_date',
        'totalamount',
        'status',
        'verifstatus',
    ];
    // Type casting: totalamount, order_date
    protected $casts = [
        'totalamount' => 'decimal:2',
        'order_date' => 'datetime',
    ];
    // Check if this order qualifies for loyalty discount (>3 non-cancelled orders this week)
    // Method: qualifiesForLoyaltyDiscount — check loyalty discount eligibility
    public function qualifiesForLoyaltyDiscount(): bool
    // Begin: qualifiesForLoyaltyDiscount method body
    {
        return static::where('customer_id', $this->customer_id)
            ->where('status', '!=', 'Cancelled')
            ->where('createdat', '>=', now()->subWeek())
            ->count() > 3;
    // End: qualifiesForLoyaltyDiscount method
    }
    // Static check: did this customer place >3 non-cancelled orders this week?
    // Method: loyaltyDiscountEligible — static eligibility check
    public static function loyaltyDiscountEligible($userId): bool
    // Begin: loyaltyDiscountEligible method body
    {
        return static::where('customer_id', $userId)
            ->where('status', '!=', 'Cancelled')
            ->where('createdat', '>=', now()->subWeek())
            ->count() > 3;
    // End: loyaltyDiscountEligible method
    }
    // Return the current loyalty discount rate (10%)
    // Method: loyaltyDiscountRate — return discount rate
    public static function loyaltyDiscountRate(): float
    // Begin: loyaltyDiscountRate method body
    {
        return 0.10;
    // End: loyaltyDiscountRate method
    }
    // Relationship: order belongs to a customer
    // Method: customer — define belongsTo relationship
    public function customer()
    // Begin: customer method body
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    // End: customer method
    }
    // Relationship: order belongs to a collection slot
    // Method: collectionSlot — define belongsTo relationship
    public function collectionSlot()
    // Begin: collectionSlot method body
    {
        return $this->belongsTo(CollectionSlot::class, 'collection_slot_id', 'collection_slot_id');
    // End: collectionSlot method
    }
    // Relationship: order has many order products
    // Method: items — define hasMany relationship
    public function items()
    // Begin: items method body
    {
        return $this->hasMany(OrderProduct::class, 'order_id', 'order_id');
    // End: items method
    }
    // Relationship: order has one payment
    // Method: payment — define hasOne relationship
    public function payment()
    // Begin: payment method body
    {
        return $this->hasOne(Payment::class, 'order_id', 'order_id');
    // End: payment method
    }
}
// End: class body
