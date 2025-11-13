<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{



    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name','name_customer','address','phone','status','product_id',
        'service_id','company_id','user_id'
    ];

    protected $allowIncluded = ['user','company','product','service'];
    protected $allowFilter   = ['name','name_customer','address','phone','status','product_id',
    'service_id','company_id','user_id'];
    
    protected $allowSort     = ['name','name_customer','address','phone','status','product_id',
    'service_id','company_id','user_id'];

    
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function company() {
        return $this->belongsTo(Company::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }


    public function service() {
        return $this->belongsTo(Service::class);
    }
}
