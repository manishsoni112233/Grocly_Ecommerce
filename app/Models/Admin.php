<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the ADMINS table — admin profile linked to a User
// Definition: Admin extends Model
class Admin extends Model
// Begin: class body
{
    // Map to DB table: ADMINS
    protected $table = 'ADMINS';
    // Primary key column: admin_id
    protected $primaryKey = 'admin_id';
    // Auto-increment: false (inherits from user)
    public $incrementing = false;
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: admin_id
    protected $fillable = [
        'admin_id',
    ];
    // Relationship: admin belongs to a user
    // Method: user — define belongsTo relationship
    public function user()
    // Begin: user method body
    {
        return $this->belongsTo(User::class, 'admin_id', 'user_id');
    // End: user method
    }
    // Relationship: admin has many reviews (moderated)
    // Method: reviews — define hasMany relationship
    public function reviews()
    // Begin: reviews method body
    {
        return $this->hasMany(Review::class, 'admin_id', 'admin_id');
    // End: reviews method
    }
}
// End: class body
