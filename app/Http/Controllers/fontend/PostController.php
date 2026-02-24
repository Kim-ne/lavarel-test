<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use App\Models\Module2;
use App\Models\Post;
use App\Models\PostTranslation;

class PostController extends Controller
{
    function index()
    {
        $list = Post::orderBy('author', 'desc') ->get();
        return view('fontend.post.index', ['collection' => $list]);
    }
    function detail($id)
    {
        $item = Post::find($id);

        return view('fontend.post.post_detail', ['item' => $item]);
    }

}
