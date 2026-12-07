<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor;
use App\Models\InventoryItem;

class Purchase extends Model
{
    protected $fillable = [
        'vendor_id',
        'inventory_item_id',
        'quantity',
        'purchases'
    ];

    public function vendor()
{
    return $this->belongsTo(Vendor::class);
}

public function inventoryItem()
{
    return $this->belongsTo(InventoryItem::class);
}
}
