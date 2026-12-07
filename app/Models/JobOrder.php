<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOrder extends Model
{

    protected $fillable = [
        'order_id',
        'design_id',
        'print_type',
        'status',
        'remarks'
    ];

    public function usages()
{
    return $this->hasMany(MaterialUsage::class);
}
}

