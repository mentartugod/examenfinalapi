<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'quantity','user_id','product_id','service_id'
    ];

    protected $allowIncluded = ['user','product','service'];
    protected $allowFilter   = ['quantity','user_id','product_id','service_id'];
    protected $allowSort     = ['quantity','user_id','product_id','service_id'];



    public function user() {
        return $this->belongsTo(User::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }

    
    public function service() {
        return $this->belongsTo(Service::class);
    }
}
