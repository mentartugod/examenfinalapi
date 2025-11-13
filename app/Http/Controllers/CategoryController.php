<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // GET /api/categories
    public function index()
    {
        
        $categories=Category::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($categories);
    }

    // GET /api/categories/{id}
    public function show($id)
    {
        $categories = Category::included()->findOrFail($id);

        return response()->json($categories);
    }

    // POST /api/categories
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'description'    => 'required|string|max:255',
 
            'company_id' => 'required|exists:companies,id',

        ]);


        // crea el registro usando solo los campos permitidos
        $categories = Category::create($request->only([
            'name','description','company_id'
        ]));
        

        return response()->json($categories, 201); // respuesta con código de creación
    }
}
