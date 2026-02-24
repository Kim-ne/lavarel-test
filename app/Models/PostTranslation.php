<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class PostTranslation extends Model
{
    use HasFactory, Notifiable;
    public $timestamps = false;
    protected $fillable = ['title', 'content'];
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
