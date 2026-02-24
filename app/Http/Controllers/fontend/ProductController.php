<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
     function index(request $request){
        $list = Product::orderBy('price','desc')
                ->where('status',1)
                ->paginate(10);//lấy danh sách nhưng có phân trang
                // ->doesnthave // tìm không có dữ liệu category
                // ->whereHas() // tìm có dữ liệu category
                // ->first();
                // dd($list);

        return view('fontend.products.index',['collection'=>$list]);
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
