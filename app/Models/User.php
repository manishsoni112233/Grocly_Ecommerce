<?php
// ──────────────────────────────────────────
// Declare namespace
namespace App\Models;
// Import: UserFactory factory
use Database\Factories\UserFactory;
// Import: HasFactory trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import: Authenticatable base class
use Illuminate\Foundation\Auth\User as Authenticatable;
// Import: Notifiable trait
use Illuminate\Notifications\Notifiable;
// Authenticatable model for the USERR table — handles login, role-based access, and relationships to Trader/Customer profiles
// Definition: User extends Authenticatable
class User extends Authenticatable
// Begin: class body
{
    /** @use HasFactory<UserFactory> */
    // Use trait: HasFactory, Notifiable
    use HasFactory, Notifiable;
    // Map to DB table: USERR
    protected $table = 'USERR';
    // Primary key column: user_id
    protected $primaryKey = 'user_id';
    // Auto-increment: true
    public $incrementing = true;
    // Oracle sequence: USER_SEQ
    public $sequence = 'USER_SEQ';
    // Key data type: int
    protected $keyType = 'int';
    // Custom created_at column: createdat
    const CREATED_AT = 'createdat';
    // Custom updated_at column: updatedat
    const UPDATED_AT = 'updatedat';
    // Mass-assignable fields: firstname, lastname, email, passwrd, phone, urole, isverified, isactive
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'passwrd',
        'phone',
        'urole',
        'isverified',
        'isactive',
        'apex_password_hash',
    ];
    // Hidden from serialization: passwrd
    protected $hidden = [
        'passwrd',
    ];
    // Method: casts — define attribute type casting
    protected function casts(): array
    // Begin: casts method body
    {
        return [
            'passwrd' => 'hashed',
            'isverified' => 'boolean',
            'isactive' => 'boolean',
        ];
    // End: casts method
    }
    // Tell Laravel's auth system to use the passwrd column for password checking
    // Method: getAuthPassword — return password hash
    public function getAuthPassword()
    // Begin: getAuthPassword method body
    {
        return $this->passwrd;
    // End: getAuthPassword method
    }
    // Disable remember-me tokens (not stored in this table)
    // Method: getRememberToken — always return null
    public function getRememberToken()
    // Begin: getRememberToken method body
    {
        return null;
    // End: getRememberToken method
    }
    // Method: setRememberToken — no-op (remember token not stored)
    public function setRememberToken($value) {}
    // Relationship: user has one Trader profile
    // Method: trader — define hasOne relationship to Trader
    public function trader()
    // Begin: trader method body
    {
        return $this->hasOne(Trader::class, 'trader_id', 'user_id');
    // End: trader method
    }
    // Relationship: user has one Customer profile
    // Method: customer — define hasOne relationship to Customer
    public function customer()
    // Begin: customer method body
    {
        return $this->hasOne(Customer::class, 'customer_id', 'user_id');
    // End: customer method
    }
    // Relationship: user has one Admin profile
    // Method: admin — define hasOne relationship to Admin
    public function admin()
    // Begin: admin method body
    {
        return $this->hasOne(Admin::class, 'admin_id', 'user_id');
    // End: admin method
    }
    // Relationship: get all shops owned by this user through their Trader profile
    // Method: shops — define hasManyThrough relationship to Shop
    public function shops()
    // Begin: shops method body
    {
        return $this->hasManyThrough(Shop::class, Trader::class, 'trader_id', 'trader_id', 'user_id', 'trader_id');
    // End: shops method
    }
}
// End: class body
