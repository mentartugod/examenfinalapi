<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Company;
use App\Models\Delivery;   
use App\Models\Order;   
use App\Models\Product;   
use App\Models\Rol;   
use App\Models\Service;   
use App\Models\User;   
use App\Models\Vehicle;   

use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function consultas(){

        // $Delivery= User::find(1);
        // return $Delivery->delivery;

       $book=Category::find(2);
       return $book->Company;
    }    

}
