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

/* HERO 3 CARDS */
.hero-row {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 20px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.08s both;
}
.hero-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 22px 20px;
    position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.hero-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.09); }
.hero-card .hc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.hero-card .hc-glow {
    position: absolute; top: -30px; right: -30px;
    width: 100px; height: 100px; border-radius: 50%; opacity: 0.35;
}
.hc-label {
    font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 8px;
}
.hc-value {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 30px; font-weight: 400; letter-spacing: -0.6px; line-height: 1;
}
.hc-value .sym { font-size: 16px; color: #b0b5c4; margin-right: 2px; }
.hc-sub { font-size: 11.5px; color: #b0b5c4; margin-top: 7px; }

.verdict-banner {
    border-radius: 16px; padding: 22px 26px;
    margin-bottom: 20px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 16px; flex-wrap: wrap;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.14s both;
    box-shadow: 0 2px 14px rgba(0,0,0,0.05);
}
.vb-profit {
    background: linear-gradient(135deg,rgba(16,185,129,0.07),rgba(16,185,129,0.02));
    border: 1px solid rgba(16,185,129,0.20);
}
.vb-loss {
    background: linear-gradient(135deg,rgba(239,68,68,0.07),rgba(239,68,68,0.02));
    border: 1px solid rgba(239,68,68,0.20);
}
.vb-label {
    font-size: 11px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; margin-bottom: 6px;
}
.vb-amount {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 40px; font-weight: 400; letter-spacing: -1px; line-height: 1;
}
.vb-sym { font-size: 20px; vertical-align: super; margin-right: 3px; }
.vb-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 20px; border-radius: 40px;
    font-size: 13px; font-weight: 700;
}

.breakdown-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 14px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.20s both;
}

.light-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 24px 22px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.card-section-title {
    font-size: 11px; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af;
    margin-bottom: 18px; display: flex; align-items: center; gap: 8px;
}
.card-section-title .cs-bar {
    display: inline-block; width: 3px; height: 13px;
    border-radius: 2px; flex-shrink: 0;
}

