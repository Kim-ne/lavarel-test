<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
     function index(request $request){
        $list = Product::all();
        // json_encode($list);
        // json_encode($json);

        return response()->json($list);
    }

}
