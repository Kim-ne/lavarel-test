<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use App\Models\Module2;
use App\Models\Product;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;
use PhpParser\ErrorHandler\Throwing;
use Throwable;

class HomeController extends Controller
{
    function index()
    {
        $list = Product::orderBy('price', 'desc')
            ->take(8)->get();
        // dd($list);
        // $test = Module2::first();
        // dd($test);
        return view('fontend.index', ['collection' => $list]);
    }
    function contact()
    {
        return view('fontend.contact');
    }
    function blog()
    {
        return view('fontend.blog');
    }
    function about()
    {
        return view('fontend.about');
    }
    function blog_detail()
    {
        return view('fontend.blog_detail');
    }
    function testmail(request $request)
    {
        return view('fontend.test.test_mail');
    }
    function testmailPost(Request $request)
    {
        // phải validate dữ liệu
        // dd($request->all());
        // Mail text
        $content = $request->input('content');
        try {
            // Mail::raw($content, function ($message) use ($request) {
            //     //$message->from('john@johndoe.com', 'John Doe');
            //     //$message->sender('john@johndoe.com', 'John Doe');
            //     $message->to($request->email, $request->name);
            //     //$message->cc('john@johndoe.com', 'John Doe');
            //     //$message->bcc('john@johndoe.com', 'John Doe');
            //     //$message->replyTo('john@johndoe.com', 'John Doe');
            //     $message->subject($request->title);
            //     //$message->priority(3);
            //     //$message->attach('pathToFile');
            // });
            // Mail html
            Mail::send('fontend.template_email.order', ['code'=>rand(0,10000),'name'=>'Kim'], function ($message) use ($request) {
                // $message->from('john@johndoe.com', 'John Doe');
                // $message->sender('john@johndoe.com', 'John Doe');
                $message->to($request->email, $request->name);
                // $message->cc('john@johndoe.com', 'John Doe');
                // $message->bcc('john@johndoe.com', 'John Doe');
                // $message->replyTo('john@johndoe.com', 'John Doe');
                $message->subject($request->title);
                // $message->priority(3);
                // $message->attach('pathToFile');
            });
            // đã gửi thành công
            return redirect()->back()->with(['er' => 'Gửi mail thành công']);
        } catch (Throwable $e) {
            return redirect()->back()->with(['er' => $e->getMessage()]);
        }
    }
}
