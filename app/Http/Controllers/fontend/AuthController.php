<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use PhpParser\ErrorHandler\Throwing;
use Throwable;

class AuthController extends Controller
{
    function login()
    {
        return view('fontend.auth.login_cus',['user' => Auth::user()]);
    }
    function loginPost(Request $request)
    {
        $request->validate([
            'username' => 'email|required',
            'password' => 'min:6|max:50|required'
        ], [
            'username.email' => 'Username phải là định dạng email',
            'username.required' => 'Username không được để trống',
            'password.required' => 'Password không được để trống',
            'password.min' => 'Password phải có ít nhất 6 ký tự',
            'password.max' => 'Password không được vượt quá 50 ký tự'
        ]);
        // tiến hành đăng nhập
        $cer = Auth::guard('buyer')->attempt(['email' => $request->username, 'password' => $request->password], $request->remember);
        // gruard('buyer') chọn khi trong auth defaults không phải là buyer
        if($cer){
            if(Auth::user()->status == 1){
                return redirect()->route('home');
            } else{
                // đá ra ngoài
                Auth::logout();
                return redirect()->back()->with(['er' => 'Tài khoản của bạn đã bị khóa']);
            }
        }
        // dd(vars: $request->all());
        return redirect()->back()->with(['er' => 'Đăng nhập thành công']);

    }
    function logout(){
        Auth::logout();
        return redirect()->route('home');
    }
    function profile()
    {
        return view('fontend.auth.profile');
    }

}
