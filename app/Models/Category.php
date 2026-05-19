<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Model base class
use Illuminate\Database\Eloquent\Model;
// Model for the CATEGORYS table — product categories
// Definition: Category extends Model
class Category extends Model
// Begin: class body
{
    // Use trait: HasFactory
    use HasFactory;
    // Map to DB table: CATEGORYS
    protected $table = 'CATEGORYS';
    // Primary key column: category_id
    protected $primaryKey = 'category_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: CATEGORY_SEQ
    public $sequence = 'CATEGORY_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Use timestamps: false
    public $timestamps = false;
    // Mass-assignable fields: category_name, category_description
    protected $fillable = [
        'category_name',
        'category_description',
    ];
    // Relationship: category has many products
    // Method: products — define hasMany relationship
    public function products()
    // Begin: products method body
    {
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    // End: products method
    }
}
// End: class body
