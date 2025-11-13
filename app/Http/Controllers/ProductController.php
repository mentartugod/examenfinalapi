<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        
        $products=Product::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($products);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $products = Product::included()->findOrFail($id);

        return response()->json($products);
    }

    // POST /api/products
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'description'    => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'quantity' => 'required|string|max:255',

            
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:categories,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $products = Product::create($request->only([
            'name','description','price','quantity','company_id','category_id'
        ]));
        

        return response()->json($products, 201); // respuesta con código de creación
    }
}
