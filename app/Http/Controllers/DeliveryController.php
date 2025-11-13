<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    // GET /api/products
    public function index()
    {
        
        $deliveries=Delivery::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($deliveries);
    }

    // GET /api/deliveries/{id}
    public function show($id)
    {
        $deliveries = Delivery::included()->findOrFail($id);

        return response()->json($deliveries);
    }

    // POST /api/deliveries
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'gender'  => 'required|string|max:255', 
            'birth_date'    => 'required|string|max:255',
            'vehicle_type' => 'required|string|max:255',
            'dni_document_back' => 'required|string|max:255',
            'driving_license' => 'required|string|max:255',
            'trancite_lisence' => 'required|string|max:255',
            'profile_photo' => 'required|string|max:255',

            
            'user_id' => 'required|exists:users,id',

        ]);


        // crea el registro usando solo los campos permitidos
        $deliveries = Delivery::create($request->only([
            'gender','birth_date','vehicle_type','dni_document_back','driving_license','trancite_lisence',
            'profile_photo','user_id'

        ]));
        

        return response()->json($deliveries, 201); // respuesta con código de creación
    }
}


