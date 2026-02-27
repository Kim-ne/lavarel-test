<?php

namespace App\Http\Services;

interface ProductServiceInterface
{
    /**
     * Get a paginated list of products.
     *
     * @return mixed
     */
    public function getProductList(): mixed;
}