@extends('layouts.app')
@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@600;700&display=swap');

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
    background: linear-gradient(140deg, #0891b2, #0e7490);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(8,145,178,0.30);
}
.page-sub {
    font-size: 13px;
    color: #7c8394;
    margin-top: 4px;
    margin-left: 46px;
}
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: #6b7280;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.18s ease;
}
.btn-back:hover { background: #f9fafb; color: #374151; text-decoration: none; }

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
}
.tab-active {
    background: linear-gradient(140deg, #0891b2, #0e7490);
    color: #fff;
    box-shadow: 0 4px 14px rgba(8,145,178,0.30);
}
.tab-active:hover { color: #fff; text-decoration: none; }
.tab-inactive {
    background: #fff;
    color: #6b7280;
    border-color: #e5e7eb;
}
.tab-inactive:hover { background: #f9fafb; color: #374151; text-decoration: none; }

/* ── FILTER ── */
.filter-panel {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 14px;
    padding: 16px 18px;
    margin-bottom: 18px;
    animation: fadeUp 0.5s ease 0.1s both;
}
.filter-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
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
    border-color: #0891b2;
    box-shadow: 0 0 0 3px rgba(8,145,178,0.10);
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
    text-decoration: none;
}
.btn-filter-primary {
    background: linear-gradient(140deg, #0891b2, #0e7490);
    color: #fff;
    box-shadow: 0 3px 10px rgba(8,145,178,0.28);
}
.btn-filter-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(8,145,178,0.36); color: #fff; }
.btn-filter-clear {
    background: #fff;
    color: #6b7280;
    border: 1px solid #e5e7eb;
}
.btn-filter-clear:hover { background: #f9fafb; color: #374151; }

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
    padding: 10px 14px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    white-space: nowrap;
}
.design-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f9fafb;
    font-size: 12.5px;
    color: #374151;
    vertical-align: middle;
}
.design-table tr:last-child td { border-bottom: none; }
.design-table tbody tr { transition: background 0.15s; }
.design-table tbody tr:hover td { background: #f8fdff; }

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

.customer-cell { display: flex; align-items: center; gap: 9px; }
.customer-avatar {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
}
.customer-name { font-weight: 500; color: #1a1d23; }

.service-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    background: #ecfeff;
    color: #0e7490;
    border: 1px solid #a5f3fc;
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
}
.status-pill::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
}
.s-new       { background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
.s-new::before { background:#2563eb; box-shadow:0 0 4px rgba(37,99,235,0.6); }
.s-assigned  { background:#fff7ed; color:#c2410c; border-color:#fed7aa; }
.s-assigned::before { background:#f97316; box-shadow:0 0 4px rgba(249,115,22,0.6); }
.s-indesign  { background:#fdf4ff; color:#7e22ce; border-color:#e9d5ff; }
.s-indesign::before { background:#a855f7; box-shadow:0 0 4px rgba(168,85,247,0.6); }
.s-completed { background:#f0fdf4; color:#15803d; border-color:#bbf7d0; }
.s-completed::before { background:#22c55e; box-shadow:0 0 4px rgba(34,197,94,0.6); }
.s-default   { background:#f8fafc; color:#475569; border-color:#e2e8f0; }
.s-default::before { background:#94a3b8; }

/* Designer badge */
.designer-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: #f5f3ff;
    color: #6d28d9;
    border: 1px solid #ddd6fe;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
}
.designer-badge.unassigned {
    background: #f8fafc;
    color: #94a3b8;
    border-color: #e2e8f0;
}

/* Upload section */
.upload-cell { min-width: 200px; }
.upload-form { display: flex; flex-direction: column; gap: 7px; }
.file-input-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
}
.file-input {
    font-family: 'DM Sans', sans-serif;
    font-size: 11.5px;
    color: #374151;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 5px 8px;
    outline: none;
    flex: 1;
    transition: border-color 0.2s;
    cursor: pointer;
}
.file-input:focus { border-color: #0891b2; }
.upload-btns { display: flex; gap: 6px; }
.btn-upload {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 6px 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.18s ease;
    border: 1px solid transparent;
    white-space: nowrap;
}
.btn-upload-primary {
    background: #eff6ff;
    color: #1d4ed8;
    border-color: #bfdbfe;
}
.btn-upload-primary:hover { background: #dbeafe; border-color: #60a5fa; transform: translateY(-1px); }
.btn-upload-view {
    background: #ecfeff;
    color: #0e7490;
    border-color: #a5f3fc;
    text-decoration: none;
}
.btn-upload-view:hover { background: #cffafe; border-color: #22d3ee; text-decoration: none; transform: translateY(-1px); }

.actions-cell { min-width: 180px; }
.approve-form, .reject-form { display: flex; flex-direction: column; gap: 6px; }
.reject-form { margin-top: 8px; }
.reject-input {
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    color: #1a1d23;
    background: #fff8f8;
    border: 1px solid #fecdd3;
    border-radius: 8px;
    padding: 6px 10px;
    outline: none;
    transition: border-color 0.2s;
}
.reject-input:focus { border-color: #f43f5e; box-shadow: 0 0 0 3px rgba(244,63,94,0.10); }
.reject-input::placeholder { color: #fca5a5; }
.btn-approve {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 600;
    background: #f0fdf4;
    color: #15803d;
    border: 1px solid #bbf7d0;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    transition: all 0.18s ease;
}
.btn-approve:hover { background: #dcfce7; border-color: #4ade80; transform: translateY(-1px); }
.btn-reject {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 600;
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    transition: all 0.18s ease;
}
.btn-reject:hover { background: #ffe4e6; border-color: #f43f5e; transform: translateY(-1px); }

.action-divider {
    height: 1px;
    background: #f0f2f5;
    margin: 6px 0;
}

.pagination-info {
    padding: 12px 18px;
    font-size: 12px;
    color: #9ca3af;
    border-top: 1px solid #f0f2f5;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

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

    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title">
                <div class="title-icon">⚡</div>
                Design Running Jobs
            </div>
            <div class="page-sub">Upload artwork and approve or reject active design jobs</div>
        </div>
        <a href="/design/index" class="btn-back">← Back</a>
    </div>

    <div class="tab-row">
        <a href="/design/orders" class="tab-link tab-inactive">
            ✨ New Jobs
        </a>
        <a href="/design/index" class="tab-link tab-active">
            ⚡ Running Jobs
        </a>
    </div>

    <div class="filter-panel">
        <form method="GET" action="/design/index">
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
                <button type="submit" class="btn-filter btn-filter-primary">🔍 Filter</button>
                <a href="/design/index" class="btn-filter btn-filter-clear">✕ Clear</a>
            </div>
        </form>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#0891b2;"></span>
            <span class="ph-title">Active Design Jobs</span>
            <span class="ph-count">{{ $orders->total() }} jobs</span>
        </div>

        <div style="overflow-x: auto;">
        <table class="design-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Designer</th>
                    <th>Upload Artwork</th>
                    <th>Actions</th>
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
                    $st = $order->status;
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
                        @if($st=='New')
                            <span class="status-pill s-new">New</span>
                        @elseif($st=='Assigned')
                            <span class="status-pill s-assigned">Assigned</span>
                        @elseif($st=='In Design')
                            <span class="status-pill s-indesign">In Design</span>
                        @elseif($st=='Completed')
                            <span class="status-pill s-completed">Completed</span>
                        @else
                            <span class="status-pill s-default">{{ $st }}</span>
                        @endif
                    </td>

                    <td>
                        @if($order->designer_name)
                            <span class="designer-badge">👤 {{ $order->designer_name }}</span>
                        @else
                            <span class="designer-badge unassigned">Not Assigned</span>
                        @endif
                    </td>

                    <td class="upload-cell">
                        <form method="POST"
                              action="{{ url('/design/upload/'.$order->id) }}"
                              enctype="multipart/form-data"
                              class="upload-form">
                            @csrf
                            <div class="file-input-wrap">
                                <input type="file" name="artwork" class="file-input" required>
                            </div>
                            <div class="upload-btns">
                                <button type="submit" class="btn-upload btn-upload-primary">
                                    ⬆ Upload
                                </button>
                                @if($order->artwork_file)
                                    <a href="{{ asset('storage/'.$order->artwork_file) }}"
                                       target="_blank"
                                       class="btn-upload btn-upload-view">
                                        👁 View
                                    </a>
                                @endif
                            </div>
                        </form>
                    </td>

                    <td class="actions-cell">
                        <form method="POST" action="{{ url('/design/approve/'.$order->id) }}">
                            @csrf
                            <button type="submit" class="btn-approve">✅ Approve</button>
                        </form>

                        <div class="action-divider"></div>

                        <form method="POST" action="{{ url('/design/reject/'.$order->id) }}" class="reject-form">
                            @csrf
                            <input type="text"
                                   name="comment"
                                   class="reject-input"
                                   placeholder="Reason for rejection..."
                                   required>
                            <button type="submit" class="btn-reject">✕ Reject</button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="pagination-info">
            <span>Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} entries</span>
            <div>{{ $orders->links() }}</div>
        </div>
    </div>

</div>
@endsection