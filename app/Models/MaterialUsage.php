<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialUsage extends Model
{
    protected $fillable = [
        'production_job_id',
        'inventory_item_id',
        'quantity_used'
    ];
}
