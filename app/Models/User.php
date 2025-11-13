<?php

namespace App\Models;
use App\Traits\ApiScopes;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        'lastname','country','phone', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }




    use ApiScopes;

    

    protected $allowIncluded = ['rols','delivery','company','carts','orders'];
    protected $allowFilter   = ['name','lastname','email','country','phone'];
    protected $allowSort     = ['name','lastname','email','country','phone'];




    public function rols() {
        return $this->belongsToMany(Rol::class, 'roles_users','user_id', 'rol_id' );
    }




    public function delivery() {
        return $this->hasOne(Delivery::class);
    }

    public function company() {
        return $this->hasOne(Company::class);
    }




    public function carts() {
        return $this->hasMany(Cart::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
