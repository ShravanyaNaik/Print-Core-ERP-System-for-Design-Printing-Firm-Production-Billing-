<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\MaterialUsage;
use App\Models\Purchase;

class InventoryReportController extends Controller
{
    public function index()
    {
        return view('inventory.reports.index');
    }

    public function lowStock()
    {
        $items = InventoryItem::whereColumn(
            'current_stock', '<=', 'minimum_stock'
        )->get();

        return view('inventory.reports.low_stock', compact('items'));
    }

    public function usage()
    {
        $usages = MaterialUsage::with('inventoryItem')->get();
        return view('inventory.reports.usage', compact('usages'));
    }

    public function vendorWise()
    {
        $purchases = Purchase::with('vendor', 'inventoryItem')->get();
        return view('inventory.reports.vendor', compact('purchases'));
    }
}