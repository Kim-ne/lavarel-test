<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTranslation extends Model
{
    protected $table = 'products_translation';
    public function Product(){
        return $this->belongsTo(Product::class);
    }

}
