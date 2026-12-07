@extends('layouts.app')
@section('content')

<style>

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 48px;
    min-height: 100vh;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);
}

/* ── TOPBAR ── */
.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    animation: fadeDown 0.5s ease both;
}
.page-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: linear-gradient(140deg, #7c3aed, #6d28d9);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(124,58,237,0.30);
}
.page-sub {
    font-size: 13px;
    color: #7c8394;
    margin-top: 4px;
    margin-left: 46px;
}

/* ── TABS ── */
.tab-row {
    display: flex;
    gap: 6px;
    margin-bottom: 20px;
    animation: fadeUp 0.5s ease 0.05s both;
}
.tab-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.18s ease;
    cursor: pointer;
}
.tab-active {
    background: linear-gradient(140deg, #7c3aed, #6d28d9);
    color: #fff;
    box-shadow: 0 4px 14px rgba(124,58,237,0.30);
}
.tab-active:hover { color: #fff; text-decoration: none; }
.tab-inactive {
    background: #fff;
    color: #6b7280;
    border-color: #e5e7eb;
}
.tab-inactive:hover {
    background: #f9fafb;
    color: #374151;
    text-decoration: none;
}

/* ── FILTER PANEL ── */
.filter-panel {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 14px;
    padding: 16px 18px;
    margin-bottom: 18px;
    animation: fadeUp 0.5s ease 0.1s both;
}
.filter-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.filter-input, .filter-select {
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    color: #1a1d23;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 9px 14px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.filter-input { flex: 1; min-width: 200px; }
.filter-input:focus, .filter-select:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.10);
    background: #fff;
}
.filter-input::placeholder { color: #b0b7c3; }
.filter-select { min-width: 150px; cursor: pointer; }

.btn-filter {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    border-radius: 9px;
    border: none;
    cursor: pointer;
    transition: all 0.18s ease;
}
.btn-filter-primary {
    background: linear-gradient(140deg, #7c3aed, #6d28d9);
    color: #fff;
    box-shadow: 0 3px 10px rgba(124,58,237,0.28);
}
.btn-filter-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(124,58,237,0.36); }
.btn-filter-clear {
    background: #fff;
    color: #6b7280;
    border: 1px solid #e5e7eb;
}
.btn-filter-clear:hover { background: #f9fafb; color: #374151; text-decoration: none; }

/* ── MAIN PANEL ── */
.main-panel {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
    animation: fadeUp 0.55s ease 0.15s both;
}
.panel-head {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 18px;
    border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.ph-title {
    font-family: 'Syne', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: #1a1d23;
}
.ph-count {
    margin-left: auto;
    font-size: 11px;
    color: #7c8394;
    background: #f4f5f7;
    padding: 2px 9px;
    border-radius: 20px;
}

/* ── TABLE ── */
.design-table { width: 100%; border-collapse: collapse; }
.design-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.design-table th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    white-space: nowrap;
}
.design-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f9fafb;
    font-size: 13px;
    color: #374151;
    vertical-align: middle;
}
.design-table tr:last-child td { border-bottom: none; }
.design-table tbody tr { transition: background 0.15s; }
.design-table tbody tr:hover td { background: #fafbff; }

/* ID badge */
.id-badge {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 600;
    color: #7c8394;
    background: #f4f5f7;
    padding: 3px 9px;
    border-radius: 20px;
    border: 1px solid #e9ebef;
}

/* Customer cell */
.customer-cell { display: flex; align-items: center; gap: 9px; }
.customer-avatar {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700;
    flex-shrink: 0;
}
.customer-name { font-weight: 500; color: #1a1d23; }

/* Service badge */
.service-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    background: #f5f3ff;
    color: #6d28d9;
    border: 1px solid #ddd6fe;
}

/* Status pills */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid transparent;
    letter-spacing: 0.1px;
}
.status-pill::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
}
.s-new       { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.s-new::before { background: #2563eb; box-shadow: 0 0 4px rgba(37,99,235,0.6); }
.s-assigned  { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
.s-assigned::before { background: #f97316; box-shadow: 0 0 4px rgba(249,115,22,0.6); }
.s-indesign  { background: #fdf4ff; color: #7e22ce; border-color: #e9d5ff; }
.s-indesign::before { background: #a855f7; box-shadow: 0 0 4px rgba(168,85,247,0.6); }
.s-completed { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.s-completed::before { background: #22c55e; box-shadow: 0 0 4px rgba(34,197,94,0.6); }
.s-default   { background: #f8fafc; color: #475569; border-color: #e2e8f0; }
.s-default::before { background: #94a3b8; }

/* Assign form */
.assign-form { display: flex; align-items: center; gap: 8px; }
.assign-input {
    flex: 1;
    font-family: 'DM Sans', sans-serif;
    font-size: 12.5px;
    color: #1a1d23;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 7px 11px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    min-width: 130px;
}
.assign-input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.10);
    background: #fff;
}
.assign-input::placeholder { color: #b0b7c3; }
.btn-assign {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: #b45309;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 8px;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.18s ease;
}
.btn-assign:hover {
    background: #ffedd5;
    border-color: #fb923c;
    color: #92400e;
    transform: translateY(-1px);
}

/* Pagination info */
.pagination-info {
    padding: 12px 18px;
    font-size: 12px;
    color: #9ca3af;
    border-top: 1px solid #f0f2f5;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Animations */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-12px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title">
                <div class="title-icon">🎨</div>
                Design Module
            </div>
            <div class="page-sub">Manage and assign new design jobs</div>
        </div>
    </div>

    {{-- TABS --}}
    <div class="tab-row">
        <a href="/design/orders" class="tab-link tab-active">
            ✨ New Jobs
        </a>
        <a href="/design/index" class="tab-link tab-inactive">
            ⚡ Running Jobs
        </a>
    </div>

    {{-- FILTER --}}
    <div class="filter-panel">
        <form method="GET" action="/design/orders">
            <div class="filter-row">
                <input type="text"
                       name="search"
                       class="filter-input"
                       placeholder="🔍  Search customer..."
                       value="{{ request('search') }}">

                <select name="status" class="filter-select">
                    <option value="">All Status</option>
                    <option value="New"       {{ request('status')=='New'       ? 'selected' : '' }}>New</option>
                    <option value="Assigned"  {{ request('status')=='Assigned'  ? 'selected' : '' }}>Assigned</option>
                    <option value="In Design" {{ request('status')=='In Design' ? 'selected' : '' }}>In Design</option>
                    <option value="Completed" {{ request('status')=='Completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <button type="submit" class="btn-filter btn-filter-primary">
                    🔍 Filter
                </button>
                <a href="/design/orders" class="btn-filter btn-filter-clear">
                    ✕ Clear
                </a>
            </div>
        </form>
    </div>

    {{-- TABLE PANEL --}}
    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#7c3aed;"></span>
            <span class="ph-title">New Design Jobs</span>
            <span class="ph-count">{{ $orders->total() }} jobs</span>
        </div>

        <table class="design-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Assign Designer</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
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
                    <td><span class="id-badge">#{{ $orders->firstItem() + $loop->index }}</span></td>
                    <td>
                        <div class="customer-cell">
                            <div class="customer-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">
                                {{ $initials }}
                            </div>
                            <span class="customer-name">{{ $order->customer_name }}</span>
                        </div>
                    </td>
                    <td><span class="service-badge">{{ $order->service }}</span></td>
                    <td>
                        @php $st = $order->status; @endphp
                        @if($st == 'New')
                            <span class="status-pill s-new">New</span>
                        @elseif($st == 'Assigned')
                            <span class="status-pill s-assigned">Assigned</span>
                        @elseif($st == 'In Design')
                            <span class="status-pill s-indesign">In Design</span>
                        @elseif($st == 'Completed')
                            <span class="status-pill s-completed">Completed</span>
                        @else
                            <span class="status-pill s-default">{{ $st }}</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ url('/design/assign/'.$order->id) }}">
                            @csrf
                            <div class="assign-form">
                                <input type="text"
                                       name="designer_name"
                                       class="assign-input"
                                       placeholder="Designer name..."
                                       required>
                                <button type="submit" class="btn-assign">
                                    👤 Assign
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-info">
            <span>Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} entries</span>
            <div>{{ $orders->links() }}</div>
        </div>
    </div>

</div>
@endsection