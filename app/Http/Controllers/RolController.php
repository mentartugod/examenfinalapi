<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    // GET /api/rols
    public function index()
    {
        
        $rols=Rol::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($rols);
    }

    // GET /api/rols/{id}
    public function show($id)
    {
        $rols = Rol::included()->findOrFail($id);

        return response()->json($rols);
    }

    // POST /api/rols
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 

        ]);


        // crea el registro usando solo los campos permitidos
        $rols = Rol::create($request->only([
            'name'
        ]));

        return response()->json($rols, 201); // respuesta con código de creación
    }
}