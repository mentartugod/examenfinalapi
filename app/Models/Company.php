<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'company_name','legal_representative_name','legal_representative_dni','legal_representative_eamail'
        ,'legal_name_company','bank_name','billing_address','user_id'
    ];

    protected $allowIncluded = ['user','Categories','orders','products','services'];
    protected $allowFilter   = ['company_name','legal_representative_name','legal_representative_dni','legal_representative_eamail'
    ,'legal_name_company','bank_name','billing_address','user_id'];

    protected $allowSort     = ['company_name','legal_representative_name','legal_representative_dni','legal_representative_eamail'
    ,'legal_name_company','bank_name','billing_address','user_id'];



    public function user() {
        return $this->belongsTo(User::class);
    }



    public function Categories() {
        return $this->hasMany(Category::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function products() {
        return $this->hasMany(Product::class);
    }

    public function services() {
        return $this->hasMany(Service::class);
    }
}
