<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'service',
        'quantity',
        'total_price',
        'delivery_date',
        'status'
    ];

    public function invoice()
{
    return $this->hasOne(Invoice::class);
}

public function items()
{
    return $this->hasMany(Order::class, 'order_id');
}
}

