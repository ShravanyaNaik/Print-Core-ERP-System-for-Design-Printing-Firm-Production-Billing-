<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
    'order_id',
    'customer_name',
    'customer_phone',
    'customer_email',
    'customer_gstin',
    'customer_address',
    'invoice_date',
    'due_date',
    'invoice_number',
    'payment_terms',
    'total_amount',
    'tax',
    'final_amount',
    'paid_amount',
    'balance',
    'status',
    'notes',
    'terms',
];

public function order()
{
    return $this->belongsTo(Order::class);
}

public function items()
{
    return $this->hasMany(InvoiceItem::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}


}