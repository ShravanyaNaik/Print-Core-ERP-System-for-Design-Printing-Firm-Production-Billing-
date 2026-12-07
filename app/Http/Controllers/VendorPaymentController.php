<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\VendorPayment;

class VendorPaymentController extends Controller
{
    public function create()
{
    $purchases = \App\Models\Purchase::all();
    $vendors = \App\Models\Vendor::all();
    return view('inventory.payments.create', compact('vendors'));
}

    public function index()
{
    $payments = VendorPayment::with('vendor')->get();
    return view('inventory.payments.index', compact('payments'));
}

    public function store(Request $request)
    {
        
        VendorPayment::create([
    'vendor_id' => $request->vendor_id,
    'amount' => $request->amount,
    'payment_method' => $request->payment_method,
    'payment_date' => $request->payment_date,
    'notes' => $request->notes,
    'status' => 'Paid' // ✅ ADD THIS
]);
    }


}

