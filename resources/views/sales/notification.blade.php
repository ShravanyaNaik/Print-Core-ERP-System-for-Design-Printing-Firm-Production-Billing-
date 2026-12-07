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
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative; overflow: hidden;
}
.page-wrap::before {
    content: ''; position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(239,68,68,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(99,102,241,0.05) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap > * { position: relative; z-index: 1; }

/* TOPBAR */
.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 24px; margin-top: 3%;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #ef4444; margin-bottom: 5px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 28px; font-weight: 400; color: #1a1d23;
    line-height: 1.1; letter-spacing: -0.4px;
}
.topbar-left h1 em { font-style: italic; color: #ef4444; }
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
    background: #ef4444; box-shadow: 0 0 6px rgba(239,68,68,0.6);
    animation: pulse 2s ease infinite;
}
.count-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff1f2; border: 1px solid #fecdd3;
    border-radius: 40px; padding: 7px 16px;
    font-size: 12px; font-weight: 700; color: #be123c;
}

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
.strip-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239,68,68,0.09); }
.strip-card .sc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.sc-label { font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: #9ca3af; margin-bottom: 6px; }
.sc-val   { font-family: 'Instrument Serif', Georgia, serif; font-size: 24px; color: #1a1d23; letter-spacing: -0.4px; line-height: 1; }
.sc-val .sym { font-size: 13px; color: #9ca3af; margin-right: 1px; }
.sc-sub   { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

/* ORDER CARDS */
.orders-list {
    display: flex; flex-direction: column; gap: 14px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}

.order-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-left: 4px solid #ef4444;
}
.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(239,68,68,0.12);
}

/* Card Header */
.oc-head {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    background: #fafafa;
}
.oc-icon {
    width: 38px; height: 38px; border-radius: 10px;
    background: #fff1f2; border: 1px solid #fecdd3;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; flex-shrink: 0;
}
.oc-id {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 16px; font-weight: 400; color: #1a1d23;
    letter-spacing: -0.2px;
}
.oc-new-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800; letter-spacing: 0.08em;
    text-transform: uppercase;
    background: #fff1f2; color: #be123c; border: 1px solid #fecdd3;
    animation: blink 2s ease infinite;
}
.oc-new-badge .blink-dot {
    width: 5px; height: 5px; border-radius: 50%;
    background: #ef4444;
    box-shadow: 0 0 5px rgba(239,68,68,0.7);
    animation: pulse 1.5s ease infinite;
}
.oc-time {
    margin-left: auto; font-size: 11.5px; color: #b0b5c4;
    display: flex; align-items: center; gap: 4px;
}

/* Card Body — field grid */
.oc-body {
    padding: 18px 20px;
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 14px 24px;
}
.oc-field {}
.oc-field-label {
    font-size: 10.5px; font-weight: 700; letter-spacing: 0.09em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 4px;
}
.oc-field-val {
    font-size: 13.5px; font-weight: 500; color: #1a1d23;
    line-height: 1.4;
}
.oc-field-val.price {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 18px; color: #059669; letter-spacing: -0.3px;
}
.oc-field-val.price .sym { font-size: 12px; color: #9ca3af; }

/* Service tag */
.svc-tag {
    display: inline-block;
    padding: 3px 10px; border-radius: 20px;
    font-size: 12px; font-weight: 600;
    background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe;
}

/* Delivery date */
.delivery-date {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 20px;
    font-size: 12.5px; font-weight: 600; color: #d97706;
    background: #fefce8; border: 1px solid #fde68a;
}

/* Card footer */
.oc-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid rgba(0,0,0,0.05);
    background: #fafafa;
    flex-wrap: wrap; gap: 8px;
}
.oc-footer-info { font-size: 11.5px; color: #b0b5c4; }
.btn-action {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 14px; font-family: 'DM Sans', sans-serif;
    font-size: 12px; font-weight: 700;
    border: none; border-radius: 8px; cursor: pointer;
    text-decoration: none; transition: all 0.18s;
}
.btn-confirm {
    background: linear-gradient(140deg, #10b981, #059669);
    color: #fff; box-shadow: 0 3px 10px rgba(16,185,129,0.30);
}
.btn-confirm:hover {
    transform: translateY(-1px); box-shadow: 0 6px 16px rgba(16,185,129,0.40);
    color: #fff; text-decoration: none;
}
.btn-view {
    background: #fff; color: #6b7280;
    border: 1px solid rgba(0,0,0,0.10);
}
.btn-view:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

/* EMPTY STATE */
.empty-state {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 70px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both;
}
.empty-icon { font-size: 50px; margin-bottom: 16px; opacity: 0.30; }
.empty-title {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 20px; color: #1a1d23; margin-bottom: 6px;
}
.empty-sub { font-size: 13px; color: #9ca3af; }

/* Animations */
@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.4);} }
@keyframes blink     { 0%,100%{opacity:1;}50%{opacity:0.6;} }

@media (max-width: 640px) {
    .summary-strip { grid-template-columns: 1fr; }
    .oc-body       { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="eyebrow">Sales Module</div>
            <h1>New Order <em>Notifications</em></h1>
        </div>
        <div class="topbar-right">
            @if(count($orders) > 0)
            <span class="count-badge">
                🔔 {{ count($orders) }} New {{ count($orders) === 1 ? 'Order' : 'Orders' }}
            </span>
            @endif
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    {{-- SUMMARY STRIP --}}
    @php
        $totalOrders   = count($orders);
        $totalRevenue  = collect($orders)->sum('total_price');
        $avgPrice      = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
    @endphp

    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#ef4444;"></div>
            <div class="sc-label">New Orders</div>
            <div class="sc-val" style="color:#dc2626;">{{ $totalOrders }}</div>
            <div class="sc-sub">Awaiting confirmation</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Total Value</div>
            <div class="sc-val" style="color:#059669;"><span class="sym">₹</span>{{ number_format($totalRevenue, 0) }}</div>
            <div class="sc-sub">Combined order value</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Avg Order Value</div>
            <div class="sc-val"><span class="sym">₹</span>{{ number_format($avgPrice, 0) }}</div>
            <div class="sc-sub">Per order</div>
        </div>
    </div>

    {{-- ORDER CARDS --}}
    @forelse($orders as $order)

    <div class="orders-list">
    <div class="order-card">

        {{-- Card Head --}}
        <div class="oc-head">
            <div class="oc-icon">📦</div>
            <div>
                <div class="oc-id">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <span class="oc-new-badge">
                <span class="blink-dot"></span> New Request
            </span>
            <div class="oc-time">
                🕐
                @if(isset($order->created_at))
                    {{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}
                @else
                    Just now
                @endif
            </div>
        </div>

        {{-- Card Body --}}
        <div class="oc-body">

            <div class="oc-field">
                <div class="oc-field-label">👤 Customer</div>
                <div class="oc-field-val">{{ $order->customer_name }}</div>
            </div>

            <div class="oc-field">
                <div class="oc-field-label">🖨 Service</div>
                <div class="oc-field-val">
                    <span class="svc-tag">{{ $order->service }}</span>
                </div>
            </div>

            <div class="oc-field">
                <div class="oc-field-label">🔢 Quantity</div>
                <div class="oc-field-val">{{ number_format($order->quantity) }} pcs</div>
            </div>

            <div class="oc-field">
                <div class="oc-field-label">💰 Total Price</div>
                <div class="oc-field-val price">
                    <span class="sym">₹</span>{{ number_format($order->total_price, 2) }}
                </div>
            </div>

            @if(isset($order->delivery_date) && $order->delivery_date)
            <div class="oc-field" style="grid-column: span 2;">
                <div class="oc-field-label">📅 Delivery Date</div>
                <div class="oc-field-val">
                    <span class="delivery-date">
                        {{ \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') }}
                    </span>
                </div>
            </div>
            @endif

        </div>

        {{-- Card Footer --}}
        <div class="oc-footer">
            <span class="oc-footer-info">
                Review and confirm this order to proceed to design
            </span>
            <div style="display:flex;gap:8px;">
                <a href="/sales/orders" class="btn-action btn-view">View All Orders</a>
                <a href="/sales/confirm/{{ $order->id }}" class="btn-action btn-confirm">✓ Confirm Order</a>
            </div>
        </div>

    </div>
    </div>

    @empty

    <div class="empty-state">
        <div class="empty-icon">🔔</div>
        <div class="empty-title">All caught up!</div>
        <div class="empty-sub">No new order notifications at the moment.<br>New orders from customers will appear here.</div>
    </div>

    @endforelse

</div>
@endsection