<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\ArtworkVersion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Notifications\ERPNotification;

class DesignController extends Controller
{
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

    return view('design.index', compact('orders'));
}

public function dashboard()
{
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

    $monthlyJobs = Order::select(
        DB::raw('DAY(created_at) as day'),
        DB::raw('COUNT(*) as total')
    )
    ->whereMonth('created_at', Carbon::now()->month)
    ->whereYear('created_at', Carbon::now()->year)
    ->groupBy('day')
    ->orderBy('day')
    ->get();
    
    return view('design.dashboard', compact(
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
        'monthlyJobs'
    ));
}
public function orders(Request $request)
{
    $query = Order::query();

    if ($request->search) {
        $query->where('customer_name', 'like', '%' . $request->search . '%');
    }

    if ($request->status) {
        $query->where('status', 'like', '%' . $request->status . '%');
    }

    $orders = $query->paginate(5);

    return view('design.orders', compact('orders'));
}

    public function uploadArtwork(Request $request, $id)
{
    $request->validate([
        'artwork' => 'required|file|mimes:jpg,png,pdf'
    ]);

    $file = $request->file('artwork')->store('artworks', 'public');

    $version = ArtworkVersion::where('order_id', $id)->count() + 1;

    ArtworkVersion::create([
        'order_id'  => $id,
        'file_path' => $file,
        'version_no'=> $version
    ]);

    Order::where('id', $id)->update([
        'artwork_file' => $file
    ]);

    $order = Order::find($id);

foreach(User::all() as $user){

    $user->notify(

        new ERPNotification(
            "Artwork uploaded for Order #{$order->id}",
            "design"
        )

    );
}
    return back()->with('success', 'Artwork version '.$version.' uploaded');
}


public function assignDesigner(Request $request, $id)
{
    Order::where('id', $id)->update([
        'designer_name' => $request->designer_name,
        'status' => 'In Design'
    ]);

        $order = Order::find($id);

    
    foreach(User::all() as $user){

        $user->notify(

            new ERPNotification(
                "Design assigned to {$request->designer_name} for Order #{$order->id}",
                "design"
            )

        );
    }
    return back();
}

public function approveDesign($id)
{
    Order::where('id', $id)->update([
        'design_approval' => 'Approved',
        'status'          => 'In Production',
        'reject_reason'   => null   // clear old comment
    ]);

        $order = Order::find($id);

    foreach(User::all() as $user){

        $user->notify(

            new ERPNotification(
                "Design approved for Order #{$order->id}",
                "approved"
            )

        );
    }
    
    return back();
}

public function reject(Request $request, $id)
{
    Order::where('id', $id)->update([
        'design_approval' => 'Rejected',
        'reject_reason'   => $request->comment,
        'status'          => 'Rejected'
    ]);

        $order = Order::find($id);

    foreach(User::all() as $user){

        $user->notify(

            new ERPNotification(
                "Design rejected for Order #{$order->id}",
                "warning"
            )

        );
    }
    return back()->with('success', 'Design Rejected Successfully');
}

public function updateDesignTime(Request $request, $id)
{
    Order::where('id', $id)->update([
        'design_time_hours' => $request->design_time_hours
    ]);

    return back();
}



}
