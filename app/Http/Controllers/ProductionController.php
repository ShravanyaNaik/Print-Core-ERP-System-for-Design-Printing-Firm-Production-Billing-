<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOrder;
use App\Models\Design;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCompletedMail;
use App\Models\User;
use App\Notifications\ERPNotification;
class ProductionController extends Controller
{
    public function index()
    {
        $jobs = JobOrder::all();
        return view('production.index', compact('jobs'));
    }

    public function dashboard()
{
    $jobs = Order::latest()->get();
    $totalJobs = Order::count();

$countNew = Order::where('status', 'Quotation')->count();

$countAssigned = Order::where('status', 'Confirmed')->count();

$countRevision = Order::where('status', 'Revision')->count();

$countCompleted = Order::where('status', 'Completed')->count();
    
$countInDesign = Order::where('status', 'In Design')->count();

$approvedCount = Order::where('status', 'Approved')->count();

$rejectedCount = Order::where('status', 'Rejected')->count();

$designerStats = Order::select('designer_name')
    ->selectRaw('COUNT(*) as total')
    ->groupBy('designer_name')
    ->get();

    $artworkUploaded = Order::whereNotNull('artwork_file')
    ->count();

    $recentJobs = Order::latest()->take(10)->get();


    return view('production.dashboard', compact(
        'jobs',
        'totalJobs',
        'countNew',
        'countAssigned',
        'countRevision',
        'countCompleted',
        'countInDesign',
        'designerStats',
        'rejectedCount',
        'approvedCount',
        'artworkUploaded',
        'recentJobs',
    ));
}
    public function create()
    {
        
        return view('production.create');
    }

    public function store(Request $request)
    {
        
        JobOrder::create($request->all());
        return redirect('/production/index');

    }

   public function updateStatus(Request $request, $id)
{
    $job = JobOrder::findOrFail($id);

    // Update production status
    $job->status = $request->status;
    $job->remarks = $request->remarks;
    $job->save();

    // Update order status
    Order::where('id', $job->order_id)
        ->update(['status' => 'Completed']);


            $order = Order::find($id);

    foreach(User::all() as $user){
    $user->notify(
        new ERPNotification(
            "Production completed for order #{$order->id}",
            "completed"
        )
    );
}
    // Get order
    $order = Order::find($job->order_id);

    Mail::to('shravanyanaik@gmail.com')
    ->send(new OrderCompletedMail($order));
    
    // CHECK IF INVOICE ALREADY EXISTS
    $invoiceExists = Invoice::where('order_id', $order->id)->exists();

    // ONLY CREATE NOTIFICATION IF NO INVOICE EXISTS
    if(!$invoiceExists){

        DB::table('notifications')->insert([
            'module' => 'billing',
            'title' => 'Create Invoice',
            'message' => 'Invoice pending for Order #'.$order->id,
            'is_read' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return back();
}   
 public function reject($id)
    {
        $job = JobOrder::findOrFail($id);
        $job->status = 'Rejected';
        $job->save();

        return back();
    }

    public function rework($id)
    {
        $job = JobOrder::findOrFail($id);
        $job->status = 'Rework Required';
        $job->save();

        return back();
    }

    public function jobStatus()
    {
        $jobs = Order::all();

        return view('production.job-status', compact('jobs'));
    }
}

