@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 30px 30px 60px;
    min-height: 100vh;
    background: #e8eaf0;
    color: #0f1117;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative; overflow: hidden;
}
.page-wrap::before {
    content: '';
    position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.09) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: '';
    position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap > * { position: relative; z-index: 1; }

/* TOPBAR */
.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 26px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 5px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 30px; font-weight: 400; color: #1e2235;
    line-height: 1.1; letter-spacing: -0.4px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.topbar-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    border-radius: 40px; padding: 7px 16px;
    font-size: 12px; font-weight: 600; color: #6b7280;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
}
.topbar-badge .dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; box-shadow: 0 0 6px rgba(16,185,129,0.5);
    animation: pulse 2s ease infinite;
}
.user-chip {
    display: flex; align-items: center; gap: 8px;
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    border-radius: 40px; padding: 5px 14px 5px 5px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
}
.user-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #fff; font-size: 12px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; text-transform: uppercase;
}
.user-name { font-size: 13px; font-weight: 600; color: #1e2235; }

.welcome-banner {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 60%, #4338ca 100%);
    border-radius: 18px; padding: 28px 32px;
    margin-bottom: 22px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 20px; flex-wrap: wrap;
    position: relative; overflow: hidden;
    box-shadow: 0 8px 28px rgba(99,102,241,0.28);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;
}
.welcome-banner::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 180px; height: 180px;
    background: rgba(255,255,255,0.07); border-radius: 50%;
}
.welcome-banner::after {
    content: '';
    position: absolute; bottom: -50px; right: 120px;
    width: 140px; height: 140px;
    background: rgba(255,255,255,0.05); border-radius: 50%;
}
.wb-left { position: relative; z-index: 1; }
.wb-greeting { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.65); margin-bottom: 5px; }
.wb-name {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 26px; font-weight: 400; color: #fff;
    letter-spacing: -0.3px; line-height: 1.1; margin-bottom: 8px;
}
.wb-sub { font-size: 13px; color: rgba(255,255,255,0.60); max-width: 380px; line-height: 1.5; }
.wb-right { position: relative; z-index: 1; display: flex; gap: 10px; flex-wrap: wrap; }
.wb-badge {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 12px; padding: 14px 20px;
    text-align: center; min-width: 110px;
    backdrop-filter: blur(4px);
}
.wb-badge-label {
    font-size: 10px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: rgba(255,255,255,0.65); margin-bottom: 4px;
}
.wb-badge-val {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 24px; color: #fff; letter-spacing: -0.5px; line-height: 1;
}

.stat-strip {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 12px; margin-bottom: 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}
.strip-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px; padding: 18px 16px;
    position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.strip-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.09); }
