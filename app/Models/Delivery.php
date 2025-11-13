<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'gender','birth_date','vehicle_type','dni_document_back','driving_license','trancite_lisence',
        'profile_photo','user_id'
    ];

    protected $allowIncluded = ['user','vehicle'];
    protected $allowFilter   = ['gender','birth_date','vehicle_type','dni_document_back','driving_license','trancite_lisence',
    'profile_photo','user_id'];
    protected $allowSort     = ['gender','birth_date','vehicle_type','dni_document_back','driving_license','trancite_lisence',
    'profile_photo','user_id'];

    public function user() {
        return $this->belongsTo(User::class,'user_id');
    }

    public function vehicle() {
        return $this->hasOne(Vehicle::class,'delivery_id');
    }


}
