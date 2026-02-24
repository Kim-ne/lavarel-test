<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module2 extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $connection = 'mysqldb2';
    public $timestamps = false; // Nếu bảng không có cột created_at và updated_at
    public $incrementing = false;
}
