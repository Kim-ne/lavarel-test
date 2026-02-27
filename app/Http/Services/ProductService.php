<?php

namespace App\Http\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService implements ProductServiceInterface
{
    /**
     * Get a paginated list of products.
     *
     * @return LengthAwarePaginator
     */
    public function getProductList(): LengthAwarePaginator
    {
        return Product::getList();
    }
}