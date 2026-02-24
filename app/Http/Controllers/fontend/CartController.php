<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use PHPUnit\Event\Code\Throwable;


class CartController extends Controller
{
    function cart()
    {
        $collection = collect(session('carts'));
        // dd($collection);
        return view('fontend.products.cart.cart', ['collection' => $collection]);
    }
    function order()
    {
        $collection = collect(session('carts'));
        if ($collection->isEmpty()) {
            return redirect()->route('cart.index');
        }
        return view('fontend.products.cart.order', ['collection' => $collection, 'i' => 1]);
    }
    function orderPost(request $request)
    {
        // dd($request->all());
        $cart = collect(session('carts'));
        if (!$cart)
            return redirect()->route('cart.index');
        // validate dữ liệu
        $request->validate([
            "firstname" => 'required|max:50',
            "lastname" => 'required|max:50',
            "phone" => 'required|numeric',
            "email" => 'required|email|max:50',
            "address" => 'required|max:100',
            "payment_method" => ['required', Rule::in(['COD'])]

        ], [
            'firstname.required' => 'Họ tên không được để trống',
            'lastname.required' => 'Tên không được để trống',
            'phone.required' => 'Số điện thoại không được để trống',
            'email.required' => 'Email không được để trống',
            'address.required' => 'Địa chỉ không được để trống',
            'payment.required' => 'Phương thức thanh toán không được để trống',
            'phone.numeric' => 'Số điện thoại phải là số',
            'payment.in' => 'Phương thức thanh toán không hợp lệ'
        ]);
        // tiến hành ghi vào db
        $fillable = $request->all();
        $fillable['code'] = rand(100000, 999999);
        $order = Order::create($fillable);
        $total_amout = 0;
        // ghi tiếp thông tin vào bảng order_product
        foreach ($cart as $item) {
            $fillitem = [
                'product_id' => $item->id,
                'order_id' => $order->id,
                'qty' => $item->buy_qty,
                'price' => $item->price,
            ];
            $total_amout += $item->buy_qty * $item->price;
            OrderProduct::create($fillitem);
        }
        // tạo khách hàng (nếu có)
        if ($request->is_create) {
            $customer = Customer::create();
            $customer->firstname = $request->firstname;
            $customer->lastname = $request->lastname;
            $customer->phone = $request->phone;
            $customer->email = $request->email;
            $customer->address = $request->address;
            // KH không nhập tt thì ng đặt = ng nhận
            $customer->ship_firstname = $request->firstname;
            $customer->ship_lastname = $request->lastname;
            $customer->ship_phone = $request->phone;
            $customer->ship_email = $request->email;
            $customer->ship_address = $request->address;
            if($request->is_shipping){
                $customer->ship_firstname = $request->ship_firstname;
                $customer->ship_lastname = $request->ship_lastname;
                $customer->ship_phone = $request->ship_phone;
                $customer->ship_email = $request->ship_email;
                $customer->ship_address = $request->ship_address;
            }
            $customer->password = Hash::make($request->password);
            $customer->save();
            $order->customer_id = $customer->id;

        }

        // lên đơn xong -> xuất thông báo
        $order->status = 1; //đã tiếp nhận
        $order->order_date = now();
        $order->total_amount = $total_amout + ($total_amout * 0.1); // tính cả VAT
        $order->save();
        // xóa giỏ hàng
        session(['carts' => null]);
        // gửi mail
        try{
              Mail::send('fontend.template_email.order', ['order' => $order], function ($message) use ($order) {
                // $message->from('john@johndoe.com', 'John Doe');
                // $message->sender('john@johndoe.com', 'John Doe');
                $message->to($order->email, $order->name);
                // $message->cc('john@johndoe.com', 'John Doe');
                // $message->bcc('john@johndoe.com', 'John Doe');
                // $message->replyTo('john@johndoe.com', 'John Doe');
                $message->subject('Order No:' . $order->code);
                // $message->priority(3);
                // $message->attach('pathToFile');
            });
        }catch(Throwable){
            // ghi lỗi vào log
        }
        return redirect()->route('cart.compeled')->with(['ordered' => $order]);
    }
    function compeled()
    {
        $ordered = session('ordered');
        if (!$ordered) {
            return redirect()->route('cart.index');
        }
        // dd($collection);
        return view('fontend.products.cart.compeled', ['ordered' => $ordered]);
    }
    function addItem(request $request, $id)
    {
        $item = Product::where(['status' => 1, 'id' => $id])->first();
        if (!$item)
            return redirect()->route('products.index');
        // tiến hành add hàng vào giỏ (ss)
        $carts = session('carts');
        /**
         * [
         * 'id' =>[ thông tin sp]
         * ]
         */
        if (isset($carts[$item->id])) {
            $carts[$item->id]->buy_qty += 1;
        } else {
            $cartsItem =  new \stdClass();
            $cartsItem->id = $item->id;
            $cartsItem->name = $item->name;
            $cartsItem->price = $item->price;
            $cartsItem->img = $item->img;
            $cartsItem->qty = $item->qty;
            $cartsItem->buy_qty = 1;
            $carts[$item->id] = $cartsItem;
        }
        // ghi dữ liệu vào ss
        Session(['carts' => $carts]);
        return redirect()->route('cart.index');
    }
    function delItem(request $request, $id)
    {
        $carts = session('carts');
        if (isset($carts[$id])) {

            unset($carts[$id]);
        }
        // ghi dữ liệu vào ss
        Session(['carts' => $carts]);
        return redirect()->route('cart.index');
    }
    function update(request $request)
    {
        $carts = collect(session('carts'));
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index');
        }
        $er = '';
        foreach ($request->qtys as $id => $qty) {
            $q = (int)abs($qty);
            if ($q <= $carts[$id]->qty) {
                $carts[$id]->buy_qty = abs($qty);
            } else {
                $er .= $carts[$id]->name . ' không đủ hàng';
            }
        }
        //  dd($request->all());
        session()->put('carts', $carts->toArray());
        // dd($request->all());
        return redirect()->route('cart.index')->with(['error' => $er]);
    }
    function empty(request $request)
    {
        // xóa giỏ hàng
        Session(['carts' => null]);
        return redirect()->route('cart.index');
    }
}

