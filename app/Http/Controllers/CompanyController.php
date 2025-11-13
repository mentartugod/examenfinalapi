<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // GET /api/companies
    public function index()
    {
        
        $companies=Company::included()->filter()->sort()->getOrPaginate();
        // $participants = Participant::included()->filter()->sort()->get();

        return response()->json($companies);
    }

    // GET /api/companies/{id}
    public function show($id)
    {
        $companies = Company::included()->findOrFail($id);

        return response()->json($companies);
    }

    // POST /api/companies
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'company_name'  => 'required|string|max:255', 
            'legal_representative_name'    => 'required|string|max:255',
            'legal_representative_dni' => 'required|string|max:255',
            'legal_representative_eamail' => 'required|string|max:255',
            'legal_name_company' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'billing_address' => 'required|string|max:255',

            
            'user_id' => 'required|exists:users,id',
        ]);


        // crea el registro usando solo los campos permitidos
        $companies = Company::create($request->only([
            'company_name','legal_representative_name','legal_representative_dni','legal_representative_eamail'
            ,'legal_name_company','bank_name','billing_address','user_id'
        ]));
        

        return response()->json($companies, 201); // respuesta con código de creación
    }
}
