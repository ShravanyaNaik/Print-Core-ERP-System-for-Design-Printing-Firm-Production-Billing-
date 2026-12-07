<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function create()
    {
        
        return view('orders.create');
    }

    public function store(Request $request)
    {
        Order::create($request->all());
        return redirect('/orders/list');
    }

    public function list()
    {
        $orders = Order::all();
        return view('orders.list', compact('orders'));
    }

    
}