.strip-card .sc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.sc-label { font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: #9ca3af; margin-bottom: 6px; }
.sc-val { font-family: 'Instrument Serif', Georgia, serif; font-size: 24px; color: #1e2235; letter-spacing: -0.4px; line-height: 1; }
.sc-val .sym { font-size: 13px; color: #9ca3af; margin-right: 1px; }
.sc-sub { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

.section-label {
    font-size: 11px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: #9ca3af;
    margin-bottom: 14px; display: flex; align-items: center; gap: 8px;
}
.section-label::before { content: ''; width: 3px; height: 13px; background: #6366f1; border-radius: 2px; }

.actions-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 14px; margin-bottom: 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.14s both;
}
.action-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 24px 20px;
    text-decoration: none; color: inherit;
    display: flex; flex-direction: column; gap: 14px;
    transition: transform 0.22s, box-shadow 0.22s;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    position: relative; overflow: hidden;
}
.action-card::after {
    content: '→'; position: absolute; bottom: 18px; right: 20px;
    font-size: 17px; color: #d1d5db;
    transition: transform 0.2s, color 0.2s;
}
.action-card:hover { transform: translateY(-4px); text-decoration: none; color: inherit; }
.action-card:hover::after { transform: translateX(4px); color: #6366f1; }
.ac-icon { width: 46px; height: 46px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 21px; }
.ac-title { font-family: 'Instrument Serif', Georgia, serif; font-size: 16px; color: #1e2235; letter-spacing: -0.2px; margin-bottom: 4px; }
.ac-desc { font-size: 12.5px; color: #9ca3af; line-height: 1.5; }
.ac-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; width: fit-content; margin-top: 2px; }

.ac-indigo { border-top: 3px solid #6366f1; }
.ac-indigo:hover { box-shadow: 0 10px 28px rgba(99,102,241,0.14); }
.ac-indigo .ac-icon { background: rgba(99,102,241,0.08); }
.ac-indigo .ac-badge { background: rgba(99,102,241,0.08); color: #6366f1; border: 1px solid rgba(99,102,241,0.15); }

.ac-green { border-top: 3px solid #10b981; }
.ac-green:hover { box-shadow: 0 10px 28px rgba(16,185,129,0.14); }
.ac-green .ac-icon { background: rgba(16,185,129,0.08); }
.ac-green .ac-badge { background: rgba(16,185,129,0.08); color: #059669; border: 1px solid rgba(16,185,129,0.15); }

.ac-amber { border-top: 3px solid #f59e0b; }
.ac-amber:hover { box-shadow: 0 10px 28px rgba(245,158,11,0.14); }
.ac-amber .ac-icon { background: rgba(245,158,11,0.08); }
.ac-amber .ac-badge { background: rgba(245,158,11,0.08); color: #d97706; border: 1px solid rgba(245,158,11,0.15); }

.bottom-row {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 14px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.20s both;
}
.light-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.light-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 15px 18px; border-bottom: 1px solid rgba(0,0,0,0.05);
}
.lch-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.lch-title { font-family: 'Instrument Serif', Georgia, serif; font-size: 14px; color: #1e2235; }
.lch-count { margin-left: auto; font-size: 11px; color: #9ca3af; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; border: 1px solid rgba(0,0,0,0.06); }
.light-card-body { padding: 14px 18px; }

.order-row { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid rgba(0,0,0,0.04); }
.order-row:last-child { border-bottom: none; }
.order-icon { width: 34px; height: 34px; border-radius: 9px; background: rgba(99,102,241,0.08); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
.order-name { font-size: 13px; font-weight: 500; color: #1e2235; }
.order-date { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }

.order-status { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; border: 1px solid transparent; }
.order-status::before { content: ''; width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.os-completed { background: #f0fdf4; color: #059669; border-color: #bbf7d0; }
.os-completed::before { background: #22c55e; }
.os-pending   { background: #fff7ed; color: #d97706; border-color: #fed7aa; }
.os-pending::before   { background: #f97316; }
.os-indesign  { background: #faf5ff; color: #7c3aed; border-color: #ddd6fe; }
.os-indesign::before  { background: #a855f7; }
.os-new       { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
.os-new::before       { background: #3b82f6; }

.info-list { display: flex; flex-direction: column; gap: 10px; }
.info-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 14px; background: #f8f9fc;
    border: 1px solid rgba(0,0,0,0.05); border-radius: 10px;
    text-decoration: none; color: inherit;
    transition: background 0.15s, transform 0.15s;
}
.info-item:hover { background: #f0f2ff; transform: translateX(3px); text-decoration: none; }
.info-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
.info-label { font-size: 13px; font-weight: 600; color: #1e2235; }
.info-sub   { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }

.empty-note { text-align: center; padding: 28px 16px; font-size: 13px; color: #b0b5c4; }
.empty-note .ei { font-size: 30px; margin-bottom: 8px; opacity: 0.35; }

@keyframes slideDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeUp    { from { opacity:0; transform:translateY(18px);  } to { opacity:1; transform:translateY(0); } }
@keyframes pulse     { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:0.6; transform:scale(1.3); } }

@media (max-width:900px) {
    .stat-strip   { grid-template-columns: repeat(2,1fr); }
    .actions-grid { grid-template-columns: 1fr; }
    .bottom-row   { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>My <em>Dashboard</em></h1>
        </div>
        <div class="topbar-right">
            <div class="user-chip">
                <div class="user-avatar">{{ strtoupper(substr(session('user') ?? 'C', 0, 1)) }}</div>
                <span class="user-name">{{ session('user') ?? 'Customer' }}</span>
            </div>
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    <div class="welcome-banner">
        <div class="wb-left">
            <div class="wb-greeting">Welcome back 👋</div>
            <div class="wb-name">{{ session('user') ?? 'Customer' }}</div>
            <div class="wb-sub">Track your orders, approve designs, and manage your payments — all in one place.</div>
        </div>
        <div class="wb-right">
            <div class="wb-badge">
                <div class="wb-badge-label">Active Jobs</div>
                <div class="wb-badge-val">{{ $totalOrders ?? '—' }}</div>
            </div>
            <div class="wb-badge">
                <div class="wb-badge-label">Pending Approval</div>
                <div class="wb-badge-val">{{ $pendingJobs ?? '—' }}</div>
            </div>
        </div>
    </div>

    <div class="stat-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Total Orders</div>
            <div class="sc-val">{{ $totalOrders ?? '—' }}</div>
            <div class="sc-sub">All time</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Completed</div>
            <div class="sc-val" style="color:#059669;">{{ $completedOrders ?? '—' }}</div>
            <div class="sc-sub">Delivered jobs</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Pending Payment</div>
            <div class="sc-val" style="color:#d97706;"><span class="sym">₹</span>{{ isset($pendingAmount) ? number_format($pendingAmount, 2) : '—' }}</div>
            <div class="sc-sub">Outstanding dues</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#7c3aed;"></div>
            <div class="sc-label">Designs to Review</div>
            <div class="sc-val" style="color:#7c3aed;">{{ $pendingApprovals ?? '—' }}</div>
            <div class="sc-sub">Awaiting your approval</div>
        </div>
    </div>

    <div class="section-label">Quick Actions</div>
    <div class="actions-grid">

        <a href="/customer/job-status" class="action-card ac-indigo">
            <div class="ac-icon">🗂</div>
            <div>
                <div class="ac-title">Job Status</div>
                <div class="ac-desc">Track the real-time progress of all your print and design jobs from order to delivery.</div>
                <span class="ac-badge">View All Jobs</span>
            </div>
        </a>

        <a href="/customer/payment-history" class="action-card ac-green">
            <div class="ac-icon">💳</div>
            <div>
                <div class="ac-title">Payment History</div>
                <div class="ac-desc">View all invoices, payments made, and outstanding balance on your account.</div>
                <span class="ac-badge">View Payments</span>
            </div>
        </a>

        <a href="/customer/design-approval" class="action-card ac-amber">
            <div class="ac-icon">🎨</div>
            <div>
                <div class="ac-title">Design Approval</div>
                <div class="ac-desc">Review artwork submitted by our designers and approve or request revisions before printing.</div>
                <span class="ac-badge">
                    @if(isset($pendingApprovals) && $pendingApprovals > 0)
                        {{ $pendingApprovals }} Pending
                    @else
                        Review Designs
                    @endif
                </span>
            </div>
        </a>

    <a href="/customer/place-order" class="action-card ac-indigo">
        <div class="ac-icon">🛒</div>
        <div>
            <div class="ac-title">Place New Order</div>
            <div class="ac-desc">
                Create a new print or design order and send it directly to the sales team.
            </div>
            <span class="ac-badge">Create Order</span>
        </div>
    </a>

    </div>

    <div class="bottom-row">

        <div class="light-card">
            <div class="light-card-head">
                <span class="lch-dot" style="background:#6366f1;"></span>
                <span class="lch-title">Recent Orders</span>
                <span class="lch-count">{{ isset($recentOrders) ? count($recentOrders) : 0 }}</span>
            </div>
            <div class="light-card-body">
                @if(isset($recentOrders) && count($recentOrders) > 0)
                    @foreach($recentOrders as $order)
                    @php
                        $sc = match($order->status ?? '') {
                            'Completed' => 'os-completed',
                            'Pending'   => 'os-pending',
                            'In Design' => 'os-indesign',
                            'New'       => 'os-new',
                            default     => 'os-pending',
                        };
                    @endphp
                    <div class="order-row">
                        <div class="order-icon">📦</div>
                        <div style="flex:1;">
                            <div class="order-name">{{ $order->service ?? 'Print Job' }} #{{ $order->id }}</div>
                            <div class="order-date">{{ isset($order->created_at) ? \Carbon\Carbon::parse($order->created_at)->format('d M Y') : '—' }}</div>
                        </div>
                        <span class="order-status {{ $sc }}">{{ $order->status ?? 'Pending' }}</span>
                    </div>
                    @endforeach
                @else
                    <div class="empty-note">
                        <div class="ei">📦</div>
                        <p>No orders yet.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="light-card">
            <div class="light-card-head">
                <span class="lch-dot" style="background:#10b981;"></span>
                <span class="lch-title">Help & Quick Links</span>
            </div>
            <div class="light-card-body">
                <div class="info-list">
                    <a href="/customer/job-status" class="info-item">
                        <div class="info-icon" style="background:rgba(99,102,241,0.08);">🗂</div>
                        <div>
                            <div class="info-label">Track My Order</div>
                            <div class="info-sub">See live status updates for your jobs</div>
                        </div>
                    </a>
                    <a href="/customer/design-approval" class="info-item">
                        <div class="info-icon" style="background:rgba(245,158,11,0.08);">🎨</div>
                        <div>
                            <div class="info-label">Approve / Reject Design</div>
                            <div class="info-sub">Review artwork before it goes to print</div>
                        </div>
                    </a>
                    <a href="/customer/payment-history" class="info-item">
                        <div class="info-icon" style="background:rgba(16,185,129,0.08);">🧾</div>
                        <div>
                            <div class="info-label">View Invoice</div>
                            <div class="info-sub">Check and download your billing records</div>
                        </div>
                    </a>
                    <a href="mailto:support@company.com" class="info-item">
                        <div class="info-icon" style="background:rgba(124,58,237,0.08);">📧</div>
                        <div>
                            <div class="info-label">Contact Support</div>
                            <div class="info-sub">Get help from our team anytime</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection