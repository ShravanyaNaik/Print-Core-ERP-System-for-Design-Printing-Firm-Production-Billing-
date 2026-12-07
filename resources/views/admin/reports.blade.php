@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: #f4f5f7; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 48px; min-height: 100vh;
    background: #f4f5f7; color: #1a1d23;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
}

/* TOPBAR */
.topbar { margin-bottom: 24px; }
.page-title {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700;
    color: #1a1d23; letter-spacing: -0.3px;
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: -webkit-linear-gradient(320deg, #2563eb, #1d4ed8);
    background: linear-gradient(140deg, #2563eb, #1d4ed8);
    border-radius: 10px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 16px;
    -webkit-box-shadow: 0 4px 12px rgba(37,99,235,0.30); box-shadow: 0 4px 12px rgba(37,99,235,0.30);
    vertical-align: middle;
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

/* SUMMARY CHIPS */
.summary-row { margin-bottom: 20px; }
.summary-chip {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 8px; padding: 8px 16px; border-radius: 12px;
    font-size: 12.5px; font-weight: 600; border: 1px solid transparent;
    margin-right: 8px; margin-bottom: 8px;
}
.chip-total     { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.chip-completed { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.chip-pending   { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }

/* SEARCH */
.search-bar { margin-bottom: 18px; }
.search-box { position: relative; max-width: 320px; }
.search-box svg {
    position: absolute; left: 11px; top: 50%;
    -webkit-transform: translateY(-50%); transform: translateY(-50%);
    color: #9ca3af; pointer-events: none;
}
.search-box input {
    width: 100%; padding: 9px 14px 9px 36px;
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    color: #1a1d23; background: #fff;
    border: 1px solid #e5e7eb; border-radius: 10px; outline: none;
    -webkit-box-shadow: none; box-shadow: none;
    -webkit-transition: border-color 0.2s; transition: border-color 0.2s;
}
.search-box input:focus { border-color: #2563eb; -webkit-box-shadow: 0 0 0 3px rgba(37,99,235,0.10); box-shadow: 0 0 0 3px rgba(37,99,235,0.10); }
.search-box input::-webkit-input-placeholder { color: #b0b7c3; }
.search-box input:-ms-input-placeholder { color: #b0b7c3; }
.search-box input::placeholder { color: #b0b7c3; }

/* PANEL */
.main-panel { background: #fff; border: 1px solid #e9ebef; border-radius: 16px; overflow: hidden; }
.panel-head {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px; padding: 15px 18px; border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.ph-title { font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 600; color: #1a1d23; }
.ph-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; }

/* TABLE */
.orders-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.orders-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.orders-table th {
    padding: 10px 18px; text-align: left;
    font-size: 10.5px; font-weight: 600; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.06em;
    border-bottom: 1px solid #f0f2f5 !important; border-top: none !important;
}
.orders-table td {
    padding: 14px 18px; border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    font-size: 13px; color: #374151; vertical-align: middle !important;
}
.orders-table tr:last-child td { border-bottom: none !important; }
.orders-table tbody tr:hover td { background: #fafbff; }

.id-badge {
    display: inline-block; font-size: 11.5px; font-weight: 600;
    color: #7c8394; background: #f4f5f7;
    padding: 3px 9px; border-radius: 20px; border: 1px solid #e9ebef;
}

.customer-cell {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 9px;
}
.customer-avatar {
    width: 32px; height: 32px; border-radius: 8px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 12px; font-weight: 700;
}

.service-tag {
    display: inline-block; padding: 3px 10px;
    background: #eff6ff; color: #1d4ed8;
    border: 1px solid #bfdbfe; border-radius: 20px;
    font-size: 11.5px; font-weight: 600;
}

.price-tag { font-weight: 700; color: #1a1d23; font-size: 13.5px; }
.price-tag span { font-size: 11px; color: #7c8394; font-weight: 400; margin-right: 2px; }

/* Status pills */
.status-pill {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px; padding: 4px 11px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700; border: 1px solid transparent;
}
.status-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; display: inline-block; margin-right: 3px; }
.s-completed { background:#f0fdf4; color:#15803d; border-color:#bbf7d0; }
.s-completed::before { background:#22c55e; }
.s-pending   { background:#fff7ed; color:#c2410c; border-color:#fed7aa; }
.s-pending::before   { background:#f97316; }
.s-default   { background:#f8fafc; color:#475569; border-color:#e2e8f0; }
.s-default::before   { background:#94a3b8; }

.empty-state { text-align:center; padding:60px 20px; font-size:14px; color:#9ca3af; }
.empty-icon { font-size:40px; margin-bottom:12px; opacity:0.4; }

/* ── ANIMATIONS ── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp   { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar      { -webkit-animation: fadeDown 0.5s ease both;       animation: fadeDown 0.5s ease both; }
.summary-row { -webkit-animation: fadeUp 0.5s ease 0.05s both;   animation: fadeUp 0.5s ease 0.05s both; }
.search-bar  { -webkit-animation: fadeUp 0.5s ease 0.08s both;   animation: fadeUp 0.5s ease 0.08s both; }
.main-panel  { -webkit-animation: fadeUp 0.55s ease 0.12s both;  animation: fadeUp 0.55s ease 0.12s both; }
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="row">
            <div class="col-xs-12">
                <div class="page-title">
                    <div class="title-icon">📋</div>
                    Orders Report
                </div>
                <div class="page-sub">Full overview of all customer orders</div>
            </div>
        </div>
    </div>

    {{-- Summary chips --}}
    <div class="summary-row">
        <span class="summary-chip chip-total">📦 {{ $orders->count() }} Total Orders</span>
        <span class="summary-chip chip-completed">✅ {{ $orders->where('status','Completed')->count() }} Completed</span>
        <span class="summary-chip chip-pending">⏳ {{ $orders->where('status','Confirmed')->count() }} Pending</span>
    </div>

    <div class="search-bar">
        <div class="search-box">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" id="searchOrder" placeholder="Search orders...">
        </div>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#2563eb;"></span>
            <span class="ph-title">Orders Overview</span>
            <span class="ph-count">{{ $orders->count() }} records</span>
        </div>

        <div class="table-responsive">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="orderTable">
                    @forelse($orders as $order)
                    @php
                        $avatarColors = [
                            ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
                            ['bg'=>'#dcfce7','color'=>'#15803d'],
                            ['bg'=>'#ede9fe','color'=>'#6d28d9'],
                            ['bg'=>'#fce7f3','color'=>'#9d174d'],
                            ['bg'=>'#fff7ed','color'=>'#c2410c'],
                            ['bg'=>'#ecfeff','color'=>'#0e7490'],
                        ];
                        $av = $avatarColors[$order->id % count($avatarColors)];
                        $initials = strtoupper(substr($order->customer_name, 0, 1));
                    @endphp
                    <tr>
                        <td><span class="id-badge">#{{ $order->id }}</span></td>
                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">
                                    {{ $initials }}
                                </div>
                                {{ $order->customer_name }}
                            </div>
                        </td>
                        <td><span class="service-tag">{{ $order->service }}</span></td>
                        <td>
                            <span class="price-tag"><span>₹</span>{{ number_format($order->total_price, 2) }}</span>
                        </td>
                        <td>
                            @if($order->status == 'Completed')
                                <span class="status-pill s-completed">Completed</span>
                            @elseif($order->status == 'Pending')
                                <span class="status-pill s-pending">Pending</span>
                            @else
                                <span class="status-pill s-default">{{ $order->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">📋</div>
                                <p>No orders found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.getElementById("searchOrder").addEventListener("keyup", function() {
    var value = this.value.toLowerCase();
    document.querySelectorAll("#orderTable tr").forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().indexOf(value) > -1 ? "" : "none";
    });
});
</script>

@endsection