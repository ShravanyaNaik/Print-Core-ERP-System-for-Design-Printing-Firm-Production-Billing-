@extends('layouts.app')
@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap');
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
    content: ''; position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.09) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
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
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid rgba(0,0,0,0.08);
    border-radius: 10px; text-decoration: none;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04); transition: all 0.18s;
}
.btn-back:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

/* SUMMARY STRIP */
.summary-strip {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;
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
.sc-val   { font-family: 'Instrument Serif', Georgia, serif; font-size: 24px; color: #1e2235; letter-spacing: -0.4px; line-height: 1; }
.sc-val .sym { font-size: 13px; color: #9ca3af; margin-right: 1px; }
.sc-sub   { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

/* RECEIPT LIST PANEL */
.receipts-panel {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}
.panel-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 20px; border-bottom: 1px solid rgba(0,0,0,0.05);
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.ph-title { font-family: 'Instrument Serif', Georgia, serif; font-size: 15px; color: #1e2235; }
.ph-count {
    margin-left: auto; font-size: 11px; color: #9ca3af;
    background: #f4f5f7; padding: 2px 9px;
    border-radius: 20px; border: 1px solid rgba(0,0,0,0.06);
}

/* RECEIPT CARD — matches Image 2 style */
.receipt-list { display: flex; flex-direction: column; gap: 0; }

.receipt-card {
    display: flex; align-items: center; gap: 16px;
    padding: 18px 20px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    transition: background 0.15s;
    text-decoration: none; color: inherit;
}
.receipt-card:last-child { border-bottom: none; }
.receipt-card:hover { background: #f8f9fc; }

/* Left icon */
.rc-icon {
    width: 46px; height: 46px; border-radius: 12px;
    background: rgba(99,102,241,0.08);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
    border: 1px solid rgba(99,102,241,0.12);
}

/* Middle info */
.rc-info { flex: 1; }
.rc-month {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 17px; font-weight: 400; color: #1e2235;
    letter-spacing: -0.2px; margin-bottom: 3px;
}
.rc-paid-date {
    font-size: 12.5px; color: #7c8394; margin-bottom: 5px;
}
.rc-status {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700;
    border: 1px solid transparent;
}
.rc-status::before {
    content: ''; width: 5px; height: 5px;
    border-radius: 50%; flex-shrink: 0;
}
.s-accepted  { background: #f0fdf4; color: #059669; border-color: #bbf7d0; }
.s-accepted::before  { background: #22c55e; box-shadow: 0 0 4px rgba(34,197,94,0.5); }
.s-pending   { background: #fff7ed; color: #d97706; border-color: #fed7aa; }
.s-pending::before   { background: #f97316; }
.s-rejected  { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
.s-rejected::before  { background: #f43f5e; }

/* Right side */
.rc-right { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; flex-shrink: 0; }
.rc-amount {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 20px; color: #1e2235; letter-spacing: -0.3px;
    line-height: 1;
}
.rc-amount .sym { font-size: 13px; color: #9ca3af; }

/* Download button */
.btn-download {
    display: inline-flex; align-items: center; justify-content: center;
    width: 38px; height: 38px;
    background: #6366f1;
    border-radius: 10px; border: none; cursor: pointer;
    color: #fff; font-size: 16px; text-decoration: none;
    box-shadow: 0 3px 10px rgba(99,102,241,0.30);
    transition: transform 0.2s, box-shadow 0.2s;
    flex-shrink: 0;
}
.btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(99,102,241,0.42);
    color: #fff; text-decoration: none;
}

/* Total footer row */
.total-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 20px;
    background: rgba(16,185,129,0.05);
    border-top: 1px solid rgba(0,0,0,0.05);
}
.total-row span { font-size: 13px; color: #9ca3af; }
.total-row strong {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 22px; color: #059669; letter-spacing: -0.5px;
}

/* EMPTY */
.empty-state { text-align: center; padding: 60px 20px; }
.empty-icon  { font-size: 40px; margin-bottom: 12px; opacity: 0.3; }
.empty-state p { font-size: 13px; color: #b0b5c4; }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

@media (max-width: 640px) {
    .summary-strip { grid-template-columns: 1fr; }
    .rc-amount { display: none; }
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>Payment <em>Receipts</em></h1>
        </div>
        <div class="topbar-right">
            <a href="/customer/dashboard" class="btn-back">← Dashboard</a>
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    {{-- SUMMARY STRIP --}}
    @php
    $totalPaid   = $invoices->sum('paid_amount');
    $payCount    = $invoices->count();
    $lastPayDate = $invoices->sortByDesc('invoice_date')->first()?->invoice_date;
@endphp
    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Total Receipts</div>
            <div class="sc-val">{{ $payCount }}</div>
            <div class="sc-sub">Payment records</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Total Paid</div>
            <div class="sc-val" style="color:#059669;"><span class="sym">₹</span>{{ number_format($totalPaid, 2) }}</div>
            <div class="sc-sub">All time payments</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Last Payment</div>
            <div class="sc-val" style="font-size:16px; color:#d97706;">
                {{ $lastPayDate ? \Carbon\Carbon::parse($lastPayDate)->format('d M Y') : '—' }}
            </div>
            <div class="sc-sub">Most recent</div>
        </div>
    </div>

    {{-- RECEIPTS PANEL --}}
    <div class="receipts-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#6366f1;"></span>
            <span class="ph-title">Payment Receipts</span>
            <span class="ph-count">{{ $payCount }} records</span>
        </div>

        @forelse($invoices as $invoice)
        @php
            $invoiceDate = \Carbon\Carbon::parse($invoice->created_at);
            $monthLabel   = $invoiceDate->format('M-Y');       /* e.g. May-2026 */
            $invoiceDate  = $invoiceDate->format('Y-m-d');     /* e.g. 2026-05-12 */
            $statusText   = $invoice->status ?? 'accepted';
            $statusClass  = match(strtolower($statusText)) {
                'accepted', 'paid', 'completed' => 's-accepted',
                'pending'                        => 's-pending',
                'rejected', 'failed'             => 's-rejected',
                default                          => 's-accepted',
            };

            /* Method icon */
            $m = strtolower($pay->payment_method ?? '');
            $methodIcon = match(true) {
                str_contains($m,'cash')           => '💵',
                str_contains($m,'upi')            => '📱',
                str_contains($m,'card')           => '💳',
                str_contains($m,'bank')||str_contains($m,'neft') => '🏦',
                str_contains($m,'cheque')         => '📝',
                default                           => '🧾',
            };
        @endphp

        <div class="receipt-list">
            <div class="receipt-card">

                {{-- Icon --}}
                <div class="rc-icon">{{ $methodIcon }}</div>

                {{-- Info --}}
                <div class="rc-info">
                    <div class="rc-month">{{ $monthLabel }}</div>
                    <div class="rc-paid-date">Paid on: {{ $invoiceDate }}</div>
                    <span class="rc-status {{ $statusClass }}">{{ $statusText }}</span>
                </div>

                {{-- Amount + Download --}}
                <div class="rc-right">
                    <div class="rc-amount"><span class="sym">₹</span>{{ number_format($invoice->paid_amount, 2) }}</div>
                    <a href="{{ route('billing.exportpdf', $invoice->id) }}"
                       class="btn-download"
                       title="Download Receipt"
                       target="_blank">
                        ⬇
                    </a>
                </div>

            </div>
        </div>

        @empty
        <div class="empty-state">
            <div class="empty-icon">💳</div>
            <p>No payment receipts found yet.</p>
        </div>
        @endforelse

        @if($payCount > 0)
        <div class="total-row">
            <span>Total Amount Paid</span>
            <strong>₹{{ number_format($totalPaid, 2) }}</strong>
        </div>
        @endif

    </div>

</div>
@endsection