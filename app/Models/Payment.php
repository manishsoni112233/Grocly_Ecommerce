<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the PAYMENT table — PayPal payment records linked to orders
// Definition: Payment extends Model
class Payment extends Model
// Begin: class body
{
    // Map to DB table: PAYMENT
    protected $table = 'PAYMENT';
    // Primary key column: payment_id
    protected $primaryKey = 'payment_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: PAYMENT_SEQ
    public $sequence = 'PAYMENT_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: order_id, paypaltransactionid, paypalemail, amount, status, paid_at
    protected $fillable = [
        'order_id',
        'paypaltransactionid',
        'paypalemail',
        'amount',
        'status',
        'paid_at',
    ];
    // Type casting: amount, paid_at
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];
    // Relationship: payment belongs to an order
    // Method: order — define belongsTo relationship
    public function order()
    // Begin: order method body
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    // End: order method
    }
}
// End: class body
