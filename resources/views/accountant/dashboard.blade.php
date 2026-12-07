@extends('layouts.app')
@section('content')

<style>

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.dash-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 30px 30px 60px;
    min-height: 100vh;
    background: #e8eaf0;
    color: #0f1117;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative;
    overflow: hidden;
}


.dash-wrap::before {
    content: '';
    position: absolute; top: -120px; right: -80px;
    width: 520px; height: 520px;
    background: radial-gradient(circle, rgba(99,102,241,0.10) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.dash-wrap::after {
    content: '';
    position: absolute; bottom: -100px; left: -60px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(16,185,129,0.07) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}

.dash-wrap > * { position: relative; z-index: 1; }

/* ── TOPBAR ── */
.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 36px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 6px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 36px; font-weight: 400; color: #1e2235;
    line-height: 1.1; letter-spacing: -0.5px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right {
    display: flex; flex-direction: column; align-items: flex-end; gap: 4px;
}
.live-dot {
    display: flex; align-items: center; gap: 6px;
    font-size: 12px; color: #7c849e;
}
.live-dot::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 8px rgba(16,185,129,0.5);
    animation: pulse 2s ease infinite;
}
.date-text { font-size: 13px; color: #9ca3af; font-weight: 500; }

.hero-section {
    background: #ffffff;
    border: 1px solid rgba(99,102,241,0.15);
    border-radius: 20px;
    padding: 32px 36px;
    margin-bottom: 20px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 24px; flex-wrap: wrap;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both;
    position: relative; overflow: hidden;
    box-shadow: 0 4px 24px rgba(99,102,241,0.07);
}
.hero-section::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(99,102,241,0.08) 0%, transparent 70%);
    border-radius: 50%;
}
.hero-left .hero-label {
    font-size: 11.5px; font-weight: 600; letter-spacing: 0.12em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 8px;
}
.hero-left .hero-value {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 52px; font-weight: 400; line-height: 1;
    color: #1e2235; letter-spacing: -1px;
}
.hero-left .hero-value .sym { font-size: 28px; color: #6366f1; vertical-align: super; margin-right: 4px; }
.hero-left .hero-sub { font-size: 12.5px; color: #9ca3af; margin-top: 8px; }

.hero-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 20px; border-radius: 40px;
    font-size: 13px; font-weight: 700; letter-spacing: 0.02em;
}
.badge-profit {
    background: rgba(16,185,129,0.10);
    color: #059669; border: 1px solid rgba(16,185,129,0.25);
}
.badge-loss {
    background: rgba(239,68,68,0.10);
    color: #dc2626; border: 1px solid rgba(239,68,68,0.25);
}
.badge-profit::before { content: '↑ '; }
.badge-loss::before   { content: '↓ '; }

.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}
.stat-card {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px;
    padding: 22px 20px;
    position: relative; overflow: hidden;
    cursor: default;
    transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.stat-card:hover {
    border-color: rgba(99,102,241,0.2);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(99,102,241,0.10);
}
.stat-card:nth-child(1) { animation-delay: 0.15s; }
.stat-card:nth-child(2) { animation-delay: 0.20s; }
.stat-card:nth-child(3) { animation-delay: 0.25s; }
.stat-card:nth-child(4) { animation-delay: 0.30s; }

.stat-card .sc-glow {
    position: absolute; top: -30px; right: -30px;
    width: 100px; height: 100px; border-radius: 50%;
    opacity: 0.4; pointer-events: none;
}
.sc-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; margin-bottom: 14px;
}
.sc-label {
    font-size: 11px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 6px;
}
.sc-value {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 26px; font-weight: 400; color: #1e2235;
    letter-spacing: -0.5px; line-height: 1;
}
.sc-value .sym { font-size: 15px; color: #9ca3af; margin-right: 2px; }
.sc-change {
    font-size: 11.5px; margin-top: 8px;
    display: flex; align-items: center; gap: 4px;
}

.card-indigo .sc-icon { background: rgba(99,102,241,0.10); color: #6366f1; }
.card-indigo .sc-glow { background: radial-gradient(circle, rgba(99,102,241,0.15), transparent); }
.card-green  .sc-icon { background: rgba(16,185,129,0.10); color: #059669; }
.card-green  .sc-glow { background: radial-gradient(circle, rgba(16,185,129,0.15), transparent); }
.card-amber  .sc-icon { background: rgba(245,158,11,0.10); color: #d97706; }
.card-amber  .sc-glow { background: radial-gradient(circle, rgba(245,158,11,0.15), transparent); }
.card-red    .sc-icon { background: rgba(239,68,68,0.10); color: #dc2626; }
.card-red    .sc-glow { background: radial-gradient(circle, rgba(239,68,68,0.15), transparent); }

.bottom-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.breakdown-card {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 24px 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.35s both;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.bc-title {
    font-size: 11.5px; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 20px;
    display: flex; align-items: center; gap: 8px;
}
.bc-title::before {
    content: ''; width: 4px; height: 14px;
    background: #6366f1; border-radius: 2px;
}
.breakdown-row {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 14px;
}
.br-label { font-size: 13px; color: #6b7280; flex: 1; }
.br-bar-wrap { flex: 2; height: 6px; background: #f0f2f9; border-radius: 3px; overflow: hidden; }
.br-bar { height: 100%; border-radius: 3px; transition: width 1s cubic-bezier(0.16,1,0.3,1); }
.br-val { font-size: 13px; font-weight: 600; color: #1e2235; min-width: 90px; text-align: right; }

.quick-card {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 24px 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.40s both;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.quick-grid { display: flex; flex-direction: column; gap: 14px; }
.quick-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 13px 16px;
    background: #f8f9fc;
    border: 1px solid rgba(0,0,0,0.05);
    border-radius: 11px;
    transition: background 0.18s;
}
.quick-item:hover { background: #f0f2f9; }
.qi-left { display: flex; align-items: center; gap: 10px; }
.qi-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; font-size: 14px;
}
.qi-label { font-size: 13px; color: #6b7280; font-weight: 500; }
.qi-value { font-size: 14px; font-weight: 700; color: #1e2235; }

.profit-meter {
    margin-top: 20px;
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 24px 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.45s both;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.pm-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 18px;
}
.pm-title {
    font-size: 11.5px; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af;
    display: flex; align-items: center; gap: 8px;
}
.pm-title::before {
    content: ''; width: 4px; height: 14px;
    background: #10b981; border-radius: 2px;
}
.pm-pct {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 22px; color: #059669; letter-spacing: -0.5px;
}
.pm-bar-track {
    height: 10px; background: #f0f2f9;
    border-radius: 5px; overflow: hidden;
}
.pm-bar-fill {
    height: 100%; border-radius: 5px;
    background: linear-gradient(90deg, #10b981, #34d399);
    box-shadow: 0 0 10px rgba(16,185,129,0.25);
    transition: width 1.2s cubic-bezier(0.16,1,0.3,1);
}
.pm-labels {
    display: flex; justify-content: space-between;
    margin-top: 8px; font-size: 11px; color: #c0c4d0;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.6; transform: scale(1.3); }
}

@media (max-width: 900px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
    .bottom-row { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
    .dash-wrap { padding: 20px 16px 48px; }
    .stat-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .topbar-left h1 { font-size: 26px; }
    .hero-left .hero-value { font-size: 36px; }
}
</style>

<div class="dash-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Accountant Portal</div>
            <h1>Financial <em>Dashboard</em></h1>
        </div>
        <div class="topbar-right">
            <div class="date-text">{{ now()->format('D, d M Y') }}</div>
        </div>
    </div>

    @php
        $profitPct    = $totalRevenue > 0 ? round(($netProfit / $totalRevenue) * 100, 1) : 0;
        $isProfit     = $netProfit >= 0;
        $collectedPct = $totalRevenue > 0 ? min(100, round(($totalPaid     / $totalRevenue) * 100)) : 0;
        $expensePct   = $totalRevenue > 0 ? min(100, round(($totalExpenses / $totalRevenue) * 100)) : 0;
        $pendingPct   = $totalRevenue > 0 ? min(100, round(($totalPending  / $totalRevenue) * 100)) : 0;
    @endphp

    <div class="hero-section">
        <div class="hero-left">
            <div class="hero-label">Net Profit / Loss</div>
            <div class="hero-value">
                <span class="sym">₹</span>{{ number_format(abs($netProfit), 2) }}
            </div>
            <div class="hero-sub">After all expenses and deductions</div>
        </div>
        <div>
            <div class="hero-badge {{ $isProfit ? 'badge-profit' : 'badge-loss' }}">
                {{ $isProfit ? 'Profitable' : 'Net Loss' }} · {{ abs($profitPct) }}% margin
            </div>
        </div>
    </div>

    <div class="stat-grid">

        <div class="stat-card card-indigo">
            <div class="sc-glow"></div>
            <div class="sc-icon">🧾</div>
            <div class="sc-label">Total Invoices</div>
            <div class="sc-value">{{ $totalInvoices }}</div>
            <div class="sc-change" style="color:#6366f1;">↗ All time</div>
        </div>

        <div class="stat-card card-green">
            <div class="sc-glow"></div>
            <div class="sc-icon">💰</div>
            <div class="sc-label">Total Revenue</div>
            <div class="sc-value"><span class="sym">₹</span>{{ number_format($totalRevenue, 2) }}</div>
            <div class="sc-change" style="color:#059669;">Billed amount</div>
        </div>

        <div class="stat-card card-amber">
            <div class="sc-glow"></div>
            <div class="sc-icon">⏳</div>
            <div class="sc-label">Pending Amount</div>
            <div class="sc-value"><span class="sym">₹</span>{{ number_format($totalPending, 2) }}</div>
            <div class="sc-change" style="color:#d97706;">Outstanding</div>
        </div>

        <div class="stat-card card-red">
            <div class="sc-glow"></div>
            <div class="sc-icon">📤</div>
            <div class="sc-label">Total Expenses</div>
            <div class="sc-value"><span class="sym">₹</span>{{ number_format($totalExpenses, 2) }}</div>
            <div class="sc-change" style="color:#dc2626;">Operating costs</div>
        </div>

    </div>

    <div class="bottom-row">

        <div class="breakdown-card">
            <div class="bc-title">Revenue Breakdown</div>

            <div class="breakdown-row">
                <span class="br-label">Collected</span>
                <div class="br-bar-wrap">
                    <div class="br-bar" style="width:{{ $collectedPct }}%; background:linear-gradient(90deg,#10b981,#34d399);"></div>
                </div>
                <span class="br-val" style="color:#059669;">₹{{ number_format($totalPaid, 2) }}</span>
            </div>

            <div class="breakdown-row">
                <span class="br-label">Pending</span>
                <div class="br-bar-wrap">
                    <div class="br-bar" style="width:{{ $pendingPct }}%; background:linear-gradient(90deg,#f59e0b,#fbbf24);"></div>
                </div>
                <span class="br-val" style="color:#d97706;">₹{{ number_format($totalPending, 2) }}</span>
            </div>

            <div class="breakdown-row">
                <span class="br-label">Expenses</span>
                <div class="br-bar-wrap">
                    <div class="br-bar" style="width:{{ $expensePct }}%; background:linear-gradient(90deg,#ef4444,#f87171);"></div>
                </div>
                <span class="br-val" style="color:#dc2626;">₹{{ number_format($totalExpenses, 2) }}</span>
            </div>

            <div class="breakdown-row">
                <span class="br-label">Net Profit</span>
                <div class="br-bar-wrap">
                    <div class="br-bar" style="width:{{ max(0,$profitPct) }}%; background:linear-gradient(90deg,#6366f1,#818cf8);"></div>
                </div>
                <span class="br-val" style="color:#6366f1;">₹{{ number_format($netProfit, 2) }}</span>
            </div>
        </div>

        <div class="quick-card">
            <div class="bc-title">Quick Stats</div>
            <div class="quick-grid">
                <div class="quick-item">
                    <div class="qi-left">
                        <div class="qi-icon" style="background:rgba(16,185,129,0.10);color:#059669;">✅</div>
                        <span class="qi-label">Amount Received</span>
                    </div>
                    <span class="qi-value" style="color:#059669;">₹{{ number_format($totalPaid, 2) }}</span>
                </div>
                <div class="quick-item">
                    <div class="qi-left">
                        <div class="qi-icon" style="background:rgba(99,102,241,0.10);color:#6366f1;">📊</div>
                        <span class="qi-label">Collection Rate</span>
                    </div>
                    <span class="qi-value" style="color:#6366f1;">{{ $collectedPct }}%</span>
                </div>
                <div class="quick-item">
                    <div class="qi-left">
                        <div class="qi-icon" style="background:rgba(245,158,11,0.10);color:#d97706;">🔄</div>
                        <span class="qi-label">Avg Invoice Value</span>
                    </div>
                    <span class="qi-value">
                        ₹{{ $totalInvoices > 0 ? number_format($totalRevenue / $totalInvoices, 2) : '0.00' }}
                    </span>
                </div>
                <div class="quick-item">
                    <div class="qi-left">
                        <div class="qi-icon" style="background:rgba(239,68,68,0.10);color:#dc2626;">⚠</div>
                        <span class="qi-label">Expense Ratio</span>
                    </div>
                    <span class="qi-value" style="color:#dc2626;">{{ $expensePct }}%</span>
                </div>
            </div>
        </div>

    </div>

    <div class="profit-meter">
        <div class="pm-header">
            <div class="pm-title">Profit Margin Meter</div>
            <div class="pm-pct">{{ $profitPct }}%</div>
        </div>
        <div class="pm-bar-track">
            <div class="pm-bar-fill" style="width:{{ max(0, $profitPct) }}%;"></div>
        </div>
        <div class="pm-labels">
            <span>0%</span>
            <span>25%</span>
            <span>50%</span>
            <span>75%</span>
            <span>100%</span>
        </div>
    </div>

</div>
@endsection