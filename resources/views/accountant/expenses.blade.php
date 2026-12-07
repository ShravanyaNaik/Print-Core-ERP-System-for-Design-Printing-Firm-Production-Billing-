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
    margin-bottom: 28px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 5px;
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
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 24px;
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
.sc-label {
    font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 6px;
}
.sc-val {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 24px; color: #1e2235; letter-spacing: -0.4px; line-height: 1;
}
.sc-val .sym { font-size: 13px; color: #9ca3af; margin-right: 1px; }
.sc-sub { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

.main-grid {
    display: grid; grid-template-columns: 360px 1fr;
    gap: 18px; align-items: start;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}

.light-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: box-shadow 0.2s;
}
.light-card:hover { box-shadow: 0 6px 24px rgba(99,102,241,0.08); }
.light-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 20px; border-bottom: 1px solid rgba(0,0,0,0.05);
}
.lch-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.lch-title {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 14px; color: #1e2235;
}
.lch-count {
    margin-left: auto; font-size: 11px; color: #9ca3af;
    background: #f4f5f7; padding: 2px 9px;
    border-radius: 20px; border: 1px solid rgba(0,0,0,0.06);
}
.light-card-body { padding: 22px 20px; }

.field-group { display: flex; flex-direction: column; margin-bottom: 18px; }
.field-label {
    font-size: 11.5px; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase; color: #9ca3af;
    margin-bottom: 7px; display: flex; align-items: center; gap: 6px;
}
.field-input, .field-select, .field-date {
    width: 100%; padding: 10px 14px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px;
    color: #1e2235; background: #f8f9fc;
    border: 1.5px solid rgba(0,0,0,0.08); border-radius: 10px;
    outline: none; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.field-input:focus, .field-select:focus, .field-date:focus {
    border-color: #6366f1; background: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
}
.field-input::placeholder { color: #c4cad4; }
.field-select { cursor: pointer; }
.field-date { cursor: pointer; }

.amount-wrap { position: relative; }
.amount-prefix {
    position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
    font-size: 14px; font-weight: 600; color: #9ca3af; pointer-events: none;
}
.amount-wrap .field-input { padding-left: 28px; }

.btn-submit {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 12px 24px; font-family: 'DM Sans', sans-serif;
    font-size: 13.5px; font-weight: 700; color: #fff;
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    border: none; border-radius: 10px; cursor: pointer; width: 100%;
    box-shadow: 0 4px 14px rgba(99,102,241,0.30);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.40); }

.exp-table { width: 100%; border-collapse: collapse; }
.exp-table thead tr { background: #f9fafb; border-bottom: 1px solid rgba(0,0,0,0.06); }
.exp-table th {
    padding: 10px 14px; text-align: left;
    font-size: 10.5px; font-weight: 600; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.07em;
}
.exp-table td {
    padding: 13px 14px; border-bottom: 1px solid rgba(0,0,0,0.04);
    font-size: 13px; color: #6b7280; vertical-align: middle;
}
.exp-table tr:last-child td { border-bottom: none; }
.exp-table tbody tr { transition: background 0.15s; }
.exp-table tbody tr:hover td { background: #f8f9fc; }

.exp-title { font-weight: 500; color: #1e2235; }
.exp-amt   { font-weight: 700; font-size: 14px; color: #dc2626; }
.exp-date  { font-size: 12px; color: #9ca3af; }

.id-badge {
    display: inline-block; font-size: 11px; font-weight: 600;
    color: #9ca3af; background: #f4f5f7;
    padding: 2px 8px; border-radius: 20px; border: 1px solid rgba(0,0,0,0.06);
}

.cat-tag {
    display: inline-block; padding: 2px 9px; border-radius: 20px;
    font-size: 11px; font-weight: 600;
    background: rgba(99,102,241,0.08); color: #6366f1;
    border: 1px solid rgba(99,102,241,0.15);
}

.total-strip {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 16px;
    background: rgba(220,38,38,0.05);
    border: 1px solid rgba(220,38,38,0.14);
    border-radius: 10px; margin: 12px 20px 20px;
}
.total-strip span { font-size: 13px; color: #9ca3af; }
.total-strip strong {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 22px; color: #dc2626; letter-spacing: -0.5px;
}

.empty-state { text-align: center; padding: 44px 20px; }
.empty-icon  { font-size: 36px; margin-bottom: 10px; opacity: 0.35; }
.empty-state p { font-size: 13px; color: #b0b5c4; }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

@media (max-width: 860px) {
    .main-grid { grid-template-columns: 1fr; }
    .summary-strip { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Accountant Portal</div>
            <h1>Expense <em>Tracking</em></h1>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    @php
        $totalCount  = $expenses->count();
        $totalAmount = $expenses->sum('amount');
        $avgAmount   = $totalCount > 0 ? $totalAmount / $totalCount : 0;
    @endphp
    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Total Entries</div>
            <div class="sc-val">{{ $totalCount }}</div>
            <div class="sc-sub">Expenses recorded</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#ef4444;"></div>
            <div class="sc-label">Total Spent</div>
            <div class="sc-val" style="color:#dc2626;"><span class="sym">₹</span>{{ number_format($totalAmount, 2) }}</div>
            <div class="sc-sub">All time expenses</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Avg per Entry</div>
            <div class="sc-val" style="color:#d97706;"><span class="sym">₹</span>{{ number_format($avgAmount, 2) }}</div>
            <div class="sc-sub">Average expense</div>
        </div>
    </div>

    <div class="main-grid">

        <div class="light-card">
            <div class="light-card-head">
                <span class="lch-dot" style="background:#6366f1;"></span>
                <span class="lch-title">Add New Expense</span>
            </div>
            <div class="light-card-body">
                <form method="POST" action="{{ route('accountant.storeExpense') }}">
                    @csrf
                    <div class="field-group">
                        <div class="field-label">📝 Expense Name</div>
                        <input type="text" name="title" class="field-input"
                               placeholder="e.g. Office Rent" required>
                    </div>
                    <div class="field-group">
                        <div class="field-label">💰 Amount</div>
                        <div class="amount-wrap">
                            <span class="amount-prefix">₹</span>
                            <input type="number" name="amount" class="field-input"
                                   placeholder="0.00" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="field-group">
                        <div class="field-label">📅 Date</div>
                        <input type="date" name="date" class="field-date" required>
                    </div>
                    <div class="field-group" style="margin-bottom:20px;">
                        <div class="field-label">🏷 Category</div>
                        <select name="category" class="field-select">
                            <option value="">Select Category</option>
                            <option>Office</option>
                            <option>Salaries</option>
                            <option>Materials</option>
                            <option>Utilities</option>
                            <option>Marketing</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">➕ Add Expense</button>
                </form>
            </div>
        </div>

        <div class="light-card">
            <div class="light-card-head">
                <span class="lch-dot" style="background:#ef4444;"></span>
                <span class="lch-title">Expense Records</span>
                <span class="lch-count">{{ $expenses->count() }} entries</span>
            </div>

            @forelse($expenses as $exp)
            @if($loop->first)
            <table class="exp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Expense</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
            @endif
                <tr>
                    <td><span class="id-badge">{{ $loop->iteration }}</span></td>
                    <td><span class="exp-title">{{ $exp->title }}</span></td>
                    <td>
                        @if(isset($exp->category) && $exp->category)
                            <span class="cat-tag">{{ $exp->category }}</span>
                        @else
                            <span style="color:#d1d5db;font-size:12px;">—</span>
                        @endif
                    </td>
                    <td><span class="exp-amt">₹{{ number_format($exp->amount, 2) }}</span></td>
                    <td><span class="exp-date">{{ \Carbon\Carbon::parse($exp->date)->format('d M Y') }}</span></td>
                </tr>
            @if($loop->last)
                </tbody>
            </table>
            @endif
            @empty
            <div class="empty-state">
                <div class="empty-icon">💸</div>
                <p>No expenses recorded yet.</p>
            </div>
            @endforelse

            @if($expenses->count() > 0)
            <div class="total-strip">
                <span>Total Expenses</span>
                <strong>₹{{ number_format($expenses->sum('amount'), 2) }}</strong>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection