<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPayment extends Model
{
    protected $fillable = [
    'vendor_id',
    'amount',
    'payment_method',
    'payment_date',
    'notes',
    'status' 
];

public function vendor()
{
    return $this->belongsTo(Vendor::class);
}

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}

