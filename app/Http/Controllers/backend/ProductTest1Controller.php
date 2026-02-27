<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Services\ProductServiceInterface;
use Illuminate\Http\Request;

class ProductTest1Controller extends Controller
{
    public function __construct(
        protected ProductServiceInterface $productService
    )
    {}
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productList = $this->productService->getProductList();
        
        return view('fontend.products.index', [
            'productList' => $productList,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
