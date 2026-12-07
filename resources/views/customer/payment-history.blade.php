@extends('layouts.app')
@section('content')

<style>

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.page-wrap {
    font-family: 'DM Sans', sans-serif; padding: 30px 30px 60px;
    min-height: 100vh; background: #e8eaf0; color: #0f1117;
    margin-left: -15px; margin-right: -15px; margin-top: -20px;
    width: calc(100% + 30px); position: relative; overflow: hidden;
}
.page-wrap::before { content:''; position:absolute; top:-100px; right:-60px; width:500px; height:500px; background:radial-gradient(circle,rgba(99,102,241,0.09) 0%,transparent 70%); border-radius:50%; pointer-events:none; z-index:0; }
.page-wrap::after  { content:''; position:absolute; bottom:-80px; left:-40px; width:380px; height:380px; background:radial-gradient(circle,rgba(16,185,129,0.06) 0%,transparent 70%); border-radius:50%; pointer-events:none; z-index:0; }
.page-wrap > * { position: relative; z-index: 1; }

.topbar { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:26px; animation:slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both; flex-wrap:wrap; gap:12px; }
.topbar-left .eyebrow { font-size:11px; font-weight:600; letter-spacing:0.15em; text-transform:uppercase; color:#6366f1; margin-bottom:5px; }
.topbar-left h1 { font-family:'Instrument Serif',Georgia,serif; font-size:30px; font-weight:400; color:#1e2235; line-height:1.1; letter-spacing:-0.4px; }
.topbar-left h1 em { font-style:italic; color:#6366f1; }

.topbar-right { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.topbar-badge { display:flex; align-items:center; gap:6px; background:#fff; border:1px solid rgba(0,0,0,0.07); border-radius:40px; padding:7px 16px; font-size:12px; font-weight:600; color:#6b7280; box-shadow:0 1px 6px rgba(0,0,0,0.05); }
.topbar-badge .dot { width:7px; height:7px; border-radius:50%; background:#10b981; box-shadow:0 0 6px rgba(16,185,129,0.5); animation:pulse 2s ease infinite; }
.btn-back { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600; color:#6b7280; background:#fff; border:1px solid rgba(0,0,0,0.08); border-radius:10px; text-decoration:none; box-shadow:0 1px 6px rgba(0,0,0,0.04); transition:all 0.18s; }
.btn-back:hover { background:#f4f5f7; color:#374151; text-decoration:none; }

.section-label { font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#9ca3af; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
.section-label::before { content:''; width:3px; height:13px; background:#6366f1; border-radius:2px; }
.light-card { background:#fff; border:1px solid rgba(0,0,0,0.06); border-radius:16px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.04); }
.light-card-head { display:flex; align-items:center; gap:10px; padding:15px 18px; border-bottom:1px solid rgba(0,0,0,0.05); }
.lch-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }

.lch-title { font-family:'Instrument Serif',Georgia,serif; font-size:14px; color:#1e2235; }
.lch-count { margin-left:auto; font-size:11px; color:#9ca3af; background:#f4f5f7; padding:2px 9px; border-radius:20px; border:1px solid rgba(0,0,0,0.06); }
.status-pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:20px; font-size:11.5px; font-weight:700; border:1px solid transparent; }
.status-pill::before { content:''; width:5px; height:5px; border-radius:50%; flex-shrink:0; }

.s-completed { background:#f0fdf4; color:#059669; border-color:#bbf7d0; } .s-completed::before { background:#22c55e; }
.s-pending   { background:#fff7ed; color:#d97706; border-color:#fed7aa; } .s-pending::before   { background:#f97316; }
.s-indesign  { background:#faf5ff; color:#7c3aed; border-color:#ddd6fe; } .s-indesign::before  { background:#a855f7; }
.s-approved  { background:#f0fdf4; color:#059669; border-color:#bbf7d0; } .s-approved::before  { background:#22c55e; }
.s-rejected  { background:#fff1f2; color:#be123c; border-color:#fecdd3; } .s-rejected::before  { background:#f43f5e; }
.s-new       { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; } .s-new::before       { background:#3b82f6; }

.empty-state { text-align:center; padding:50px 20px; }
.empty-icon  { font-size:38px; margin-bottom:12px; opacity:0.35; }
.empty-state p { font-size:13px; color:#b0b5c4; }

.strip-card { background:#fff; border:1px solid rgba(0,0,0,0.06); border-radius:14px; padding:18px 16px; position:relative; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.04); transition:transform 0.2s,box-shadow 0.2s; }
.strip-card:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(99,102,241,0.09); }
.strip-card .sc-accent { position:absolute; top:0; left:0; width:3px; height:100%; border-radius:14px 0 0 14px; }
.sc-label { font-size:10.5px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#9ca3af; margin-bottom:6px; }

.sc-val { font-family:'Instrument Serif',Georgia,serif; font-size:24px; color:#1e2235; letter-spacing:-0.4px; line-height:1; }
.sc-val .sym { font-size:13px; color:#9ca3af; margin-right:1px; }
.sc-sub { font-size:11px; color:#b0b5c4; margin-top:5px; }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

.pay-table { width:100%; border-collapse:collapse; }
.pay-table thead tr { background:#f9fafb; border-bottom:1px solid rgba(0,0,0,0.06); }
.pay-table th { padding:10px 18px; text-align:left; font-size:10.5px; font-weight:600; color:#9ca3af; text-transform:uppercase; letter-spacing:0.07em; }
.pay-table td { padding:14px 18px; border-bottom:1px solid rgba(0,0,0,0.04); font-size:13px; color:#6b7280; vertical-align:middle; }
.pay-table tr:last-child td { border-bottom:none; }

.pay-table tbody tr { transition:background 0.15s; }
.pay-table tbody tr:hover td { background:#f8f9fc; }
.id-badge { display:inline-block; font-size:11px; font-weight:600; color:#9ca3af; background:#f4f5f7; padding:2px 8px; border-radius:20px; border:1px solid rgba(0,0,0,0.06); }
.date-main { font-size:12.5px; font-weight:500; color:#1e2235; }
.date-sub  { font-size:11px; color:#9ca3af; margin-top:1px; }

.method-pill { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:11.5px; font-weight:600; background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
.amt-positive { font-weight:700; font-size:14px; color:#059669; }
.amt-label { font-size:11px; color:#9ca3af; margin-left:3px; }
.invoice-link { display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:600; color:#6366f1; text-decoration:none; padding:3px 9px; background:rgba(99,102,241,0.07); border-radius:20px; border:1px solid rgba(99,102,241,0.15); }
.invoice-link:hover { background:rgba(99,102,241,0.12); text-decoration:none; color:#6366f1; }
.total-strip { display:flex; justify-content:space-between; align-items:center; padding:14px 18px; margin:0; background:rgba(16,185,129,0.06); border-top:1px solid rgba(0,0,0,0.05); }
.total-strip span { font-size:13px; color:#9ca3af; }
.total-strip strong { font-family:'Instrument Serif',Georgia,serif; font-size:22px; color:#059669; letter-spacing:-0.5px; }
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>Payment <em>History</em></h1>
        </div>
        <div class="topbar-right">
            <a href="/customer/dashboard" class="btn-back">← Dashboard</a>
            <div class="topbar-badge"><span class="dot"></span>{{ now()->format('D, d M Y') }}</div>
        </div>
    </div>

    @php
        $totalPaid    = collect($payments)->sum('amount');
        $payCount     = collect($payments)->count();
        $lastPayDate  = collect($payments)->sortByDesc('payment_date')->first()?->payment_date;
    @endphp

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px;animation:fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;">
        <div class="strip-card"><div class="sc-accent" style="background:#6366f1;"></div><div class="sc-label">Total Payments</div><div class="sc-val">{{ $payCount }}</div><div class="sc-sub">Transactions made</div></div>
        <div class="strip-card"><div class="sc-accent" style="background:#10b981;"></div><div class="sc-label">Total Paid</div><div class="sc-val" style="color:#059669;"><span class="sym">₹</span>{{ number_format($totalPaid,2) }}</div><div class="sc-sub">All time payments</div></div>
        <div class="strip-card"><div class="sc-accent" style="background:#f59e0b;"></div><div class="sc-label">Last Payment</div><div class="sc-val" style="font-size:16px;color:#d97706;">{{ $lastPayDate ? \Carbon\Carbon::parse($lastPayDate)->format('d M Y') : '—' }}</div><div class="sc-sub">Most recent transaction</div></div>
    </div>

    <div class="light-card" style="animation:fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;">
        <div class="light-card-head">
            <span class="lch-dot" style="background:#10b981;"></span>
            <span class="lch-title">Payment Records</span>
            <span class="lch-count">{{ $payCount }} payments</span>
        </div>
        @forelse($payments as $pay)
        @if($loop->first)
        <table class="pay-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Invoice</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
        @endif
            <tr>
                <td><span class="id-badge">{{ $loop->iteration }}</span></td>
                <td>
                    <div class="date-main">{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') }}</div>
                    <div class="date-sub">{{ \Carbon\Carbon::parse($pay->payment_date)->format('h:i A') }}</div>
                </td>
                <td>
    @if(!empty($pay->invoice_id))
        <a href="/billing/show/{{ $pay->invoice_id }}" class="invoice-link">
            🧾 INV-{{ str_pad($pay->invoice_id,4,'0',STR_PAD_LEFT) }}
        </a>
    @else
        <span class="invoice-link">
            🧾 INV-{{ str_pad($pay->id,4,'0',STR_PAD_LEFT) }}
        </span>
    @endif
</td>
                <td>
                    <span class="method-pill">
                        @php
                            $m = strtolower($pay->payment_method ?? '');
                            echo match(true) {
                                str_contains($m,'cash')   => '💵 Cash',
                                str_contains($m,'upi')    => '📱 UPI',
                                str_contains($m,'card')   => '💳 Card',
                                str_contains($m,'bank') || str_contains($m,'neft') => '🏦 Bank',
                                str_contains($m,'cheque') => '📝 Cheque',
                                default                   => '💰 '.ucwords($pay->payment_method ?? 'Payment'),
                            };
                        @endphp
                    </span>
                </td>
                <td>
    <span class="amt-positive">
        ₹{{ number_format($pay->amount ?? 0, 2) }}
    </span>
</td>
                <td><span class="status-pill s-completed">Paid</span></td>
            </tr>

        @if($loop->last)
            </tbody>
        </table>
        @endif
        @empty
        <div class="empty-state"><div class="empty-icon">💳</div><p>No payment records found yet.</p></div>
        @endforelse

        @if(count($payments) > 0)
        <div class="total-strip">
            <span>Total Amount Paid</span>
            <strong>₹{{ number_format($totalPaid,2) }}</strong>
        </div>
        @endif
    </div>
</div>
@endsection