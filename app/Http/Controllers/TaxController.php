<?php

namespace App\Http\Controllers;

use App\Models\TaxSetting;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    public function index()
    {
        $taxes = TaxSetting::all();
        return view('admin.tax.index', compact('taxes'));
    }

    public function create()
    {
        return view('admin.tax.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tax_name' => 'required',
            'tax_percentage' => 'required|numeric'
        ]);

        TaxSetting::create($request->all());

        return redirect()->route('tax.index')->with('success', 'Tax Added Successfully');
    }
}