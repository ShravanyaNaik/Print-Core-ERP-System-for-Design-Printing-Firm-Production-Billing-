<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\TaxSetting;
use App\Models\InvoiceItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;
use App\Models\User;
use App\Notifications\ERPNotification;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    // Show all invoices
    public function index()
{
    $invoices = Invoice::paginate(10);

    // Paid
 $paidCount = Invoice::where('status', 'Paid')->count();
$paidAmount = Invoice::where('status', 'Paid')->sum('final_amount');

$pendingCount = Invoice::where('status', 'Pending')->count();
$pendingAmount = Invoice::where('status', 'Pending')->sum('balance');

$overdueCount = Invoice::where('status', 'Overdue')->count();

$totalRevenue = Invoice::sum('final_amount');
$totalOutstanding = Invoice::sum('balance');

return view('billing.index', compact(
    'invoices',
    'paidCount',
    'paidAmount',
    'pendingCount',
    'pendingAmount',
    'overdueCount',
    'totalRevenue',
    'totalOutstanding'
));
}

    // Show invoice form
    public function create($id = null)
{
    $order = null;
    $items = []; // ✅ IMPORTANT (default empty array)

    if ($id) {
        $order = Order::find($id);

        // If you don't have OrderItem table, create items manually
        if ($order) {
            $items = [
                (object)[
                    'description' => $order->service,
                    'quantity' => $order->quantity,
                    'unit_price' => $order->total_price / $order->quantity,
                    'amount' => $order->total_price
                ]
            ];
        }
    }

    $taxes = TaxSetting::all();

    $nextInvoiceNo = 'INV-' . str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT);

    return view('billing.create', compact('order', 'items', 'nextInvoiceNo'));
}
    // Store invoice
    public function store(Request $request)
{
    $tax = $request->total_amount * 0.18;
    $final = $request->total_amount + $tax;

    $invoice = Invoice::create([
        'order_id' => $request->order_id ,
        'customer_name' => $request->customer_name,
        'customer_email' => $request->customer_email,
        'due_date' => $request->due_date,
        'total_amount' => $request->total_amount,
        'tax' => $tax,
        'final_amount' => $final,
        'paid_amount' => $request->paid_amount,
        'balance' => $final - $request->paid_amount,
        'status' => ($final - $request->paid_amount) == 0
            ? 'Paid'
            : 'Pending'
    ]);

    // Generate PDF

$pdf = Pdf::loadView(
    'billing.exportpdf',
    compact('invoice')
);

// Create folder if not exists

if (!file_exists(storage_path('app/public/invoices'))) {

    mkdir(
        storage_path('app/public/invoices'),
        0777,
        true
    );
}

$pdfPath = storage_path(
    'app/public/invoices/invoice_'.$invoice->id.'.pdf'
);

$pdf->save($pdfPath);


// Send Email

if($invoice->customer_email){

    Mail::to('shravanyanaik@gmail.com')
        ->send(
            new InvoiceMail(
                $invoice,
                $pdfPath
            )
        );
}

foreach(User::all() as $user){

    $user->notify(
        new ERPNotification(
            "Invoice #{$invoice->id} generated and emailed to customer",
            "invoice"
        )
    );
}
    // SAVE PAYMENT RECORD
    if($request->paid_amount > 0){

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->paid_amount,
            'payment_method' => 'Cash',
            'payment_date' => now(),
            'note' => 'Invoice Payment',
        ]);

        // NOTIFICATION
        foreach(User::all() as $user){
            $user->notify(
                new ERPNotification(
                    "Payment received for Invoice #{$invoice->id}",
                    "payment"
                )
            );
        }
    }

    if ($request->items) {
        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount' => $item['discount'] ?? 0,
                'amount' => $item['amount'],
            ]);
        }
    }

    return redirect('/billing')->with('success','Invoice Generated');
}
    public function createFromOrder($order_id)
{
    $order = Order::findOrFail($order_id);

    $lastInvoice = Invoice::latest()->first();

if ($lastInvoice) {
    $number = intval(substr($lastInvoice->invoice_number, -4)) + 1;
    $nextInvoiceNo = 'INV-' . str_pad($number, 4, '0', STR_PAD_LEFT);
} else {
    $nextInvoiceNo = 'INV-0001';
}
return view('billing.create', compact('order', 'nextInvoiceNo'));}


    // 4. Show single invoice
    public function show($id)
{
    $invoice = Invoice::with(['items', 'payments'])->findOrFail($id);
    return view('billing.show', compact('invoice'));
}


    // 5. Edit invoice
    public function edit($id)
{
    $invoice = Invoice::findOrFail($id);
    return view('billing.edit', compact('invoice'));
}


