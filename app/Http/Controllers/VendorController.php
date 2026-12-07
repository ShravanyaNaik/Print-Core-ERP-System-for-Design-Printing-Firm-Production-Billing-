<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::all();
        return view('inventory.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('inventory.vendors.create');
    }

    public function store(Request $request)
    {
        Vendor::create($request->all());
        return redirect('/vendors/index');
    }
}