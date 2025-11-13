<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name','description','company_id'
    ];

    protected $allowIncluded = ['Company','services','products'];
    protected $allowFilter   = ['name','description','company_id'];
    protected $allowSort     = ['name','description','company_id'];

    public function Company() {
        return $this->belongsTo(Company::class);
    }


    public function services() {
        return $this->hasMany(Service::class);
    }

    public function products() {
        return $this->hasMany(Product::class);
    }
}
