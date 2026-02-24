<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory,Notifiable;
    protected $fillable = [
        'code',
        'notes',
        'payment_method',
        'name',
        'email',
        'customer_id'
    ];
    // 1 order có nhiều items
    public function items(){
        return $this->hasMany(OrderProduct::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function getStatusLabelAttribute()
    {
        switch ($this->status) {
            case 1 :
                return 'Đã tiếp nhận';
            case 2:
                return 'Đã xác nhận';
            case 3:
                return 'Shipper đang nhận hàng';
            case 4:
                return 'Shipper đang giao hàng';
            case 5:
                return 'Đã giao hàng thành công';
            case 6:
                return 'Giao hàng thất bại';
            case 7:
                return 'Hủy đơn';
        }
    }

}
