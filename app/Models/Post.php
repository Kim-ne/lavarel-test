<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Post extends Model implements TranslatableContract
{
    use Translatable, HasFactory, Notifiable;
    protected $table = 'post';
    public $translatedAttributes = ['title', 'content'];
    protected $fillable = ['author'];
    public function postTranslations()
    {
        return $this->hasMany(PostTranslation::class, 'post_id');
    }
}
