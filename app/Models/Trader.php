<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the TRADER table — business profile of a trader user
// Definition: Trader extends Model
class Trader extends Model
// Begin: class body
{
    // Map to DB table: TRADER
    protected $table = 'TRADER';
    // Primary key column: trader_id
    protected $primaryKey = 'trader_id';
    // Auto-increment: false (inherits from user)
    public $incrementing = false;
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: trader_id, business_name, business_contact_number
    protected $fillable = [
        'trader_id',
        'business_name',
        'business_contact_number',
    ];
    // Relationship: trader belongs to a user
    // Method: user — define belongsTo relationship
    public function user()
    // Begin: user method body
    {
        return $this->belongsTo(User::class, 'trader_id', 'user_id');
    // End: user method
    }
    // Relationship: trader has many shops
    // Method: shops — define hasMany relationship
    public function shops()
    // Begin: shops method body
    {
        return $this->hasMany(Shop::class, 'trader_id', 'trader_id');
    // End: shops method
    }
}
// End: class body