.meter-row { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
.meter-label { font-size: 13px; color: #6b7280; width: 90px; flex-shrink: 0; }
.meter-track {
    flex: 1; height: 7px; background: #f0f2f9;
    border-radius: 4px; overflow: hidden;
}
.meter-fill { height: 100%; border-radius: 4px; }
.meter-val { font-size: 13px; font-weight: 700; min-width: 90px; text-align: right; }

.detail-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 11px 0; border-bottom: 1px solid rgba(0,0,0,0.05);
}
.detail-row:last-child { border-bottom: none; }
.detail-label { font-size: 13px; color: #6b7280; display: flex; align-items: center; gap: 7px; }
.detail-val { font-size: 14px; font-weight: 700; color: #1e2235; }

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

@keyframes slideDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeUp    { from { opacity:0; transform:translateY(18px);  } to { opacity:1; transform:translateY(0); } }
@keyframes pulse     { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:0.6; transform:scale(1.3); } }
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Accountant Portal</div>
            <h1>Profit & <em>Loss Report</em></h1>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
            <a href="{{ url()->previous() }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#6b7280;background:#fff;border:1px solid rgba(0,0,0,0.08);border-radius:10px;text-decoration:none;box-shadow:0 1px 6px rgba(0,0,0,0.04);">
                ← Back
            </a>
        </div>
    </div>

    @php
        $isProfit = $profit >= 0;
        $margin   = $totalIncome > 0 ? round(abs($profit) / $totalIncome * 100, 1) : 0;
        $expRatio = $totalIncome > 0 ? min(100, round($totalExpenses / $totalIncome * 100)) : 0;
        $expPct   = $totalIncome > 0 ? min(100, round($totalExpenses / $totalIncome * 100)) : 0;
        $profPct  = $totalIncome > 0 ? min(100, max(0, round($profit / $totalIncome * 100))) : 0;
    @endphp

    <div class="hero-row">
        <div class="hero-card">
            <div class="hc-accent" style="background:#10b981;"></div>
            <div class="hc-glow" style="background:radial-gradient(circle,rgba(16,185,129,0.25),transparent);"></div>
            <div class="hc-label">Total Income</div>
            <div class="hc-value" style="color:#059669;"><span class="sym">₹</span>{{ number_format($totalIncome, 2) }}</div>
            <div class="hc-sub">Total revenue billed</div>
        </div>
        <div class="hero-card">
            <div class="hc-accent" style="background:#ef4444;"></div>
            <div class="hc-glow" style="background:radial-gradient(circle,rgba(239,68,68,0.20),transparent);"></div>
            <div class="hc-label">Total Expenses</div>
            <div class="hc-value" style="color:#dc2626;"><span class="sym">₹</span>{{ number_format($totalExpenses, 2) }}</div>
            <div class="hc-sub">Operating costs</div>
        </div>
        <div class="hero-card">
            <div class="hc-accent" style="background:#6366f1;"></div>
            <div class="hc-glow" style="background:radial-gradient(circle,rgba(99,102,241,0.20),transparent);"></div>
            <div class="hc-label">Profit Margin</div>
            <div class="hc-value" style="color:#6366f1;">{{ $margin }}%</div>
            <div class="hc-sub">Of income retained</div>
        </div>
    </div>

    <div class="verdict-banner {{ $isProfit ? 'vb-profit' : 'vb-loss' }}">
        <div>
            <div class="vb-label" style="color:{{ $isProfit ? '#059669' : '#dc2626' }};">
                {{ $isProfit ? '📈 Net Profit' : '📉 Net Loss' }}
            </div>
            <div class="vb-amount" style="color:{{ $isProfit ? '#059669' : '#dc2626' }};">
                <span class="vb-sym">₹</span>{{ number_format(abs($profit), 2) }}
            </div>
        </div>
        <div class="vb-badge"
             style="background:rgba({{ $isProfit ? '16,185,129' : '239,68,68' }},0.10);
                    color:{{ $isProfit ? '#059669' : '#dc2626' }};
                    border:1px solid rgba({{ $isProfit ? '16,185,129' : '239,68,68' }},0.22);">
            {{ $isProfit ? '↑ Profitable Business' : '↓ Expenses Exceed Income' }}
        </div>
    </div>

    <div class="breakdown-grid">

        <div class="light-card">
            <div class="card-section-title">
                <span class="cs-bar" style="background:#6366f1;"></span>
                Financial Breakdown
            </div>
            <div class="meter-row">
                <span class="meter-label">Income</span>
                <div class="meter-track">
                    <div class="meter-fill" style="width:100%;background:linear-gradient(90deg,#10b981,#34d399);"></div>
                </div>
                <span class="meter-val" style="color:#059669;">₹{{ number_format($totalIncome, 2) }}</span>
            </div>
            <div class="meter-row">
                <span class="meter-label">Expenses</span>
                <div class="meter-track">
                    <div class="meter-fill" style="width:{{ $expPct }}%;background:linear-gradient(90deg,#ef4444,#f87171);"></div>
                </div>
                <span class="meter-val" style="color:#dc2626;">₹{{ number_format($totalExpenses, 2) }}</span>
            </div>
            <div class="meter-row">
                <span class="meter-label">{{ $isProfit ? 'Profit' : 'Loss' }}</span>
                <div class="meter-track">
                    <div class="meter-fill" style="width:{{ $profPct }}%;background:linear-gradient(90deg,#6366f1,#818cf8);"></div>
                </div>
                <span class="meter-val" style="color:#6366f1;">₹{{ number_format(abs($profit), 2) }}</span>
            </div>
        </div>

        <div class="light-card">
            <div class="card-section-title">
                <span class="cs-bar" style="background:#f59e0b;"></span>
                Key Metrics
            </div>
            <div class="detail-row">
                <span class="detail-label">💰 Gross Income</span>
                <span class="detail-val" style="color:#059669;">₹{{ number_format($totalIncome, 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📤 Total Expenses</span>
                <span class="detail-val" style="color:#dc2626;">₹{{ number_format($totalExpenses, 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📊 Expense Ratio</span>
                <span class="detail-val" style="color:#d97706;">{{ $expRatio }}%</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📈 Profit Margin</span>
                <span class="detail-val" style="color:#6366f1;">{{ $margin }}%</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{ $isProfit ? '✅ Net Profit' : '❌ Net Loss' }}</span>
                <span class="detail-val" style="color:{{ $isProfit ? '#059669' : '#dc2626' }};">
                    ₹{{ number_format(abs($profit), 2) }}
                </span>
            </div>
        </div>

    </div>

</div>
@endsection