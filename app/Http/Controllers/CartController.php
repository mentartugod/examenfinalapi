<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // GET /api/carts
    public function index()
    {
        
        $carts=Cart::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($carts);
    }

    // GET /api/carts/{id}
    public function show($id)
    {
        $carts = Cart::included()->findOrFail($id);

        return response()->json($carts);
    }

    // POST /api/carts
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            
            'quantity' => 'required|string|max:255',

            
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'service_id' => 'required|exists:services,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $carts = Cart::create($request->only([
            'quantity','user_id','product_id','service_id'
        ]));
        

        return response()->json($carts, 201); // respuesta con código de creación
    }
}
