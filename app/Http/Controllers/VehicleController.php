<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // GET /api/vehicles
    public function index()
    {
        
        $vehicles=Vehicle::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($vehicles);
    }

    // GET /api/vehicles/{id}
    public function show($id)
    {
        $vehicles = Vehicle::included()->findOrFail($id);

        return response()->json($vehicles);
    }

    // POST /api/vehicles
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'brand'  => 'required|string|max:255', 
            'model'    => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'plate' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            
            'delivery_id' => 'required|exists:deliveries,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $vehicles = Vehicle::create($request->only([
            'brand','model','year','plate','type','delivery_id'
        ]));

        return response()->json($vehicles, 201); // respuesta con código de creación
    }
}