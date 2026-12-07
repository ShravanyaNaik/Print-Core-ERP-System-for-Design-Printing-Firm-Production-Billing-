@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.recon-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 30px 30px 60px;
    min-height: 100vh;
    background: #e8eaf0;
    color: #0f1117;

    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);

    position: relative;
    overflow: hidden;
}

/* Ambient blobs */
.recon-wrap::before {
    content: '';
    position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.09) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.recon-wrap::after {
    content: '';
    position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}

.recon-inner {
    position: relative;
    z-index: 1;
    width: 100%;
    padding: 0;
}

.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 32px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 6px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 34px; font-weight: 400; color: #1e2235;
    line-height: 1.1; letter-spacing: -0.5px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right { display: flex; align-items: center; gap: 10px; }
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

.summary-strip {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
    margin-bottom: 28px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.08s both;
}
.strip-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px;
    padding: 18px 16px;
    position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.strip-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.09); }
.strip-card .sc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.strip-card .sc-label {
    font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 6px;
}
.strip-card .sc-val {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 22px; color: #1e2235; letter-spacing: -0.4px; line-height: 1;
}
.strip-card .sc-val .sym { font-size: 13px; color: #9ca3af; margin-right: 1px; }
.strip-card .sc-sub { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

.filter-bar {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.14s both;
}
.search-box {
    flex: 1; position: relative;
}
.search-box input {
    width: 100%; padding: 10px 16px 10px 40px;
    background: #fff; border: 1px solid rgba(0,0,0,0.08);
    border-radius: 11px; font-size: 13.5px; color: #1e2235;
    font-family: 'DM Sans', sans-serif;
    outline: none; transition: border-color 0.2s, box-shadow 0.2s;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
}
.search-box input:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,0.10); }
.search-box input::placeholder { color: #b0b5c4; }
.search-box .search-icon {
    position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
    font-size: 15px; color: #b0b5c4; pointer-events: none;
}
.filter-btn {
    display: flex; align-items: center; gap: 6px;
    padding: 10px 18px; border-radius: 11px;
    font-size: 13px; font-weight: 600; cursor: pointer;
    border: 1px solid rgba(0,0,0,0.08); background: #fff;
    color: #6b7280; font-family: 'DM Sans', sans-serif;
    transition: all 0.18s; box-shadow: 0 1px 6px rgba(0,0,0,0.04);
}
.filter-btn:hover { border-color: #818cf8; color: #6366f1; background: rgba(99,102,241,0.04); }
.filter-btn.active { background: #6366f1; color: #fff; border-color: #6366f1; }

.invoice-list { display: flex; flex-direction: column; gap: 16px; }

.inv-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 14px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
    transition: box-shadow 0.25s, transform 0.25s;
}
.inv-card:hover { box-shadow: 0 8px 32px rgba(99,102,241,0.10); transform: translateY(-2px); }

.inv-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px 18px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    gap: 16px; flex-wrap: wrap;
}
.inv-id-block { display: flex; align-items: center; gap: 12px; }
.inv-avatar {
    width: 42px; height: 42px; border-radius: 12px;
    background: rgba(99,102,241,0.10);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.inv-title { font-size: 15px; font-weight: 700; color: #1e2235; }
.inv-meta { font-size: 12px; color: #9ca3af; margin-top: 2px; }

.inv-status {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 14px; border-radius: 30px;
    font-size: 12px; font-weight: 700; letter-spacing: 0.03em;
}
.status-paid    { background: rgba(16,185,129,0.10); color: #059669; border: 1px solid rgba(16,185,129,0.2); }
.status-partial { background: rgba(245,158,11,0.10); color: #d97706; border: 1px solid rgba(245,158,11,0.2); }
.status-unpaid  { background: rgba(239,68,68,0.10);  color: #dc2626; border: 1px solid rgba(239,68,68,0.2); }
.status-paid::before    { content: '●'; font-size: 7px; }
.status-partial::before { content: '●'; font-size: 7px; }
.status-unpaid::before  { content: '●'; font-size: 7px; }

.inv-amounts {
    display: grid; grid-template-columns: repeat(4, 1fr);
    padding: 18px 24px;
    gap: 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.amt-block { padding: 0 16px; }
.amt-block:first-child { padding-left: 0; }
.amt-block + .amt-block { border-left: 1px solid rgba(0,0,0,0.06); }
.amt-label {
    font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #b0b5c4; margin-bottom: 5px;
}
.amt-val {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 20px; color: #1e2235; letter-spacing: -0.3px;
}
.amt-val.green { color: #059669; }
.amt-val.amber { color: #d97706; }
.amt-val.red   { color: #dc2626; }
.amt-val .sym  { font-size: 12px; color: #b0b5c4; margin-right: 1px; }

.inv-progress-wrap { padding: 14px 24px; border-bottom: 1px solid rgba(0,0,0,0.05); }
.progress-label {
    display: flex; justify-content: space-between;
    font-size: 11.5px; color: #9ca3af; margin-bottom: 6px;
}
.progress-track {
    height: 7px; background: #f0f2f9; border-radius: 4px; overflow: hidden;
}
.progress-fill {
    height: 100%; border-radius: 4px;
    transition: width 1s cubic-bezier(0.16,1,0.3,1);
}

.inv-payments { padding: 18px 24px; }
.payments-title {
    font-size: 11px; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: #b0b5c4;
    margin-bottom: 14px; display: flex; align-items: center; gap: 8px;
}
.payments-title::before {
    content: ''; width: 3px; height: 12px;
    background: #6366f1; border-radius: 2px;
}
.pay-timeline { display: flex; flex-direction: column; gap: 0; }
.pay-row {
    display: flex; align-items: center; gap: 14px;
    padding: 10px 0;
    border-bottom: 1px dashed rgba(0,0,0,0.06);
    position: relative;
}
.pay-row:last-child { border-bottom: none; }
.pay-dot {
    width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
}
.pay-info { flex: 1; }
.pay-method { font-size: 13px; font-weight: 600; color: #1e2235; }
.pay-date   { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }
.pay-ref    { font-size: 11px; color: #b0b5c4; font-style: italic; }
.pay-amount {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 18px; color: #059669; letter-spacing: -0.3px;
}
.pay-amount .sym { font-size: 11px; color: #9ca3af; }

.no-payments {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 16px; background: #f8f9fc;
    border-radius: 10px; border: 1px dashed rgba(0,0,0,0.08);
    font-size: 13px; color: #b0b5c4; font-style: italic;
}

.method-cash   { background: rgba(16,185,129,0.10); }
.method-upi    { background: rgba(99,102,241,0.10); }
.method-card   { background: rgba(245,158,11,0.10); }
.method-bank   { background: rgba(59,130,246,0.10); }
.method-cheque { background: rgba(139,92,246,0.10); }
.method-other  { background: rgba(107,114,128,0.10); }

.empty-state {
    text-align: center; padding: 80px 20px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.2s both;
}
.empty-icon { font-size: 52px; margin-bottom: 16px; }
.empty-title { font-size: 20px; font-weight: 700; color: #1e2235; margin-bottom: 8px; }
.empty-sub { font-size: 14px; color: #9ca3af; }

.results-info {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 14px; padding: 0 2px;
    font-size: 12.5px; color: #9ca3af;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.18s both;
}
.results-info strong { color: #1e2235; }

@keyframes slideDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeUp    { from { opacity:0; transform:translateY(18px);  } to { opacity:1; transform:translateY(0); } }
@keyframes pulse     { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:0.6; transform:scale(1.3); } }

.inv-card:nth-child(1)  { animation-delay: 0.20s; }
.inv-card:nth-child(2)  { animation-delay: 0.26s; }
.inv-card:nth-child(3)  { animation-delay: 0.32s; }
.inv-card:nth-child(4)  { animation-delay: 0.38s; }
.inv-card:nth-child(5)  { animation-delay: 0.44s; }
.inv-card:nth-child(6)  { animation-delay: 0.50s; }
.inv-card:nth-child(n+7){ animation-delay: 0.54s; }

@media (max-width: 900px) {
    .summary-strip { grid-template-columns: repeat(3, 1fr); }
    .inv-amounts   { grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .amt-block + .amt-block { border-left: none; border-top: 1px solid rgba(0,0,0,0.06); padding-top: 14px; }
}
@media (max-width: 580px) {
    .recon-inner { padding: 24px 16px 0; }
    .summary-strip { grid-template-columns: repeat(2, 1fr); }
    .topbar-left h1 { font-size: 26px; }
    .filter-bar { flex-wrap: wrap; }
}
</style>

<div class="recon-wrap">
<div class="recon-inner">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Accountant Portal</div>
            <h1>Payment <em>Reconciliation</em></h1>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
            <a href="{{ url()->previous() }}" class="filter-btn" style="text-decoration:none;">
                ← Back
            </a>
        </div>
    </div>

    @php
        $totalInvoiceCount  = $invoices->count();
        $totalBilled        = $invoices->sum('final_amount');
        $totalPaidSum       = $invoices->sum('paid_amount');
        $totalBalanceSum    = $invoices->sum('balance');
        $paidCount          = $invoices->filter(fn($i) => $i->balance <= 0)->count();
        $partialCount       = $invoices->filter(fn($i) => $i->paid_amount > 0 && $i->balance > 0)->count();
        $unpaidCount        = $invoices->filter(fn($i) => $i->paid_amount <= 0)->count();
        $overallPct         = $totalBilled > 0 ? min(100, round(($totalPaidSum / $totalBilled) * 100)) : 0;
    @endphp

    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Total Invoices</div>
            <div class="sc-val">{{ $totalInvoiceCount }}</div>
            <div class="sc-sub">All records</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#3b82f6;"></div>
            <div class="sc-label">Total Billed</div>
            <div class="sc-val"><span class="sym">₹</span>{{ number_format($totalBilled, 2) }}</div>
            <div class="sc-sub">Invoiced amount</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Total Collected</div>
            <div class="sc-val" style="color:#059669;"><span class="sym" style="color:#9ca3af;">₹</span>{{ number_format($totalPaidSum, 2) }}</div>
            <div class="sc-sub">{{ $overallPct }}% collected</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Outstanding</div>
            <div class="sc-val" style="color:#d97706;"><span class="sym" style="color:#9ca3af;">₹</span>{{ number_format($totalBalanceSum, 2) }}</div>
            <div class="sc-sub">Pending dues</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Status Split</div>
            <div class="sc-val" style="font-size:14px; display:flex; gap:8px; margin-top:4px;">
                <span style="color:#059669; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:700;">{{ $paidCount }} Paid</span>
                <span style="color:#d97706; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:700;">{{ $partialCount }} Part</span>
                <span style="color:#dc2626; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:700;">{{ $unpaidCount }} Due</span>
            </div>
            <div class="sc-sub">Invoice breakdown</div>
        </div>
    </div>

    <div class="filter-bar">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="inv-search" placeholder="Search invoice ID, amount, payment method…" />
        </div>
        <button class="filter-btn active" data-filter="all"    onclick="filterCards(this,'all')">All</button>
        <button class="filter-btn"        data-filter="paid"   onclick="filterCards(this,'paid')">✅ Paid</button>
        <button class="filter-btn"        data-filter="partial" onclick="filterCards(this,'partial')">⏳ Partial</button>
        <button class="filter-btn"        data-filter="unpaid" onclick="filterCards(this,'unpaid')">❌ Unpaid</button>
    </div>

    <div class="results-info">
        <span>Showing <strong>{{ $totalInvoiceCount }}</strong> invoice{{ $totalInvoiceCount != 1 ? 's' : '' }}</span>
        <span>Overall collection: <strong style="color:#059669;">{{ $overallPct }}%</strong></span>
    </div>

    @if($invoices->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🧾</div>
            <div class="empty-title">No invoices found</div>
            <div class="empty-sub">There are no payment records to reconcile yet.</div>
        </div>
    @else
        <div class="invoice-list" id="invoice-list">
        @foreach($invoices as $inv)
            @php
                $paid       = floatval($inv->paid_amount ?? 0);
                $total      = floatval($inv->final_amount ?? 0);
                $balance    = floatval($inv->balance ?? ($total - $paid));
                $paidPct    = $total > 0 ? min(100, round(($paid / $total) * 100)) : 0;
                $payments   = $inv->payments ?? collect();
                $payCount   = is_countable($payments) ? count($payments) : 0;

                if ($balance <= 0)          { $statusClass = 'status-paid';    $statusLabel = 'Fully Paid';  $filterKey = 'paid'; }
                elseif ($paid > 0)          { $statusClass = 'status-partial'; $statusLabel = 'Partial';     $filterKey = 'partial'; }
                else                        { $statusClass = 'status-unpaid';  $statusLabel = 'Unpaid';      $filterKey = 'unpaid'; }

                if ($balance <= 0)      { $barColor = 'linear-gradient(90deg,#10b981,#34d399)'; }
                elseif ($paid > 0)      { $barColor = 'linear-gradient(90deg,#f59e0b,#fbbf24)'; }
                else                    { $barColor = 'linear-gradient(90deg,#ef4444,#f87171)'; }
            @endphp

            <div class="inv-card" data-status="{{ $filterKey }}" data-search="invoice #{{ $inv->id }} {{ $total }} {{ $paid }}">

                <div class="inv-header">
                    <div class="inv-id-block">
                        <div class="inv-avatar">🧾</div>
                        <div>
                            <div class="inv-title">Invoice #{{ str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</div>
                            <div class="inv-meta">
                                {{ $payCount }} payment{{ $payCount != 1 ? 's' : '' }} recorded
                                @if(isset($inv->created_at)) · {{ \Carbon\Carbon::parse($inv->created_at)->format('d M Y') }} @endif
                                @if(isset($inv->client_name)) · {{ $inv->client_name }} @endif
                            </div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        @if(isset($inv->due_date))
                            <span style="font-size:11.5px; color:#9ca3af;">
                                Due: {{ \Carbon\Carbon::parse($inv->due_date)->format('d M Y') }}
                            </span>
                        @endif
                        <span class="inv-status {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                </div>

                <div class="inv-amounts">
                    <div class="amt-block">
                        <div class="amt-label">Invoice Total</div>
                        <div class="amt-val"><span class="sym">₹</span>{{ number_format($total, 2) }}</div>
                    </div>
                    <div class="amt-block">
                        <div class="amt-label">Amount Paid</div>
                        <div class="amt-val green"><span class="sym">₹</span>{{ number_format($paid, 2) }}</div>
                    </div>
                    <div class="amt-block">
                        <div class="amt-label">Balance Due</div>
                        <div class="amt-val {{ $balance > 0 ? ($paid > 0 ? 'amber' : 'red') : 'green' }}">
                            <span class="sym">₹</span>{{ number_format(abs($balance), 2) }}
                        </div>
                    </div>
                    <div class="amt-block">
                        <div class="amt-label">Collected</div>
                        <div class="amt-val {{ $paidPct >= 100 ? 'green' : ($paidPct > 0 ? 'amber' : 'red') }}">
                            {{ $paidPct }}%
                        </div>
                    </div>
                </div>

                <div class="inv-progress-wrap">
                    <div class="progress-label">
                        <span>Collection progress</span>
                        <span>₹{{ number_format($paid, 2) }} of ₹{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width:{{ $paidPct }}%; background:{{ $barColor }};"></div>
                    </div>
                </div>

                <div class="inv-payments">
                    <div class="payments-title">Payment History</div>

                    @if($payCount === 0)
                        <div class="no-payments">
                            <span>💸</span> No payments recorded for this invoice yet.
                        </div>
                    @else
                        <div class="pay-timeline">
                        @foreach($payments as $idx => $pay)
                            @php
                                $method = strtolower($pay->payment_method ?? 'other');
                                $methodClass = match(true) {
                                    str_contains($method,'cash')   => 'method-cash',
                                    str_contains($method,'upi')    => 'method-upi',
                                    str_contains($method,'card')   => 'method-card',
                                    str_contains($method,'bank') || str_contains($method,'neft') || str_contains($method,'rtgs') || str_contains($method,'imps') => 'method-bank',
                                    str_contains($method,'cheque') || str_contains($method,'check') => 'method-cheque',
                                    default                        => 'method-other',
                                };
                                $methodIcon = match(true) {
                                    str_contains($method,'cash')   => '💵',
                                    str_contains($method,'upi')    => '📱',
                                    str_contains($method,'card')   => '💳',
                                    str_contains($method,'bank') || str_contains($method,'neft') || str_contains($method,'rtgs') || str_contains($method,'imps') => '🏦',
                                    str_contains($method,'cheque') || str_contains($method,'check') => '📝',
                                    default                        => '💰',
                                };
                            @endphp
                            <div class="pay-row">
                                <div class="pay-dot {{ $methodClass }}">{{ $methodIcon }}</div>
                                <div class="pay-info">
                                    <div class="pay-method">{{ ucwords($pay->payment_method ?? 'Payment') }}</div>
                                    @if(isset($pay->payment_date))
                                        <div class="pay-date">{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y, h:i A') }}</div>
                                    @endif
                                    @if(isset($pay->reference_number) && $pay->reference_number)
                                        <div class="pay-ref">Ref: {{ $pay->reference_number }}</div>
                                    @endif
                                    @if(isset($pay->notes) && $pay->notes)
                                        <div class="pay-ref">{{ $pay->notes }}</div>
                                    @endif
                                </div>
                                <div class="pay-amount"><span class="sym">₹</span>{{ number_format($pay->amount, 2) }}</div>
                            </div>
                        @endforeach
                        </div>
                    @endif
                </div>

            </div>
        @endforeach
        </div>
    @endif

</div>
</div>

<script>
function filterCards(btn, filter) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.inv-card').forEach(card => {
        const match = filter === 'all' || card.dataset.status === filter;
        card.style.display = match ? '' : 'none';
    });
    updateCount();
}

document.getElementById('inv-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.inv-card').forEach(card => {
        const text = (card.dataset.search || '') + card.innerText.toLowerCase();
        card.style.display = text.includes(q) ? '' : 'none';
    });
    updateCount();
});

function updateCount() {
    const visible = document.querySelectorAll('.inv-card:not([style*="display: none"])').length;
    const info = document.querySelector('.results-info strong');
    if (info) info.textContent = visible;
}
</script>

@endsection