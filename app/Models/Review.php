<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the REVIEW table — customer reviews of products, moderated by admin
// Definition: Review extends Model
class Review extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: REVIEW
    protected $table = 'REVIEW';
    // Primary key column: review_id
    protected $primaryKey = 'review_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: REVIEW_SEQ
    public $sequence = 'REVIEW_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Custom created_at column: created_at
    const CREATED_AT = 'created_at';
    // Custom updated_at column: null (not used)
    const UPDATED_AT = null;
    // Use timestamps: true
    public $timestamps = true;
    // Mass-assignable fields: product_id, customer_id, admin_id, rating, comments, status
    protected $fillable = [
        'product_id',
        'customer_id',
        'admin_id',
        'rating',
        'comments',
        'status',
    ];
    // Type casting: rating
    protected $casts = [
        'rating' => 'integer',
    ];
    // Scope: only return reviews with status 'Approved'
    // Scope: approved
    public function scopeApproved($query)
    // Begin: scopeApproved method body
    {
        return $query->where('status', 'Approved');
    // End: scopeApproved method
    }
    // Relationship: review belongs to a product
    // Method: product — define belongsTo relationship
    public function product()
    // Begin: product method body
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    // End: product method
    }
    // Relationship: review belongs to a customer
    // Method: customer — define belongsTo relationship
    public function customer()
    // Begin: customer method body
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    // End: customer method
    }
    // Relationship: review belongs to an admin
    // Method: admin — define belongsTo relationship
    public function admin()
    // Begin: admin method body
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    // End: admin method
    }
}
// End: class body
