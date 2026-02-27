<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use App\Http\Services\ProductServiceInterface;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function __construct(
        protected ProductServiceInterface $productService
    )
    {}

     function index(){
         $productList = $this->productService->getProductList();
         
        return view('fontend.products.index', [
            'productList' => $productList,
        ]);
    }
    function detail(Request $request  ,$alias,$id){
        $item = Product::where(['status'=>1,'alias'=>$alias,'id'=>$id])->first();
        // dd($item);
        if(!$item)
            return redirect()->route('products.index');
        $relates = Product::where(['status'=>1])
                        ->where('id','!=',$id)->take(4)
                        ->orderByRaw('rand() DESC')->get();
        return view('fontend.products.product_detail',['item'=>$item,'relates'=>$relates]);

    }

}
