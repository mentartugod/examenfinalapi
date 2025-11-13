<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{


    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name','description','price','quantity','company_id','category_id'
    ];

    protected $allowIncluded = ['company','category','carts','orders'];
    protected $allowFilter   = ['name','description','price','quantity','company_id','category_id'];
    protected $allowSort     = ['name','description','price','quantity','company_id','category_id'];




    public function company() {
        return $this->belongsTo(Company::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }


    public function carts() {
        return $this->hasMany(Cart::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }


}
