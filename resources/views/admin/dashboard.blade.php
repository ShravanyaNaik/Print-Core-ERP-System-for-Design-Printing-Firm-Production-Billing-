@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.dash-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 60px;
    height: 100%;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);
}

/* ── TOPBAR ── */
.topbar { margin-bottom: 28px; margin-top: 5%; }
.topbar-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; color: #1a1d23; letter-spacing: -0.3px; }
.topbar-sub   { font-size: 13px; color: #7c8394; margin-top: 2px; }
.topbar-date  { font-size: 12px; color: #7c8394; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 7px 14px; display: inline-block; }

/* ── STAT CARDS ── */
.stat-card {
    border-radius: 16px; padding: 22px 20px 18px;
    position: relative; overflow: hidden; cursor: pointer;
    margin-bottom: 16px;
    -webkit-transition: -webkit-transform 0.25s, -webkit-box-shadow 0.25s; transition: transform 0.25s, box-shadow 0.25s;
}
.stat-card:hover { -webkit-transform: translateY(-5px) scale(1.015); transform: translateY(-5px) scale(1.015); }
.stat-card::before { content:''; position:absolute; top:-30px; right:-30px; width:100px; height:100px; border-radius:50%; opacity:0.12; background:#fff; }
.sc-blue  { background:-webkit-linear-gradient(320deg,#2563eb,#1d4ed8); background:linear-gradient(140deg,#2563eb,#1d4ed8); -webkit-box-shadow:0 8px 24px rgba(37,99,235,.30); box-shadow:0 8px 24px rgba(37,99,235,.30); }
.sc-amber { background:-webkit-linear-gradient(320deg,#f59e0b,#d97706); background:linear-gradient(140deg,#f59e0b,#d97706); -webkit-box-shadow:0 8px 24px rgba(245,158,11,.30); box-shadow:0 8px 24px rgba(245,158,11,.30); }
.sc-green { background:-webkit-linear-gradient(320deg,#10b981,#059669); background:linear-gradient(140deg,#10b981,#059669); -webkit-box-shadow:0 8px 24px rgba(16,185,129,.30); box-shadow:0 8px 24px rgba(16,185,129,.30); }
.sc-red   { background:-webkit-linear-gradient(320deg,#ef4444,#dc2626); background:linear-gradient(140deg,#ef4444,#dc2626); -webkit-box-shadow:0 8px 24px rgba(239,68,68,.30); box-shadow:0 8px 24px rgba(239,68,68,.30); }
.stat-icon  { width:38px; height:38px; background:rgba(255,255,255,.18); border-radius:10px; display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; -webkit-box-pack:center; -ms-flex-pack:center; justify-content:center; font-size:17px; margin-bottom:16px; }
.stat-val   { font-family:'Syne',sans-serif; font-size:32px; font-weight:700; color:#fff; line-height:1; margin-bottom:5px; letter-spacing:-.5px; }
.stat-label { font-size:12.5px; color:rgba(255,255,255,.78); font-weight:400; letter-spacing:.2px; }
.stat-badge { position:absolute; top:16px; right:16px; font-size:10.5px; font-weight:700; padding:4px 10px; border-radius:20px; letter-spacing:.3px; border:1px solid rgba(255,255,255,.35); }
.sc-blue  .stat-badge{background:#1d4ed8;color:#bfdbfe;}
.sc-amber .stat-badge{background:#b45309;color:#fde68a;}
.sc-green .stat-badge{background:#047857;color:#a7f3d0;}
.sc-red   .stat-badge{background:#b91c1c;color:#fecaca;}

/* ── CHART CARD ── */
.chart-card { background:#fff; border:1px solid #e9ebef; border-radius:16px; overflow:hidden; -webkit-box-shadow:0 1px 6px rgba(0,0,0,.04); box-shadow:0 1px 6px rgba(0,0,0,.04); margin-bottom:16px; }
.chart-card-header { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; -webkit-box-pack:justify; -ms-flex-pack:justify; justify-content:space-between; padding:14px 20px 12px; border-bottom:1px solid #f0f2f5; }
.cch-left { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:10px; }
.cch-dot  { width:8px; height:8px; border-radius:50%; display:inline-block; }
.cch-title { font-family:'Syne',sans-serif; font-size:13.5px; font-weight:600; color:#1a1d23; }
.cch-sub   { font-size:11.5px; color:#9ca3af; margin-top:1px; }
.cch-badge { font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; background:#f0fdf4; color:#059669; border:1px solid #bbf7d0; }
.chart-body { padding:16px 20px 18px; }

/* ── PANELS ── */
.panel-custom { background:#fff; border:1px solid #e9ebef; border-radius:16px; overflow:hidden; margin-bottom:16px; }
.panel-head { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:10px; padding:15px 18px; border-bottom:1px solid #f0f2f5; }
.ph-dot  { width:8px; height:8px; border-radius:50%; display:inline-block; }
.ph-title { font-family:'Syne',sans-serif; font-size:13.5px; font-weight:600; color:#1a1d23; letter-spacing:-.1px; }
.ph-count { margin-left:auto; font-size:11px; color:#7c8394; background:#f4f5f7; padding:2px 8px; border-radius:20px; }

/* ── ACTIVITY LIST ── */
.activity-list { list-style:none; padding:6px 0; margin:0; }
.activity-list li { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:10px; padding:9px 18px; font-size:13px; color:#374151; border-bottom:1px solid #f9fafb; -webkit-transition:background 0.15s; transition:background 0.15s; }
.activity-list li:last-child { border-bottom:none; }
.activity-list li:hover { background:#fafafa; }
.a-avatar { width:30px; height:30px; border-radius:8px; display:-webkit-inline-box; display:-ms-inline-flexbox; display:inline-flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; -webkit-box-pack:center; -ms-flex-pack:center; justify-content:center; font-size:12px; }
.a-text { -webkit-box-flex:1; -ms-flex:1; flex:1; line-height:1.4; }
.a-text strong { font-weight:500; color:#1a1d23; }
.a-time { font-size:11px; color:#9ca3af; white-space:nowrap; }

/* ── ORDERS TABLE ── */
.orders-table { width:100%; border-collapse:collapse; font-size:12.5px; margin-bottom:0; }
.orders-table thead tr { background:#f9fafb; }
.orders-table th { padding:9px 14px; text-align:left; font-size:10.5px; font-weight:600; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; border-bottom:1px solid #f0f2f5 !important; border-top:none !important; }
.orders-table td { padding:11px 14px; border-bottom:1px solid #f9fafb !important; border-top:none !important; color:#374151; vertical-align:middle !important; }
.orders-table tr:last-child td { border-bottom:none !important; }
.orders-table tbody tr:hover td { background:#fafbff; }

/* STATUS PILLS */
.status-pill { display:-webkit-inline-box; display:-ms-inline-flexbox; display:inline-flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:5px; padding:4px 11px; border-radius:20px; font-size:11px; font-weight:600; letter-spacing:.2px; border:1px solid transparent; }
.status-pill::before { content:''; width:5px; height:5px; border-radius:50%; display:inline-block; margin-right:3px; }
.pill-pending    { background:#fff3e0; color:#bf360c; border-color:#ffb74d; }
.pill-pending::before    { background:#fb8c00; }
.pill-completed  { background:#e8f5e9; color:#1b5e20; border-color:#66bb6a; }
.pill-completed::before  { background:#43a047; }
.pill-processing { background:#e3f2fd; color:#0d47a1; border-color:#42a5f5; }
.pill-processing::before { background:#1e88e5; }
.pill-cancelled  { background:#fce4ec; color:#880e4f; border-color:#f48fb1; }
.pill-cancelled::before  { background:#e91e63; }
.pill-default    { background:#f1f5f9; color:#334155; border-color:#94a3b8; }
.pill-default::before    { background:#64748b; }

/* ── LOW STOCK ── */
.stock-table { width:100%; border-collapse:collapse; font-size:12.5px; margin-bottom:0; }
.stock-table thead tr { background:#f9fafb; }
.stock-table th { padding:9px 16px; text-align:left; font-size:10.5px; font-weight:600; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; border-bottom:1px solid #f0f2f5 !important; border-top:none !important; }
.stock-table td { padding:12px 16px; border-bottom:1px solid #f9fafb !important; border-top:none !important; color:#374151; vertical-align:middle !important; }
.stock-table tr:last-child td { border-bottom:none !important; }
.stock-table tbody tr:hover td { background:#fffbfa; }
.progress-wrap  { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:10px; }
.progress-bar-custom   { -webkit-box-flex:1; -ms-flex:1; flex:1; height:6px; background:#f0f2f5; border-radius:99px; overflow:hidden; }
.progress-fill  { height:100%; border-radius:99px; -webkit-transition:width .6s ease; transition:width .6s ease; }
.progress-label { font-size:11px; color:#9ca3af; min-width:30px; text-align:right; }
.alert-strip    { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:10px; background:#fff5f5; border:1px solid #fecaca; border-radius:10px; padding:10px 16px; margin-bottom:14px; font-size:12.5px; color:#991b1b; }
.alert-strip-icon { width:28px; height:28px; background:#fee2e2; border-radius:8px; display:-webkit-inline-box; display:-ms-inline-flexbox; display:inline-flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; -webkit-box-pack:center; -ms-flex-pack:center; justify-content:center; font-size:13px; }
.empty-msg { display:-webkit-box; display:-ms-flexbox; display:flex; -webkit-box-align:center; -ms-flex-align:center; align-items:center; gap:8px; font-size:13px; color:#059669; padding:4px 0; }

/* ── ANIMATIONS ── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp   { from { opacity:0; -webkit-transform:translateY(18px); transform:translateY(18px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar        { -webkit-animation: fadeDown 0.5s ease both;        animation: fadeDown 0.5s ease both; }
.stat-card     { -webkit-animation: fadeUp 0.55s ease both;          animation: fadeUp 0.55s ease both; }
.stat-card:nth-child(1) { -webkit-animation-delay:.05s; animation-delay:.05s; }
.stat-card:nth-child(2) { -webkit-animation-delay:.10s; animation-delay:.10s; }
.stat-card:nth-child(3) { -webkit-animation-delay:.15s; animation-delay:.15s; }
.stat-card:nth-child(4) { -webkit-animation-delay:.20s; animation-delay:.20s; }
.charts-main   { -webkit-animation: fadeUp 0.6s ease 0.22s both;    animation: fadeUp 0.6s ease 0.22s both; }
.charts-mini   { -webkit-animation: fadeUp 0.6s ease 0.28s both;    animation: fadeUp 0.6s ease 0.28s both; }
.row-panels    { -webkit-animation: fadeUp 0.6s ease 0.34s both;    animation: fadeUp 0.6s ease 0.34s both; }
.low-stock-wrap{ -webkit-animation: fadeUp 0.6s ease 0.40s both;    animation: fadeUp 0.6s ease 0.40s both; }
</style>

{{-- Chart.js CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<div class="dash-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="row">
            <div class="col-xs-8 col-sm-9">
                <div class="topbar-title">Dashboard</div>
                <div class="topbar-sub">Welcome back! Here's what's happening today.</div>
            </div>
            <div class="col-xs-4 col-sm-3 text-right">
                <span class="topbar-date">{{ now()->format('D, d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="row">
        <div class="col-xs-6 col-sm-6 col-md-3">
            <div class="stat-card sc-blue">
                <div class="stat-badge">&#8593; 12%</div>
                <div class="stat-icon">📦</div>
                <div class="stat-val">{{ $totalOrders }}</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3">
            <div class="stat-card sc-amber">
                <div class="stat-badge">Active</div>
                <div class="stat-icon">⏳</div>
                <div class="stat-val">{{ $pendingJobs }}</div>
                <div class="stat-label">Pending Jobs</div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3">
            <div class="stat-card sc-green">
                <div class="stat-badge">&#8593; 8%</div>
                <div class="stat-icon">💰</div>
                <div class="stat-val">{{ $totalRevenue }}</div>
                <div class="stat-label">Revenue</div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3">
            <div class="stat-card sc-red">
                <div class="stat-badge">Live</div>
                <div class="stat-icon">🗄️</div>
                <div class="stat-val">{{ $inventoryItems }}</div>
                <div class="stat-label">Inventory Items</div>
            </div>
        </div>
    </div>
<br><br>
    {{-- MAIN CHARTS ROW --}}
    <div class="row charts-main">
        <div class="col-xs-12 col-md-8">
            <div class="chart-card">
                <div class="chart-card-header">
                    <div class="cch-left">
                        <span class="cch-dot" style="background:#2563eb;"></span>
                        <div>
                            <div class="cch-title">Revenue Overview</div>
                            <div class="cch-sub">Monthly revenue — last 6 months</div>
                        </div>
                    </div>
                    <span class="cch-badge">↑ 8% vs last month</span>
                </div>
                <div class="chart-body">
                    <div style="position:relative; height:230px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-4">
            <div class="chart-card">
                <div class="chart-card-header">
                    <div class="cch-left">
                        <span class="cch-dot" style="background:#10b981;"></span>
                        <div>
                            <div class="cch-title">Order Status</div>
                            <div class="cch-sub">Current breakdown</div>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <div style="position:relative; height:160px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                    <div id="statusLegend" style="margin-top:14px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- MINI CHARTS ROW --}}
    <div class="row charts-mini">
        <div class="col-xs-12 col-sm-4">
            <div class="chart-card">
                <div class="chart-card-header">
                    <div class="cch-left">
                        <span class="cch-dot" style="background:#6366f1;"></span>
                        <div>
                            <div class="cch-title">Orders This Week</div>
                            <div class="cch-sub">Daily count</div>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <div style="height:130px;"><canvas id="weekOrdersChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-4">
            <div class="chart-card">
                <div class="chart-card-header">
                    <div class="cch-left">
                        <span class="cch-dot" style="background:#f59e0b;"></span>
                        <div>
                            <div class="cch-title">Job Pipeline</div>
                            <div class="cch-sub">Jobs by ERP stage</div>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <div style="height:130px;"><canvas id="pipelineChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-4">
            <div class="chart-card">
                <div class="chart-card-header">
                    <div class="cch-left">
                        <span class="cch-dot" style="background:#ec4899;"></span>
                        <div>
                            <div class="cch-title">Top Services</div>
                            <div class="cch-sub">Orders by type</div>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <div style="height:130px;"><canvas id="servicesChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- TWO COLUMN PANELS --}}
    <div class="row row-panels">
        <div class="col-xs-12 col-md-6">
            <div class="panel-custom">
                <div class="panel-head">
                    <span class="ph-dot" style="background:#2563eb;"></span>
                    <span class="ph-title">Recent Activity</span>
                    <span class="ph-count">{{ $recentOrders->count() + $recentPurchases->count() + $recentItems->count() }} events</span>
                </div>
                <ul class="activity-list">
                    @foreach($recentOrders as $order)
                    <li>
                        <div class="a-avatar" style="background:#dbeafe;color:#1d4ed8;font-size:14px;border:1.5px solid #bfdbfe;">📦</div>
                        <div class="a-text">
                            Order <strong>#{{ $order->id }}</strong> created
                            <span style="display:inline-block;margin-left:6px;font-size:10px;font-weight:600;padding:2px 7px;border-radius:20px;background:#dbeafe;color:#1d4ed8;border:1px solid #bfdbfe;vertical-align:middle;">New</span>
                        </div>
                        <span class="a-time">{{ $order->created_at->diffForHumans() }}</span>
                    </li>
                    @endforeach
                    @foreach($recentPurchases as $purchase)
                    <li>
                        <div class="a-avatar" style="background:#dcfce7;color:#15803d;font-size:14px;border:1.5px solid #bbf7d0;">🛒</div>
                        <div class="a-text">
                            Stock purchased
                            <span style="display:inline-block;margin-left:6px;font-size:10px;font-weight:600;padding:2px 7px;border-radius:20px;background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;vertical-align:middle;">Purchase</span>
                        </div>
                        <span class="a-time">{{ $purchase->created_at->diffForHumans() }}</span>
                    </li>
                    @endforeach
                    @foreach($recentItems as $item)
                    <li>
                        <div class="a-avatar" style="background:#ede9fe;color:#6d28d9;font-size:14px;border:1.5px solid #ddd6fe;">📂</div>
                        <div class="a-text">
                            Item <strong>{{ $item->name }}</strong> added
                            <span style="display:inline-block;margin-left:6px;font-size:10px;font-weight:600;padding:2px 7px;border-radius:20px;background:#ede9fe;color:#6d28d9;border:1px solid #ddd6fe;vertical-align:middle;">Inventory</span>
                        </div>
                        <span class="a-time">{{ $item->created_at->diffForHumans() }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-xs-12 col-md-6">
            <div class="panel-custom">
                <div class="panel-head">
                    <span class="ph-dot" style="background:#10b981;"></span>
                    <span class="ph-title">Recent Orders</span>
                    <span class="ph-count">{{ $recentOrders->count() }} orders</span>
                </div>
                <div class="table-responsive">
                    <table class="orders-table">
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td style="font-weight:500;color:#1a1d23;">#{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>
                                    @php
                                        $pc = match($order->status) {
                                            'Pending'     => 'pill-pending',
                                            'Completed'   => 'pill-completed',
                                            'Confirmed','In Production','Processing' => 'pill-processing',
                                            'Cancelled'   => 'pill-cancelled',
                                            default       => 'pill-default',
                                        };
                                    @endphp
                                    <span class="status-pill {{ $pc }}">{{ $order->status }}</span>
                                </td>
                                <td style="color:#9ca3af;">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- LOW STOCK ALERT --}}
    <div class="row low-stock-wrap">
        <div class="col-xs-12">
            <div class="panel-custom">
                <div class="panel-head">
                    <span class="ph-dot" style="background:#ef4444;"></span>
                    <span class="ph-title">Low Stock Alert</span>
                    @if($lowStockItems->count() > 0)
                        <span class="ph-count" style="background:#fff1f2;color:#be123c;">{{ $lowStockItems->count() }} items</span>
                    @endif
                </div>
                <div style="padding:14px 16px;">
                    @if($lowStockItems->count() > 0)
                        <div class="alert-strip">
                            <div class="alert-strip-icon">⚠️</div>
                            <span><strong>{{ $lowStockItems->count() }} item(s)</strong> are below minimum stock — consider restocking soon.</span>
                        </div>
                        <div class="table-responsive">
                            <table class="stock-table">
                                <thead>
                                    <tr><th>Item</th><th>Current</th><th>Minimum</th><th style="width:200px;">Level</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockItems as $item)
                                    @php
                                        $pct   = $item->minimum_stock > 0 ? min(100,round(($item->current_stock/$item->minimum_stock)*100)) : 0;
                                        $color = $pct < 30 ? '#ef4444' : ($pct < 60 ? '#f59e0b' : '#10b981');
                                    @endphp
                                    <tr>
                                        <td style="font-weight:500;color:#1a1d23;">{{ $item->name }}</td>
                                        <td style="color:#ef4444;font-weight:600;">{{ $item->current_stock }}</td>
                                        <td style="color:#9ca3af;">{{ $item->minimum_stock }}</td>
                                        <td>
                                            <div class="progress-wrap">
                                                <div class="progress-bar-custom">
                                                    <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $color }};"></div>
                                                </div>
                                                <span class="progress-label">{{ $pct }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-msg">✅ All items are sufficiently stocked. No action needed.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<script>
var revenueLabels = {!! json_encode($revenueLabels ?? ["Jan","Feb","Mar","Apr","May","Jun"]) !!};
var revenueData   = {!! json_encode($totalRevenue ?? [0,0,0,0,0,0]) !!};
var statusLabels = {!! json_encode($statusLabels) !!};
var statusCounts = {!! json_encode($statusCounts) !!};
var weekLabels    = {!! json_encode($weekLabels ?? ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"]) !!};
var weekData      = {!! json_encode($weekData ?? [0,0,0,0,0,0,0]) !!};
var pipelineLabels= {!! json_encode($pipelineLabels ?? ["New Request","Confirmed","In Design","Pending Approval","In Production"]) !!};
var pipelineCounts= {!! json_encode($pipelineCounts ?? [0,0,0,0,0]) !!};
var serviceLabels = {!! json_encode($serviceLabels ?? []) !!};
var serviceCounts = {!! json_encode($serviceCounts ?? []) !!};

Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.color       = '#9ca3af';

var tooltip = { backgroundColor:'#1a1d23', titleColor:'#f9fafb', bodyColor:'#9ca3af', padding:10, cornerRadius:8, displayColors:false };

// Revenue Line Chart
var revCtx  = document.getElementById('revenueChart').getContext('2d');
var revGrad = revCtx.createLinearGradient(0, 0, 0, 230);
revGrad.addColorStop(0, 'rgba(37,99,235,0.18)');
revGrad.addColorStop(1, 'rgba(37,99,235,0.00)');
new Chart(revCtx, { type:'line', data:{ labels:revenueLabels, datasets:[{ label:'Revenue (₹)', data:revenueData, borderColor:'#2563eb', backgroundColor:revGrad, borderWidth:2.5, pointBackgroundColor:'#2563eb', pointBorderColor:'#fff', pointBorderWidth:2, pointRadius:5, pointHoverRadius:7, tension:0.42, fill:true }]}, options:{ responsive:true, maintainAspectRatio:false, interaction:{mode:'index',intersect:false}, plugins:{ legend:{display:false}, tooltip:{...tooltip, callbacks:{label:function(c){ return ' ₹ '+c.parsed.y.toLocaleString('en-IN'); }}}}, scales:{ x:{grid:{display:false},border:{display:false},ticks:{font:{size:11}}}, y:{grid:{color:'#f0f2f5'},border:{display:false},ticks:{font:{size:11},callback:function(v){ return '₹'+(v>=1000?(v/1000).toFixed(0)+'k':v); }}}}}});

// Status Doughnut
var statusColors = ['#f59e0b','#2563eb','#a855f7','#10b981','#ef4444'];
var stCtx = document.getElementById('statusChart').getContext('2d');
new Chart(stCtx, { type:'doughnut', data:{ labels:statusLabels, datasets:[{ data:statusCounts, backgroundColor:statusColors, borderColor:'#fff', borderWidth:3, hoverOffset:6 }]}, options:{ responsive:true, maintainAspectRatio:false, cutout:'70%', plugins:{legend:{display:false},tooltip:{...tooltip,displayColors:true}}}});
var legendEl = document.getElementById('statusLegend');
var totalOrdersCount = statusCounts.reduce(function(a,b){return a+b;},0);
statusLabels.forEach(function(lbl, i) {
    var pct = totalOrdersCount > 0 ? Math.round((statusCounts[i]/totalOrdersCount)*100) : 0;
    legendEl.innerHTML += '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:7px;"><div style="display:flex;align-items:center;gap:7px;"><span style="width:10px;height:10px;border-radius:3px;background:'+statusColors[i]+';display:inline-block;"></span><span style="font-size:12px;color:#374151;">'+lbl+'</span></div><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:12.5px;font-weight:700;color:#1a1d23;">'+statusCounts[i]+'</span><span style="font-size:11px;color:#9ca3af;min-width:28px;text-align:right;">'+pct+'%</span></div></div>';
});

// Orders This Week Bar
var todayIdx = (new Date().getDay() + 6) % 7;
var wkCtx = document.getElementById('weekOrdersChart').getContext('2d');
new Chart(wkCtx, { type:'bar', data:{ labels:weekLabels, datasets:[{ label:'Orders', data:weekData, backgroundColor:weekData.map(function(_,i){ return i===todayIdx?'#6366f1':'#e0e7ff'; }), borderRadius:6, borderSkipped:false }]}, options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false},tooltip:tooltip}, scales:{ x:{grid:{display:false},border:{display:false},ticks:{font:{size:10}}}, y:{grid:{color:'#f0f2f5'},border:{display:false},ticks:{font:{size:10},precision:0}}}}});

// Pipeline Horizontal Bar
var pipeCtx = document.getElementById('pipelineChart').getContext('2d');
new Chart(pipeCtx, { type:'bar', data:{ labels:pipelineLabels, datasets:[{ label:'Jobs', data:pipelineCounts, backgroundColor:['#fde68a','#bfdbfe','#e9d5ff','#fecdd3','#a7f3d0'], borderColor:['#f59e0b','#2563eb','#a855f7','#f43f5e','#10b981'], borderWidth:1.5, borderRadius:5, borderSkipped:false }]}, options:{ indexAxis:'y', responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false},tooltip:tooltip}, scales:{ x:{grid:{color:'#f0f2f5'},border:{display:false},ticks:{font:{size:10},precision:0}}, y:{grid:{display:false},border:{display:false},ticks:{font:{size:10}}}}}});

// Top Services Polar Area
var svcCtx = document.getElementById('servicesChart').getContext('2d');
new Chart(svcCtx, { type:'polarArea', data:{ labels:serviceLabels, datasets:[{ data:serviceCounts, backgroundColor:['rgba(236,72,153,0.65)','rgba(99,102,241,0.65)','rgba(245,158,11,0.65)','rgba(16,185,129,0.65)','rgba(239,68,68,0.65)'], borderColor:'#fff', borderWidth:2 }]}, options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{position:'right',labels:{font:{size:10},boxWidth:10,padding:8}}, tooltip:tooltip}, scales:{r:{grid:{color:'#f0f2f5'},ticks:{display:false}}}}});
</script>

@endsection