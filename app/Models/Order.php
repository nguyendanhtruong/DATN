<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // THÊM RELATIONSHIP NÀY ĐỂ SỬA LỖI
    public function order_details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}