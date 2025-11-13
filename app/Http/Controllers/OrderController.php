<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrdertController extends Controller
{
    // GET /api/orders
    public function index()
    {
        
        $orders=Order::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($orders);
    }

    // GET /api/orders/{id}
    public function show($id)
    {
        $orders = Order::included()->findOrFail($id);

        return response()->json($orders);
    }

    // POST /api/orders
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'name_customer'    => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'status' => 'required|string|max:255',

            
            'product_id' => 'required|exists:products,id',
            'service_id' => 'required|exists:services,id',
            'service_id' => 'required|exists:services,id',
            'company_id' => 'required|exists:companies,id',
            'user_id' => 'required|exists:users,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $orders = Order::create($request->only([
            'name','name_customer','address','phone','status','product_id',
            'service_id','company_id','user_id'
        ]));
        

        return response()->json($orders, 201); // respuesta con código de creación
    }
}
