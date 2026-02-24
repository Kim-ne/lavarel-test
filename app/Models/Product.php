<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category(){
        return $this->belongsTo(Category::class);
    }
    // 1 product có nhiều orderproduct
    public function items(){
        return $this->hasMany(OrderProduct::class);
    }
    public function translations(){
        return $this->hasMany(ProductTranslation::class);
    }
    public function getTranslation(){
        return $this->translations()->where('locale',app()->getLocale())->first();
    }
    public function getNameAttribute(){
        return $this->getTranslation()?->name;
    }
    public function getContentAttribute(){
        return $this->getTranslation()?->content;
    }
}
