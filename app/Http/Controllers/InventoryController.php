<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\StockTransaction;


class InventoryController extends Controller
{
    public function index()
{
    $items = InventoryItem::all();

    // Low stock check
    foreach ($items as $item) {
        if ($item->stock <= $item->min_stock) {
            $item->low_stock = true;
        } else {
            $item->low_stock = false;
        }
    }

    return view('inventory.index', compact('items'));
}

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        InventoryItem::create($request->all());
        return redirect('/inventory/items')->with('success', 'Item Added');
    }


    // Stock IN
    public function stockIn(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $item = InventoryItem::findOrFail($id);

    // Increase stock
    $item->current_stock += $request->quantity;
    $item->save();

    // Save transaction
    StockTransaction::create([
        'inventory_id' => $item->id,
        'quantity' => $request->quantity,
        'type' => 'IN'
    ]);

    return back()->with('success', 'Stock added successfully!');
}

    // Stock OUT (Consumption)
   public function stockOut(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $item = InventoryItem::findOrFail($id);

    if ($item->current_stock < $request->quantity) {
        return back()->with('error', 'Not enough stock!');
    }

    // Decrease stock
    $item->current_stock -= $request->quantity;
    $item->save();

    // Save transaction
    StockTransaction::create([
        'inventory_id' => $item->id,
        'quantity' => $request->quantity,
        'type' => 'OUT'
    ]);

    // ✅ LOW STOCK NOTIFICATION
    if ($item->current_stock <= $item->minimum_stock) {

        foreach(\App\Models\User::all() as $user){

            $user->notify(
                new \App\Notifications\ERPNotification(
                    "Low stock alert: {$item->name} below minimum level",
                    "warning"
                )
            );

        }
    }

    return back()->with('success', 'Stock removed successfully!');
}
}
