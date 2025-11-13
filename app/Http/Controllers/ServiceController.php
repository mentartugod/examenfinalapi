<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // GET /api/services
    public function index()
    {
        
        $services=Service::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($services);
    }

    // GET /api/services/{id}
    public function show($id)
    {
        $services = Service::included()->findOrFail($id);

        return response()->json($services);
    }

    // POST /api/services
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'description'    => 'required|string|max:255',
            'price' => 'required|string|max:255',

            
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:categories,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $services = Service::create($request->only([
            'name','description','price','company_id','category_id'
        ]));

        return response()->json($services, 201); // respuesta con código de creación
    }
}