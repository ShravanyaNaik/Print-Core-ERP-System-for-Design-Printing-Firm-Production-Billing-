<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Expense;

use Illuminate\Http\Request;

class AccountantController extends Controller
{
    public function dashboard()
{
    $totalInvoices = Invoice::count();
    $totalRevenue = Invoice::sum('final_amount');
    $totalPaid = Invoice::sum('paid_amount');
    $totalPending = Invoice::sum('balance');

    $totalExpenses = Expense::sum('amount');

    $netProfit = $totalPaid - $totalExpenses;

    return view('accountant.dashboard', compact(
        'totalInvoices','totalRevenue','totalPaid','totalPending','totalExpenses','netProfit'
    ));
}

public function reconciliation()
{
    $invoices = Invoice::with('payments')->get();

    return view('accountant.reconciliation', compact('invoices'));
}

public function expenses()
{
    $expenses = Expense::latest()->get();
    return view('accountant.expenses', compact('expenses'));
}

public function storeExpense(Request $request)
{
    $request->validate([
        'title' => 'required',
        'amount' => 'required|numeric',
        'date' => 'required',
        'category' => 'required',
    ]);

    Expense::create([
        'title' => $request->title,
        'amount' => $request->amount,
        'date' => $request->date,
        'category' => $request->category,
    ]);

    return redirect()->back()->with('success', 'Expense added successfully');
}

public function reports()
{
    $totalIncome = Invoice::sum('paid_amount');
    $totalExpenses = Expense::sum('amount');

    $profit = $totalIncome - $totalExpenses;

    return view('accountant.reports', compact('totalIncome','totalExpenses','profit'));
}


}
