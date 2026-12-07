<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\InventoryItem;
use App\Models\Purchase;

class PurchaseController extends Controller
{
    public function create()
    {
        $vendors = Vendor::all();
        $items = InventoryItem::all();

        return view('inventory.purchase.create', compact('vendors','items'));
    }

    public function store(Request $request)
    {
        // Save purchase history
        Purchase::create([
            'vendor_id' => $request->vendor_id,
            'inventory_item_id' => $request->item_id,
            'quantity' => $request->quantity
        ]);

        // Auto stock update
        $item = InventoryItem::find($request->item_id);
        $item->current_stock += $request->quantity;
        $item->save();

        return redirect('/inventory/purchases');
    }

    public function index()
    {
        $purchases = Purchase::with(['vendor','inventoryItem'])->latest()->get();
        return view('inventory.purchase.index', compact('purchases'));
    }
}
