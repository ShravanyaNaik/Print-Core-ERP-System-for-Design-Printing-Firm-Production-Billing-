<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'unit',
        'current_stock',
        'minimum_stock'
    ];

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function movements()
{
    return $this->hasMany(StockMovement::class);
}

public function purchases()
{
    return $this->hasMany(Purchase::class);
}

public function usages()
{
    return $this->hasMany(MaterialUsage::class);
}
}

