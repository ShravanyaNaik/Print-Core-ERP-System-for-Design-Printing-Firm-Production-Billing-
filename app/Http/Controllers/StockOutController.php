<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\StockTransaction;

class StockOutController extends Controller
{
    public function index()
    {
        $transactions = StockTransaction::where('type', 'OUT')
            ->with('inventory')
            ->latest()
            ->get();

        return view('inventory.stockout.index', compact('transactions'));
    }

    public function create()
    {
        $items = InventoryItem::all();
        return view('inventory.stockout.create', compact('items'));
    }

    public function store(Request $request)
{
    $request->validate([
        'inventory_id' => 'required',
        'quantity' => 'required|integer|min:1'
    ]);

    $item = InventoryItem::find($request->inventory_id);

    if ($item->current_stock < $request->quantity) {
        return back()->with('error', 'Not enough stock!');
    }

    // Reduce stock
    $item->current_stock -= $request->quantity;
    $item->save();

    // Save stock transaction
    StockTransaction::create([
        'inventory_id' => $request->inventory_id,
        'quantity' => $request->quantity,
        'type' => 'OUT'
    ]);

    return redirect('/stock-out')->with('success', 'Stock Out Successful');
}
}