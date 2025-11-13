<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        
        $users=User::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($users);
    }

    // GET /api/users/{id}
    public function show($id)
    {
        $users = User::included()->findOrFail($id);

        return response()->json($users);
    }

    // POST /api/users
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'email'    => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:255',

        ]);


        // crea el registro usando solo los campos permitidos
        $users = User::create($request->only([
            'name',
            'email',
            'password',

            'lastname','country','phone',
        ]));

        return response()->json($users, 201); // respuesta con código de creación
    }
}