<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use App\Models\InventoryItem;
use App\Models\User;
use App\Notifications\ERPNotification;
class SalesOrderController extends Controller
{
    public function create()
    {
        return view('sales.create');
    }


    public function dashboard()
{
    $totalOrders = Order::count();

    $pendingJobs = Order::where('status', 'Confirmed')->count();

    $totalRevenue = Order::where('status', 'Completed')->sum('total_price');
    $InProduction = Order::where('status', 'In Production')->count();

    $countQuotation = Order::where('status', 'Quotation')->count();

    $countConfirmed = Order::where('status', 'Confirmed')->count();

    $countProduction = Order::where('status', 'In Production')->count();

    $countCompleted = Order::where('status', 'Completed')->count();

    $countCancelled = Order::where('status', 'Cancelled')->count();

    $recentOrders = Order::latest()->take(5)->get(); 
    $lowStockItems = InventoryItem::whereColumn( 'current_stock','<=','minimum_stock' )->get();

    $monthly = \App\Models\Invoice::selectRaw("
    DATE_FORMAT(created_at,'%b') as month,
    SUM(final_amount) as total")
    ->groupBy('month')
    ->orderByRaw('MIN(created_at)')
    ->get();

    $newOrders = Order::where(
        'is_seen',
        false
    )->count();

    return view('sales.dashboard', compact(
        'totalOrders',
        'pendingJobs',
        'totalRevenue',
        'InProduction',
        'recentOrders',
    'countQuotation',
    'countConfirmed',
    'countProduction',
    'countCompleted',
    'countCancelled',
    'monthly',
    'newOrders'
    ));
}
    public function store(Request $request)
{
    // ✅ STORE IN VARIABLE
    $order = Order::create([
        'customer_name' => $request->customer_name,
        'service'       => $request->service,
        'quantity'      => $request->quantity,
        'total_price'   => $request->total_price,
        'delivery_date' => $request->delivery_date,
        'status'        => 'Quotation'
    ]);

    foreach(User::all() as $user){

        $user->notify(

            new ERPNotification(
                "New order #{$order->id} placed by {$order->customer_name}",
                "order"
            )

        );
    }
    // ✅ NOW $order->id WILL WORK
    AuditLog::create([
        'user' => auth()->check()? auth()->user()->name: $order->customer_name,        
        'action' => 'Create',
        'module' => 'Sales',
        'description' => 'Created Quotation ID: ' . $order->id,
        'ip_address' => $request->ip()
    ]);

    return redirect('/sales/orders');
}

    public function index(Request $request)
{
   
    $query = Order::query();

    if ($request->search) {
        $query->where('customer_name', 'like', '%' . $request->search . '%');
    }

    if ($request->status) {
        $query->where('status', 'like', '%' . $request->status . '%');
    }

    $orders = $query->paginate(5);

    
return view('sales.index', compact('orders'));
}

    public function confirm($id)
{
    $order = Order::findOrFail($id);

    // Update order status
    $order->status = 'Confirmed';
    $order->save();

    foreach(User::all() as $user){
    $user->notify(
        new ERPNotification(
            "Order #{$order->id} confirmed",
            "confirmed"
        )
    );
}
    // Remove notification after confirmation
    DB::table('notifications')
    ->where('data', 'like', '%"order_id":'.$id.'%')
    ->update([
        'read_at' => now()
    ]);

    return redirect()->back()
        ->with('success', 'Order confirmed successfully');
}
    public function delivered($id)
    {
        Order::where('id', $id)->update(['status' => 'Delivered']);
        AuditLog::create([
        'user' => auth()->user()->name ?? 'Admin',
        'action' => 'Update',
        'module' => 'Sales',
        'description' => 'Order Delivered ID: ' . $id,
        'ip_address' => request()->ip()
    ]);

    return back();
}

public function notification()
{
    $orders = Order::where('is_seen', false)
                    ->latest()
                    ->get();

    return view(
        'sales.notification',
        compact('orders')
    );
}
}
