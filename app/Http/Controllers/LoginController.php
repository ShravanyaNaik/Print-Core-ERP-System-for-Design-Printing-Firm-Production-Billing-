<?php


namespace App\Http\Controllers;

use App\Models\JobOrder;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\Service;
use App\Models\Material;
use App\Models\TaxSetting;
use App\Models\AuditLog;
use App\Models\Purchase;
use App\Models\InventoryItem;
use App\Models\VendorPayment;
use DB;




class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

public function login(Request $req)
{
    $user = User::where('email', $req->email)->first();

    if(!$user){
        return back()->with('error','Email not found');
    }

    if(!Hash::check($req->password, $user->password)){
        return back()->with('error','Wrong password');
    }

    // ✅ STORE SESSION
    Session::put('user', $user->name);
    Session::put('role', $user->role);
    Session::put('email', $user->email);
    // ✅ REDIRECT BASED ON ROLE
    if($user->role == 'admin'){
        return redirect('/admin/dashboard');
    }
    elseif($user->role == 'sales'){
        return redirect('/sales/orders');
    }
    elseif($user->role == 'designer'){
        return redirect('/design/index');
    }
    elseif($user->role == 'production'){
        return redirect('/production/index');
    }
    elseif($user->role == 'accountant'){
        return redirect('/inventory/payments');
    }
 
    elseif($user->role == 'customer'){
        return redirect('/customer/dashboard');
   }
    return back()->with('error','Role not assigned');
}
    public function dashboard()
{
    $totalOrders = Order::count();

    $pendingJobs = Order::where('status', 'Confirmed')->count();

    $totalRevenue = Order::where('status', 'Completed')->sum('total_price');

    $inventoryItems = InventoryItem::count();
    $recentOrders = Order::latest()->take(2)->get();
    $recentPurchases = Purchase::latest()->take(2)->get();
    $recentItems = InventoryItem::latest()->take(1)->get();


    $recentOrders = Order::latest()->take(5)->get(); $lowStockItems = InventoryItem::whereColumn( 'current_stock','<=','minimum_stock' )->get();
    // ==========================
// REVENUE CHART (Monthly)
// ==========================
$revenueChart = Order::select(
    DB::raw("DATE(created_at) as day"),
    DB::raw("SUM(total_price) as total")
)
->where('status', 'Completed')
->groupBy("day")
->orderBy("day")
->get();

$revenueLabels = [];
$revenueData = [];

foreach ($revenueChart as $row) {

    $revenueLabels[] = date('d M', strtotime($row->day));

    $revenueData[] = $row->total;
}


// ==========================
// ORDER STATUS CHART
// ==========================

$statusData = Order::select(
        'status',
        DB::raw('count(*) as total')
    )
    ->groupBy('status')
    ->get();

$statusLabels = [];
$statusCounts = [];

foreach ($statusData as $row) {

    $statusLabels[] = $row->status;

    $statusCounts[] = $row->total;
}

// ==========================
// WEEKLY ORDERS CHART
// ==========================
$weekLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];

$weekData = [];

for ($i = 0; $i < 7; $i++) {

    $day = now()->startOfWeek()->addDays($i);

    $count = Order::whereDate('created_at', $day)->count();

    $weekData[] = $count;
}


// ==========================
// JOB PIPELINE CHART
// ==========================
$pipelineStatuses = [
    'Quotation',
    'Confirmed',
    'In Design',
    'In Production',
    'Completed'
];

$pipelineLabels = [];
$pipelineCounts = [];

foreach ($pipelineStatuses as $status) {

    $pipelineLabels[] = $status;

    $pipelineCounts[] = Order::where('status', $status)->count();
}


// ==========================
// TOP SERVICES CHART
// ==========================
$services = Service::take(5)->get();

$serviceLabels = [];
$serviceCounts = [];

foreach ($services as $service) {

    $serviceLabels[] = $service->name;

    // temporary random/demo count
    $serviceCounts[] = rand(1,10);
}

    return view('admin.dashboard', compact(
        'totalOrders',
        'pendingJobs',
        'totalRevenue',
        'inventoryItems',
        'recentOrders',
        'recentPurchases',
        'recentItems',
        'recentOrders',
        'lowStockItems',
        'revenueLabels',
    'revenueData',

    'statusLabels',
    'statusCounts',

    'weekLabels',
    'weekData',

    'pipelineLabels',
    'pipelineCounts',

    'serviceLabels',
    'serviceCounts',
        
    ));

}

    public function users(){
        $users=User::all();
        return view('admin.users',compact('users'));
    }


    public function edit($id)
{
    $user = User::findOrFail($id);
    return view('users.edit', compact('user'));
}

public function update(Request $request, $id)
{
    User::where('id', $id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role
    ]);

    return redirect('/users')->with('success', 'User updated');
}

public function delete($id)
{
    User::where('id', $id)->delete();
    return back()->with('success', 'User deleted');
}

    
    public function services()
{
    $services = Service::all();

    return view('admin.services', compact('services'));
}
    
public function notifications()
{
    $user = User::where('name', Session::get('user'))->first();

    $notifications = $user->notifications()
        ->latest()
        ->get();

    return view('admin.notifications', compact('notifications'));
}

public function updatePrice(Request $request, $id)
{
    $request->validate([
        'price' => 'required|numeric'
    ]);

    $service = Service::findOrFail($id);

    $service->price = $request->price;

    $service->save();

    return redirect()->back()->with('success', 'Price updated successfully');
}
    public function materials()
{
    $materials = InventoryItem::all();

    return view('admin.materials', compact('materials'));
}
public function create()
    {
        return view('admin.material_create');
    }

    // 📌 Store new material
    public function store(Request $request)
    {
        InventoryItem::create([
            'name' => $request->name,
            'category' => $request->category,
            'unit' => $request->unit,
            'current_stock' => $request->current_stock,
            'minimum_stock' => $request->minimum_stock,
        ]);

        return redirect('/admin/materials')
            ->with('success', 'Material Added Successfully');
    }

    // 📌 Show edit page
    public function edit1($id)
    {
        $material = InventoryItem::findOrFail($id);
        return view('admin.material_edit', compact('material'));
    }

    // 📌 Update material
    public function update1(Request $request, $id)
    {
        $material = InventoryItem::findOrFail($id);

        $material->update([
            'name' => $request->name,
            'category' => $request->category,
            'unit' => $request->unit,
            'current_stock' => $request->current_stock,
            'minimum_stock' => $request->minimum_stock,
        ]);

        return redirect('/admin/materials')
            ->with('success', 'Material Updated Successfully');
    }

    // 📌 Delete material
    public function delete1($id)
    {
        InventoryItem::destroy($id);

        return back()->with('success', 'Material Deleted');
    }



public function tax(){
        $taxes=TaxSetting::all();
        return view('admin.tax',compact('taxes'));
}

public function reports(){
        $orders=Order::all();
        return view('admin.reports',compact('orders'));
}

public function auditLogs(){
        $logs=AuditLog::all();
        return view('admin.audit',compact('logs'));
}


    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}


