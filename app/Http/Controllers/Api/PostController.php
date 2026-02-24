<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Throwable;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     * method: get , rp:200
     */
    public function index()
    {
        try{
                // throw new \Exception('loi roi');
                return response()->json(Post::paginate(10), 200);
        }catch(Throwable $e)
            {
                return response()->json(['mgs'=>$e->getMessage(),'error'=>true],500);
            }

    }

    /**
     * Store a newly created resource in storage.
     * method: post =>201
     */
    public function store(Request $request)
    {
        //lay du lieu
        // validate
        // ghi moi
        // dd($request->name['vi']);
        return response()->json(['status' => 1, 'msg' =>'success', 'data' =>$request->all() ],201);
    }

    /**
     * Update the specified resource in storage.
     * method: put/patch =>204
     */
    public function update(Request $request, string $id)
    {
        // ghi vào db
        //  dd($id);
        return response()->json(['status' => 1, 'msg' =>'success','id'=>$id, 'data' =>$request->all() ],204);
    }

    /**
     * Remove the specified resource from storage.
     * method: delete =>204
     */
    public function destroy(string $id)
    {
        return response()->json(['status' => 1, 'msg' =>'success','id'=>$id],204);
    }
}
