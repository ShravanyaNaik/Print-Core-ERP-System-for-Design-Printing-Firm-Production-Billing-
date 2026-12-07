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
    margin-bottom: 28px;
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
    margin-bottom: 22px;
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
.tab-inactive:hover { background: #f9fafb; color: #374151; text-decoration: none; }

/* ── METRIC CARDS ── */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
    animation: fadeUp 0.5s ease 0.1s both;
}
.metric-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
}
.metric-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    transform: translateY(-2px);
}
.metric-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
}
.mc-purple::after { background: linear-gradient(90deg,#7c3aed,#a855f7); }
.mc-orange::after { background: linear-gradient(90deg,#f97316,#fb923c); }
.mc-blue::after   { background: linear-gradient(90deg,#2563eb,#60a5fa); }
.mc-green::after  { background: linear-gradient(90deg,#16a34a,#4ade80); }
.mc-cyan::after   { background: linear-gradient(90deg,#0891b2,#22d3ee); }
.mc-red::after    { background: linear-gradient(90deg,#dc2626,#f87171); }

.metric-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
    margin-bottom: 12px;
}
.icon-purple { background: #f5f3ff; }
.icon-orange { background: #fff7ed; }
.icon-blue   { background: #eff6ff; }
.icon-green  { background: #f0fdf4; }
.icon-cyan   { background: #ecfeff; }
.icon-red    { background: #fff1f2; }

.metric-val {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: #1a1d23;
    line-height: 1;
    margin-bottom: 4px;
}
.metric-label {
    font-size: 12px;
    color: #7c8394;
    margin-bottom: 8px;
}
.metric-badge {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
}
.mb-neu  { background: #f1f5f9; color: #475569; }
.mb-up   { background: #f0fdf4; color: #15803d; }
.mb-warn { background: #fff7ed; color: #c2410c; }

/* ── TWO-COLUMN ROW ── */
.two-col {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
    animation: fadeUp 0.5s ease 0.2s both;
}

.dash-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
}
.dash-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 18px 13px;
    border-bottom: 1px solid #f0f2f5;
}
.dch-left { display: flex; align-items: center; gap: 8px; }
.ph-dot   { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.ph-title {
    font-family: 'Syne', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: #1a1d23;
}
.ph-sub   { font-size: 11px; color: #9ca3af; margin-top: 1px; }
.ph-count {
    font-size: 11px;
    color: #7c8394;
    background: #f4f5f7;
    padding: 2px 9px;
    border-radius: 20px;
}
.view-all {
    font-size: 12px;
    color: #7c3aed;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 3px;
    transition: gap 0.15s;
}
.view-all:hover { gap: 6px; color: #6d28d9; text-decoration: none; }
.dash-card-body { padding: 16px 18px; }

.status-list { display: flex; flex-direction: column; gap: 14px; }
.status-row  { display: flex; align-items: center; gap: 10px; }
.status-lbl  { font-size: 12px; color: #6b7280; width: 82px; flex-shrink: 0; }
.bar-track   { flex: 1; height: 7px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
.bar-fill    { height: 100%; border-radius: 4px; }
.status-cnt  { font-size: 12px; font-weight: 600; color: #1a1d23; min-width: 22px; text-align: right; }

.quick-actions {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 14px;
    animation: fadeUp 0.5s ease 0.15s both;
}
.qa-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 12px;
    padding: 12px 14px;
    text-decoration: none;
    color: #1a1d23;
    font-size: 12px;
    font-weight: 500;
    transition: box-shadow 0.15s, transform 0.15s;
    cursor: pointer;
}
.qa-btn:hover {
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    transform: translateY(-2px);
    color: #1a1d23;
    text-decoration: none;
}
.qa-icon {
    width: 32px; height: 32px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}

.designer-list { display: flex; flex-direction: column; gap: 12px; }
.designer-row  { display: flex; align-items: center; gap: 10px; }
.d-avatar {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    flex-shrink: 0;
}
.d-name  { font-size: 12.5px; font-weight: 500; color: #1a1d23; flex: 1; }
.d-jobs  { font-size: 11px; font-weight: 600; color: #7c8394; }
.d-bar-track { width: 70px; height: 6px; background: #f1f5f9; border-radius: 3px; overflow: hidden; }
.d-bar-fill  { height: 100%; border-radius: 3px; background: linear-gradient(90deg,#7c3aed,#a855f7); }

.jobs-card {
    animation: fadeUp 0.5s ease 0.3s both;
}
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
    padding: 13px 16px;
    border-bottom: 1px solid #f9fafb;
    font-size: 12.5px;
    color: #374151;
    vertical-align: middle;
}
.design-table tr:last-child td { border-bottom: none; }
.design-table tbody tr { transition: background 0.15s; }
.design-table tbody tr:hover td { background: #fafbff; }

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
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; flex-shrink: 0;
}
.customer-name { font-weight: 500; color: #1a1d23; }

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

.designer-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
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

.artwork-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    background: #ecfeff;
    color: #0e7490;
    border: 1px solid #a5f3fc;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
}
.artwork-chip:hover { background: #cffafe; text-decoration: none; color: #0e7490; }
.no-artwork {
    font-size: 11px;
    color: #b0b7c3;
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

.chart-wrap { padding: 6px 18px 16px; position: relative; height: 210px; }

@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }

@media (max-width: 992px) {
    .metrics-grid  { grid-template-columns: repeat(2,1fr); }
    .two-col       { grid-template-columns: 1fr; }
    .quick-actions { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 576px) {
    .metrics-grid  { grid-template-columns: 1fr; }
    .quick-actions { grid-template-columns: 1fr; }
    .page-wrap     { padding: 16px; }
}
</style>


<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div>
            <div class="page-title">
                <div class="title-icon">🎨</div>
                Design Dashboard
            </div>
            <div class="page-sub">Overview of all design jobs, artwork uploads, and approvals.</div>
        </div>
    </div>

    <div class="tab-row">
        <a href="/design/dashboard" class="tab-link tab-active">
            📊 Dashboard
        </a>
        <a href="/design/orders" class="tab-link tab-inactive">
            ✨ New Jobs
        </a>
        <a href="/design/index" class="tab-link tab-inactive">
            ⚡ Running Jobs
        </a>
    </div>

    <div class="metrics-grid">

        <div class="metric-card mc-purple">
            <div class="metric-icon icon-purple">🎨</div>
            <div class="metric-val">{{ $totalJobs }}</div>
            <div class="metric-label">Total Design Jobs</div>
            <span class="metric-badge mb-neu">All time</span>
        </div>

        <div class="metric-card mc-blue">
            <div class="metric-icon icon-blue">🆕</div>
            <div class="metric-val">{{ $countNew }}</div>
            <div class="metric-label">New Jobs</div>
            <span class="metric-badge mb-warn">Needs assignment</span>
        </div>

        <div class="metric-card mc-orange">
            <div class="metric-icon icon-orange">⚡</div>
            <div class="metric-val">{{ $countInDesign }}</div>
            <div class="metric-label">In Design</div>
            <span class="metric-badge mb-neu">Active now</span>
        </div>

        <div class="metric-card mc-green">
            <div class="metric-icon icon-green">✅</div>
            <div class="metric-val">{{ $countCompleted }}</div>
            <div class="metric-label">Completed</div>
            <span class="metric-badge mb-up">&#8593; Done</span>
        </div>

    </div>

    <div class="quick-actions">
        <a href="/design/orders" class="qa-btn">
            <div class="qa-icon icon-blue">✨</div>
            New Jobs
        </a>
        <a href="/design/orders?status=Assigned" class="qa-btn">
            <div class="qa-icon icon-orange">👤</div>
            Assigned Jobs
        </a>
        <a href="/design/index" class="qa-btn">
            <div class="qa-icon icon-purple">⚡</div>
            Running Jobs
        </a>
        <a href="/design/index?status=Completed" class="qa-btn">
            <div class="qa-icon icon-green">✅</div>
            Completed Jobs
        </a>
    </div>

    <div class="two-col">

        <div class="dash-card">
            <div class="dash-card-head">
                <div class="dch-left">
                    <span class="ph-dot" style="background:#7c3aed;"></span>
                    <div>
                        <div class="ph-title">Jobs This Month</div>
                        <div class="ph-sub">Daily job count — last 30 days</div>
                    </div>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="jobsChart"></canvas>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <div class="dch-left">
                    <span class="ph-dot" style="background:#7c3aed;"></span>
                    <div>
                        <div class="ph-title">Job Status</div>
                        <div class="ph-sub">Current breakdown</div>
                    </div>
                </div>
            </div>
            <div class="dash-card-body">

                @php
                    $statusData = [
                        ['label' => 'New',       'count' => $countNew,       'color' => '#2563eb', 'max' => $totalJobs],
                        ['label' => 'Assigned',  'count' => $countAssigned,  'color' => '#f97316', 'max' => $totalJobs],
                        ['label' => 'In Design', 'count' => $countInDesign,  'color' => '#a855f7', 'max' => $totalJobs],
                        ['label' => 'Completed', 'count' => $countCompleted, 'color' => '#22c55e', 'max' => $totalJobs],
                    ];
                @endphp

                <div class="status-list">
                    @foreach($statusData as $s)
                    @php $pct = $s['max'] > 0 ? round(($s['count'] / $s['max']) * 100) : 0; @endphp
                    <div class="status-row">
                        <span class="status-lbl">{{ $s['label'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ $pct }}%;background:{{ $s['color'] }};"></div>
                        </div>
                        <span class="status-cnt">{{ $s['count'] }}</span>
                    </div>
                    @endforeach
                </div>

                <div style="margin-top:20px;position:relative;height:140px;display:flex;justify-content:center;">
                    <canvas id="statusDonut"></canvas>
                </div>

            </div>
        </div>

    </div>

    <div class="two-col" style="animation-delay:0.25s;">

        <div class="dash-card">
            <div class="dash-card-head">
                <div class="dch-left">
                    <span class="ph-dot" style="background:#f97316;"></span>
                    <div>
                        <div class="ph-title">Designer Workload</div>
                        <div class="ph-sub">Active jobs per designer</div>
                    </div>
                </div>
                <span class="ph-count">{{ $designerStats->count() }} designers</span>
            </div>
            <div class="dash-card-body">
                @if($designerStats->count() > 0)
                @php $maxJobs = $designerStats->max('total'); @endphp
                <div class="designer-list">
                    @foreach($designerStats as $designer)
                    @php
                        $avatarColors = [
                            ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
                            ['bg'=>'#dcfce7','color'=>'#15803d'],
                            ['bg'=>'#ede9fe','color'=>'#6d28d9'],
                            ['bg'=>'#fce7f3','color'=>'#9d174d'],
                            ['bg'=>'#fff7ed','color'=>'#c2410c'],
                            ['bg'=>'#ecfeff','color'=>'#0e7490'],
                        ];
                        $av  = $avatarColors[$loop->index % count($avatarColors)];
                        $ini = strtoupper(substr($designer->designer_name, 0, 1));
                        $pct = $maxJobs > 0 ? round(($designer->total / $maxJobs) * 100) : 0;
                    @endphp
                    <div class="designer-row">
                        <div class="d-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">{{ $ini }}</div>
                        <span class="d-name">{{ $designer->designer_name }}</span>
                        <div class="d-bar-track">
                            <div class="d-bar-fill" style="width:{{ $pct }}%;"></div>
                        </div>
                        <span class="d-jobs">{{ $designer->total }} jobs</span>
                    </div>
                    @endforeach
                </div>
                @else
                    <p style="font-size:13px;color:#9ca3af;text-align:center;padding:16px 0;">No designers assigned yet.</p>
                @endif
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <div class="dch-left">
                    <span class="ph-dot" style="background:#22c55e;"></span>
                    <div>
                        <div class="ph-title">Approval Stats</div>
                        <div class="ph-sub">Approvals vs rejections</div>
                    </div>
                </div>
            </div>
            <div class="dash-card-body">

                <div style="display:flex;flex-direction:column;gap:14px;">

                    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;">
                        <div style="font-size:22px;">✅</div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#15803d;line-height:1;">{{ $approvedCount }}</div>
                            <div style="font-size:11px;color:#4ade80;margin-top:2px;">Approved Jobs</div>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#fff1f2;border:1px solid #fecdd3;border-radius:12px;">
                        <div style="font-size:22px;">✕</div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#be123c;line-height:1;">{{ $rejectedCount }}</div>
                            <div style="font-size:11px;color:#f87171;margin-top:2px;">Rejected Jobs</div>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#ecfeff;border:1px solid #a5f3fc;border-radius:12px;">
                        <div style="font-size:22px;">🖼</div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#0e7490;line-height:1;">{{ $artworkUploaded }}</div>
                            <div style="font-size:11px;color:#22d3ee;margin-top:2px;">Artworks Uploaded</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="dash-card jobs-card">
        <div class="dash-card-head">
            <div class="dch-left">
                <span class="ph-dot" style="background:#7c3aed;"></span>
                <div>
                    <div class="ph-title">Recent Design Jobs</div>
                    <div class="ph-sub">Latest 10 jobs across all statuses</div>
                </div>
            </div>
            <a href="/design/orders" class="view-all">View all &#8594;</a>
        </div>

        <div style="overflow-x:auto;">
        <table class="design-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Designer</th>
                    <th>Artwork</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentJobs as $order)
                @php
                    $avatarColors = [
                        ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
                        ['bg'=>'#dcfce7','color'=>'#15803d'],
                        ['bg'=>'#ede9fe','color'=>'#6d28d9'],
                        ['bg'=>'#fce7f3','color'=>'#9d174d'],
                        ['bg'=>'#fff7ed','color'=>'#c2410c'],
                        ['bg'=>'#ecfeff','color'=>'#0e7490'],
                    ];
                    $av  = $avatarColors[$order->id % count($avatarColors)];
                    $ini = strtoupper(substr($order->customer_name, 0, 1));
                    $st  = $order->status;
                @endphp
                <tr>
                    <td><span class="id-badge">#{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span></td>

                    <td>
                        <div class="customer-cell">
                            <div class="customer-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">{{ $ini }}</div>
                            <span class="customer-name">{{ $order->customer_name }}</span>
                        </div>
                    </td>

                    <td><span class="service-badge">{{ $order->service }}</span></td>

                    <td>
                        @if($st=='New')          <span class="status-pill s-new">New</span>
                        @elseif($st=='Assigned') <span class="status-pill s-assigned">Assigned</span>
                        @elseif($st=='In Design')<span class="status-pill s-indesign">In Design</span>
                        @elseif($st=='Completed')<span class="status-pill s-completed">Completed</span>
                        @else                    <span class="status-pill s-default">{{ $st }}</span>
                        @endif
                    </td>

                    <td>
                        @if($order->designer_name)
                            <span class="designer-badge">👤 {{ $order->designer_name }}</span>
                        @else
                            <span class="designer-badge unassigned">Not Assigned</span>
                        @endif
                    </td>

                    <td>
                        @if($order->artwork_file)
                            <a href="{{ asset('storage/'.$order->artwork_file) }}"
                               target="_blank" class="artwork-chip">
                                🖼 View
                            </a>
                        @else
                            <span class="no-artwork">— No file</span>
                        @endif
                    </td>

                    <td>
                        @if($st == 'New')
                            <a href="/design/orders"
                               style="display:inline-flex;align-items:center;gap:4px;background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;border-radius:8px;padding:5px 11px;font-size:11px;font-weight:600;text-decoration:none;">
                                👤 Assign
                            </a>
                        @elseif(in_array($st, ['Assigned','In Design']))
                            <a href="/design/index"
                               style="display:inline-flex;align-items:center;gap:4px;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:8px;padding:5px 11px;font-size:11px;font-weight:600;text-decoration:none;">
                                ⚡ Manage
                            </a>
                        @else
                            <span style="font-size:11px;color:#22c55e;font-weight:600;">✅ Done</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:32px;color:#9ca3af;font-size:13px;">
                        No design jobs yet. <a href="/design/orders" style="color:#7c3aed;">View jobs</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <div class="pagination-info">
            <span>Showing latest 10 of {{ $totalJobs }} jobs</span>
            <a href="/design/orders" class="view-all">View all jobs &#8594;</a>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const jobLabels = @json($monthlyJobs->pluck('day'));
    const jobData   = @json($monthlyJobs->pluck('total'));

    new Chart(document.getElementById('jobsChart'), {
        type: 'bar',
        data: {
            labels: jobLabels,
            datasets: [{
                label: 'Jobs',
                data: jobData,
                backgroundColor: 'rgba(124,58,237,0.80)',
                borderRadius: 6,
                borderSkipped: false,
                hoverBackgroundColor: '#6d28d9',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.raw + ' job(s)' } }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af', font: { size: 10, family: 'DM Sans' } }
                },
                y: {
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 10, family: 'DM Sans' },
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('statusDonut'), {
        type: 'doughnut',
        data: {
            labels: ['New', 'Assigned', 'In Design', 'Completed'],
            datasets: [{
                data: [
                    {{ $countNew }},
                    {{ $countAssigned }},
                    {{ $countInDesign }},
                    {{ $countCompleted }}
                ],
                backgroundColor: ['#2563eb', '#f97316', '#a855f7', '#22c55e'],
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw } }
            }
        }
    });

});
</script>

@endsection