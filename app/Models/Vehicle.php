<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'brand','model','year','plate','type','delivery_id'
    ];

    protected $allowIncluded = ['delivery'];
    protected $allowFilter   = ['brand','model','year','plate','type','delivery_id'];
    protected $allowSort     = ['brand','model','year','plate','type','delivery_id'];


    public function delivery() {
        return $this->belongsTo(Delivery::class);
    }
}
