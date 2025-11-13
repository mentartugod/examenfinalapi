<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name'
    ];

    protected $allowIncluded = ['users'];
    protected $allowFilter   = ['name'];
    protected $allowSort     = ['name'];


    public function users() {
        return $this->belongsToMany(User::class, 'roles_users', 'rol_id', 'user_id');
    }
}
