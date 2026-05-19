<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the COLLECTION_SLOT table — available collection time slots for orders
// Definition: CollectionSlot extends Model
class CollectionSlot extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: COLLECTION_SLOT
    protected $table = 'COLLECTION_SLOT';
    // Primary key column: collection_slot_id
    protected $primaryKey = 'collection_slot_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: SLOT_SEQ
    public $sequence = 'SLOT_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: slot_date, time_range, day_of_week, max_orders, current_order_count, is_available
    protected $fillable = [
        'slot_date',
        'time_range',
        'day_of_week',
        'max_orders',
        'current_order_count',
        'is_available',
    ];
    // Type casting: slot_date, is_available
    protected $casts = [
        'slot_date' => 'date',
        'is_available' => 'boolean',
    ];
    // Relationship: collection slot has many orders
    // Method: orders — define hasMany relationship
    public function orders()
    // Begin: orders method body
    {
        return $this->hasMany(Order::class, 'collection_slot_id', 'collection_slot_id');
    // End: orders method
    }
}
// End: class body
