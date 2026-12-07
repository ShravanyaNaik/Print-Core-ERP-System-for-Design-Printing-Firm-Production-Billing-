<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Billing;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class CustomerController extends Controller
{

    public function dashboard()
    {
        $orders = DB::table('orders')->get();

        $totalOrders = $orders->count();

        $completedOrders = $orders->where('status', 'Completed')->count();

        $pendingJobs = $orders->whereIn('status', [
            'Pending',
            'New',
            'In Design',
            'Production'
        ])->count();

        $pendingApprovals = DB::table('job_orders')
            ->where('status', 'Pending')
            ->count();

        $pendingAmount = DB::table('payments')
            ->where('status', 'Pending')
            ->sum('amount');

        $recentOrders = DB::table('orders')
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalOrders',
            'completedOrders',
            'pendingJobs',
            'pendingApprovals',
            'pendingAmount',
            'recentOrders'
        ));
    }

    public function jobStatus()
    {
        $jobs = Order::all();

        return view('customer.job-status', compact('jobs'));
    }

    public function paymentHistory()
    {
        $payments = Payment::latest()->get();

        return view('customer.payment-history', compact('payments'));
    }

    public function designApproval()
    {
        $designs = DB::table('orders')
            ->whereNotNull('artwork_file')
            ->where('status', '!=', 'Completed')
            ->get();

        return view('customer.design-approval', compact('designs'));
    }

    public function updateDesignApproval(Request $request, $id)
    {
        $order = DB::table('orders')->where('id', $id)->first();

        // Prevent updating completed orders
        if ($order->status == 'Completed') {
            return back()->with('error', 'Order already completed');
        }

        // APPROVED
        if ($request->status == 'Approved') {

            DB::table('orders')
                ->where('id', $id)
                ->update([

                    'status' => 'In Production',

                    'approval_comment' => $request->comments,

                    'design_approval' => 'Approved',

                ]);

            // NOTIFICATION
            DB::table('notifications')->insert([

                'id' => Str::uuid(),

                'type' => 'design',

                'notifiable_type' => 'App\Models\User',

                'notifiable_id' => 1,

                'data' => json_encode([

                    'title' => 'Design Approved',

                    'message' => 'Customer approved design for Order #'.$id,

                    'type' => 'approved',

                    'order_id' => $id

                ]),

                'read_at' => null,

                'created_at' => now(),

                'updated_at' => now(),

            ]);

        }

        // REJECTED
        else {

            DB::table('orders')
                ->where('id', $id)
                ->update([

                    'status' => 'Design Rejected',

                    'approval_comment' => $request->comments,

                    'design_approval' => 'Rejected',

                ]);

            // NOTIFICATION
            DB::table('notifications')->insert([

                'id' => Str::uuid(),

                'type' => 'design',

                'notifiable_type' => 'App\Models\User',

                'notifiable_id' => 1,

                'data' => json_encode([

                    'title' => 'Design Rejected',

                    'message' => 'Customer rejected design for Order #'.$id,

                    'type' => 'warning',

                    'order_id' => $id

                ]),

                'read_at' => null,

                'created_at' => now(),

                'updated_at' => now(),

            ]);
        }

        return back()->with('success', 'Design updated successfully');
    }

    public function submitApproval($id)
    {
        return back()->with('success', 'Approved Successfully');
    }


public function downloadInvoice()
{
    $invoices = Invoice::latest()->get();

    return view('customer.invoice', compact('invoices'));
}    

public function exportPdf($id)
{
    $invoice = Invoice::with('items')->findOrFail($id);

    $pdf = Pdf::loadView('billing.pdf', compact('billing'));

    return $pdf->download('invoice_'.$invoice->id.'.pdf');
}
public function store(Request $request)
    {
        $order = Order::create([

            'customer_name' => $request->customer_name,

            'service' => $request->service,

            'quantity' => $request->quantity,

            'total_price' => $request->total_price,

            'status' => 'Pending Sales Approval',

        ]);

        AuditLog::create([
    'user' => auth()->user()->name ?? 'Customer',
    'action' => 'Create',
    'module' => 'Orders',
    'description' => 'Customer created Order ID: ' . $order->id,
    'ip_address' => request()->ip(),
]);

        // NOTIFICATION
        DB::table('notifications')->insert([

            'id' => Str::uuid(),

            'type' => 'order',

            'notifiable_type' => 'App\Models\User',

            'notifiable_id' => 1,

            'data' => json_encode([

                'title' => 'New Customer Order',

                'message' => $request->customer_name .
                             ' placed a new order for ' .
                             $request->service,

                'type' => 'order',

                'order_id' => $order->id

            ]),

            'read_at' => null,

            'created_at' => now(),

            'updated_at' => now(),

        ]);

        return back()->with('success', 'Order placed successfully');
    }

    public function placeOrder(Request $request)
    {
        $orderId = DB::table('orders')->insertGetId([

            'customer_name' => $request->customer_name,

            'service' => $request->service,

            'quantity' => $request->quantity,

            'total_price' => $request->total_price,

            'status' => 'Quotation',

            'created_at' => now(),

            'updated_at' => now(),

        ]);

        

        // NOTIFICATION
        DB::table('notifications')->insert([

            'id' => Str::uuid(),

            'type' => 'order',

            'notifiable_type' => 'App\Models\User',

            'notifiable_id' => 1,

            'data' => json_encode([

                'title' => 'New Customer Order',

                'message' => $request->customer_name .
                             ' placed a new order for ' .
                             $request->service,

                'type' => 'order',

                'order_id' => $orderId

            ]),

            'read_at' => null,

            'created_at' => now(),

            'updated_at' => now(),

        ]);

        return back()->with('success', 'Order placed successfully');
    }

    public function createOrder()
    {
        return view('customer.place-order');
    }

    public function storeOrder(Request $request)
    {
        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => $request->customer_name,
            'service' => $request->service,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'status' => 'Quotation',
            'created_at' => now(),
            'updated_at' => now(),

        ]);

        // NOTIFICATION
        DB::table('notifications')->insert([
            'id' => Str::uuid(),
            'type' => 'order',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => 1,
            'data' => json_encode([
                'title' => 'New Customer Order',
                'message' => $request->customer_name .
                             ' placed a new order for ' .
                             $request->service,
                'type' => 'order',
                'order_id' => $orderId

            ]),

            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),

        ]);

        return back()->with('success', 'Order placed successfully');
    }

// Show Customer Registration Page
public function register()
{
    return view('/customer-register');
}

// Save Customer Registration
public function registerStore(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'Customer'
    ]);

    return redirect('/login')
        ->with('success', 'Registration Successful! Please Login.');
}
}