public function update(Request $request, $id)
{
    $invoice = Invoice::findOrFail($id);

    $total = $request->total_amount;

    // 18% GST
    $tax = $total * 0.18;

    // Final amount after tax
    $final = $total + $tax;

    $paid = $request->paid_amount ?? 0;

    // Remaining balance
    $balance = $final - $paid;

    // Status logic
    if ($balance <= 0) {
        $status = 'Paid';
        $balance = 0;
    } elseif ($paid > 0) {
        $status = 'Partial';
    } else {
        $status = 'Pending';
    }

    $invoice->update([
        'customer_name' => $request->customer_name,
        'total_amount' => $total,
        'tax' => $tax,
        'final_amount' => $final,
        'paid_amount' => $paid,
        'balance' => $balance,
        'status' => $status,
    ]);

    return redirect()->route('billing.show', $id)
        ->with('success', 'Invoice updated successfully');
}

    // 7. Delete invoice
    public function destroy($id)
{
    $invoice = Invoice::findOrFail($id);

    // Delete related items
    InvoiceItem::where('invoice_id', $invoice->id)->delete();

    // Delete related payments
    Payment::where('invoice_id', $invoice->id)->delete();

    // Delete invoice
    $invoice->delete();

    return redirect('/billing')
        ->with('success', 'Invoice deleted successfully');
}

    // 8. Print invoice
    public function print($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('billing.print', compact('invoice'));
    }

    // 9. Share invoice
    public function share($id)
{
    $invoice = Invoice::findOrFail($id);
    return view('billing.share', compact('invoice'));
}

    // 10. Payment form
    public function paymentForm($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('billing.paymentrecords', compact('invoice'));
    }


public function exportPdf($id)
{
    $invoice = Invoice::with(['items', 'payments'])->findOrFail($id);

    $pdf = Pdf::loadView('billing.exportpdf', compact('invoice'));

    return $pdf->download('invoice_'.$invoice->id.'.pdf');
}

public function sendReminder($id)
{
    $invoice = Invoice::findOrFail($id);

    return back()->with(
        'success',
        'Payment reminder sent successfully to ' . $invoice->customer_email
    );
}

public function storePayment(Request $request, $id)
{
    $invoice = Invoice::findOrFail($id);

    $request->validate([
        'amount' => 'required|numeric|min:0.01',
        'payment_method' => 'required'
    ]);

    $invoice->paid_amount += $request->amount;

    // balance update
    $invoice->balance =
        $invoice->final_amount - $invoice->paid_amount;

    // status update
    if($invoice->balance <= 0){
        $invoice->status = 'Paid';
        $invoice->balance = 0;
    }
    else{
        $invoice->status = 'Partial';
    }

    $invoice->save();

    foreach(User::all() as $user){
    $user->notify(
        new ERPNotification(
            "Payment received for Invoice #{$invoice->id}",
            "payment"
        )
    );
}
    return redirect()
        ->route('billing.show', $invoice->id)
        ->with('success', 'Payment Recorded Successfully');
}

public function payNow($id, $method)
{
    $invoice = Invoice::findOrFail($id);

    // simulate successful payment

    $invoice->paid_amount = $invoice->final_amount;

    $invoice->balance = 0;

    $invoice->status = 'Paid';

    $invoice->save();

    // PAYMENT SUCCESS NOTIFICATION
foreach(User::all() as $user){
    $user->notify(
        new ERPNotification(
            "Full payment completed for Invoice #{$invoice->id}",
            "payment"
        )
    );
}
    return redirect()
        ->route('billing.show', $invoice->id)
        ->with('success', 'Payment completed successfully');
}

public function demoPayment($id)
{
    $invoice = Invoice::findOrFail($id);

    return back()->with(
        'success',
        'Demo Razorpay Payment Gateway Opened Successfully'
    );
}

public function paymentPage($id)
{
    $invoice = Invoice::findOrFail($id);

    return view('billing.payNow', compact('invoice'));
}
}


