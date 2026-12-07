@extends('layouts.app')

@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.sd-wrap {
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

.sd-topbar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 28px;
    margin-top: 5%;
    animation: sdFadeDown 0.5s ease both;
}
.sd-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
}
.sd-sub {
    font-size: 13px;
    color: #7c8394;
    margin-top: 2px;
}
.sd-new-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(140deg, #2563eb 0%, #1d4ed8 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 9px 18px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(37,99,235,0.30);
    transition: box-shadow 0.2s, transform 0.2s;
}
.sd-new-btn:hover {
    box-shadow: 0 8px 20px rgba(37,99,235,0.40);
    transform: translateY(-2px);
    color: #fff;
    text-decoration: none;
}

.sd-metrics {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
    animation: sdFadeUp 0.5s ease 0.1s both;
}
.sd-metric {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
}
.sd-metric-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    margin-bottom: 12px;
}
.icon-blue   { background: #eff6ff; color: #2563eb; }
.icon-green  { background: #f0fdf4; color: #16a34a; }
.icon-amber  { background: #fffbeb; color: #d97706; }
.icon-purple { background: #f5f3ff; color: #7c3aed; }

.sd-metric-val {
    font-family: 'Syne', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: #1a1d23;
    line-height: 1;
    margin-bottom: 4px;
}
.sd-metric-label {
    font-size: 12px;
    color: #7c8394;
    margin-bottom: 10px;
}
.sd-badge {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
}
.badge-up   { background: #f0fdf4; color: #16a34a; }
.badge-down { background: #fef2f2; color: #dc2626; }
.badge-neu  { background: #f1f5f9; color: #475569; }

.sd-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
    animation: sdFadeUp 0.5s ease 0.2s both;
}

.sd-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
}
.sd-card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 18px 12px;
    border-bottom: 1px solid #f0f2f5;
}
.sd-card-title {
    font-size: 13px;
    font-weight: 600;
    color: #1a1d23;
}
.sd-card-sub {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 1px;
}
.sd-card-body { padding: 16px 18px; }

.status-list { display: flex; flex-direction: column; gap: 13px; }
.status-row  { display: flex; align-items: center; gap: 10px; }
.status-lbl  { font-size: 12px; color: #6b7280; width: 88px; flex-shrink: 0; }
.bar-track   { flex: 1; height: 7px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
.bar-fill    { height: 100%; border-radius: 4px; transition: width 1s ease; }
.status-cnt  { font-size: 12px; font-weight: 600; color: #1a1d23; min-width: 22px; text-align: right; }

.sd-table-card {
    animation: sdFadeUp 0.5s ease 0.3s both;
}
.sd-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.sd-tbl thead tr { background: #f9fafb; }
.sd-tbl th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #f0f2f5;
}
.sd-tbl td {
    padding: 12px 16px;
    border-bottom: 1px solid #f9fafb;
    color: #374151;
    vertical-align: middle;
}
.sd-tbl tr:last-child td { border-bottom: none; }
.sd-tbl tbody tr:hover td { background: #fafbff; }

.tbl-id    { font-weight: 600; font-size: 11px; color: #9ca3af; }
.tbl-name  { font-weight: 500; color: #1a1d23; }
.tbl-price { font-weight: 600; color: #1a1d23; }

.sd-metric:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
.so-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.2px;
    border: 1px solid transparent;
}
.so-pill::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
}
.pill-quotation  { background: #fff3e0; color: #bf360c; border-color: #ffb74d; }
.pill-quotation::before  { background: #fb8c00; }
.pill-confirmed  { background: #e3f2fd; color: #0d47a1; border-color: #42a5f5; }
.pill-confirmed::before  { background: #1e88e5; }
.pill-production { background: #ede9fe; color: #5b21b6; border-color: #a78bfa; }
.pill-production::before { background: #7c3aed; }
.pill-completed  { background: #e8f5e9; color: #1b5e20; border-color: #66bb6a; }
.pill-completed::before  { background: #43a047; }
.pill-cancelled  { background: #fce4ec; color: #880e4f; border-color: #f48fb1; }
.pill-cancelled::before  { background: #e91e63; }
.pill-default    { background: #f1f5f9; color: #334155; border-color: #94a3b8; }
.pill-default::before    { background: #64748b; }

.sd-view-all {
    font-size: 12px;
    color: #2563eb;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: gap 0.15s;
}
.sd-view-all:hover { gap: 7px; color: #1d4ed8; text-decoration: none; }

.sd-chart-wrap { padding: 4px 18px 16px; }

.sd-actions {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 14px;
    animation: sdFadeUp 0.5s ease 0.15s both;
}
.sd-action {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 12px;
    padding: 13px 15px;
    text-decoration: none;
    color: #1a1d23;
    font-size: 12px;
    font-weight: 500;
    transition: box-shadow 0.15s, transform 0.15s;
}
.sd-action:hover {
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    transform: translateY(-2px);
    color: #1a1d23;
    text-decoration: none;
}
.sd-action-icon {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}

@keyframes sdFadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes sdFadeDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }

@media (max-width: 992px) {
    .sd-metrics { grid-template-columns: repeat(2, 1fr); }
    .sd-row     { grid-template-columns: 1fr; }
    .sd-actions { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
    .sd-metrics { grid-template-columns: 1fr; }
    .sd-actions { grid-template-columns: 1fr; }
    .sd-wrap    { padding: 16px; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div class="sd-wrap">

    <div class="sd-topbar" style="margin-top:1%;">
        <div>
            <div class="sd-title">Sales Dashboard</div>
            <div class="sd-sub">Overview of orders, revenue, and production status.</div>
        </div>
    </div>

    <div class="sd-metrics">

        <div class="sd-metric">
            <div class="sd-metric-icon icon-blue">&#128722;</div>
            <div class="sd-metric-val">{{ $totalOrders }}</div>
            <div class="sd-metric-label">Total Orders</div>
            <span class="sd-badge badge-neu">All time</span>
        </div>

        <div class="sd-metric">
            <div class="sd-metric-icon icon-green">&#8377;</div>
            <div class="sd-metric-val">{{ $totalRevenue }}
            </div>
            <div class="sd-metric-label">Total Revenue</div>
            <span class="sd-badge badge-up">&#8593; This month</span>
        </div>

        <div class="sd-metric">
            <div class="sd-metric-icon icon-amber">&#128196;</div>
            <div class="sd-metric-val">{{ $pendingJobs }}</div>
            <div class="sd-metric-label">Pending Quotations</div>
            <span class="sd-badge badge-neu">Awaiting confirm</span>
        </div>

        <div class="sd-metric">
            <div class="sd-metric-icon icon-purple">&#9881;</div>
            <div class="sd-metric-val">{{ $InProduction }}</div>
            <div class="sd-metric-label">In Production</div>
            <span class="sd-badge badge-neu">Active now</span>
        </div>

        <a href="{{ route('sales.notification') }}"
   style="text-decoration:none;color:inherit;">

<div class="sd-metric" style="cursor:pointer;transition:all .2s ease;">
    <div class="sd-metric-icon" style="background:#fef2f2;color:#dc2626;">
        🔔
    </div>

    <div class="sd-metric-val">{{ $newOrders }}</div>

    <div class="sd-metric-label">
        New Orders
    </div>

    <span class="sd-badge badge-down">
        Unread
    </span>

</div>

</a>

    </div>

    <div class="sd-actions">
        <a href="/sales/create" class="sd-action">
            <div class="sd-action-icon icon-blue">&#43;</div>
            New Quotation
        </a>
        <a href="/sales/orders?status=Quotation" class="sd-action">
            <div class="sd-action-icon icon-amber">&#128196;</div>
            Pending Confirms
        </a>
        <a href="/sales/orders?status=In+Production" class="sd-action">
            <div class="sd-action-icon icon-purple">&#9881;</div>
            In Production
        </a>
        <a href="/billing" class="sd-action">
            <div class="sd-action-icon icon-green">&#128203;</div>
            Billing / Invoices
        </a>
    </div>

    <div class="sd-row">

        <div class="sd-card">
            <div class="sd-card-head">
                <div>
                    <div class="sd-card-title">Monthly Revenue</div>
                    <div class="sd-card-sub">Last 6 months (&#8377;)</div>
                </div>
            </div>
            <div class="sd-chart-wrap" style="position:relative;height:210px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="sd-card">
            <div class="sd-card-head">
                <div>
                    <div class="sd-card-title">Order Status</div>
                    <div class="sd-card-sub">Current breakdown</div>
                </div>
            </div>
            <div class="sd-card-body">

                @php
                    $statusData = [
                        ['label' => 'Quotation',    'count' => $countQuotation,    'color' => '#fb8c00', 'pct' => $totalOrders > 0 ? round($countQuotation    / $totalOrders * 100) : 0],
                        ['label' => 'Confirmed',    'count' => $countConfirmed,    'color' => '#1e88e5', 'pct' => $totalOrders > 0 ? round($countConfirmed    / $totalOrders * 100) : 0],
                        ['label' => 'In Production','count' => $countProduction,   'color' => '#7c3aed', 'pct' => $totalOrders > 0 ? round($countProduction   / $totalOrders * 100) : 0],
                        ['label' => 'Completed',    'count' => $countCompleted,    'color' => '#43a047', 'pct' => $totalOrders > 0 ? round($countCompleted    / $totalOrders * 100) : 0],
                        ['label' => 'Cancelled',    'count' => $countCancelled,    'color' => '#e91e63', 'pct' => $totalOrders > 0 ? round($countCancelled    / $totalOrders * 100) : 0],
                    ];
                @endphp

                <div class="status-list">
                    @foreach($statusData as $s)
                    <div class="status-row">
                        <span class="status-lbl">{{ $s['label'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ $s['pct'] }}%;background:{{ $s['color'] }};"></div>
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

    <div class="sd-card sd-table-card">
        <div class="sd-card-head">
            <div>
                <div class="sd-card-title">Recent Orders</div>
                <div class="sd-card-sub">Latest 10 orders across all statuses</div>
            </div>
            <a href="/sales/orders" class="sd-view-all">View all &#8594;</a>
        </div>

        <table class="sd-tbl">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><span class="tbl-id">SO-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                    <td><span class="tbl-name">{{ $order->customer_name }}</span></td>
                    <td style="color:#6b7280;">{{ $order->service }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td><span class="tbl-price">&#8377; {{ number_format($order->total_price, 2) }}</span></td>
                    <td style="color:#6b7280;font-size:12px;">
                        {{ $order->delivery_date ? \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') : '—' }}
                    </td>
                    <td>
                        @php
                            $pillClass = match($order->status) {
                                'Quotation'    => 'pill-quotation',
                                'Confirmed'    => 'pill-confirmed',
                                'In Production'=> 'pill-production',
                                'Completed'    => 'pill-completed',
                                'Cancelled'    => 'pill-cancelled',
                                default        => 'pill-default',
                            };
                        @endphp
                        <span class="so-pill {{ $pillClass }}">{{ $order->status }}</span>
                    </td>
                    <td>
                        @if($order->status === 'Quotation')
                            <a href="/sales/confirm/{{ $order->id }}"
                               style="display:inline-flex;align-items:center;gap:4px;background:#e8f5e9;color:#1b5e20;border:1px solid #66bb6a;border-radius:8px;padding:4px 11px;font-size:11px;font-weight:500;text-decoration:none;">
                                &#10003; Confirm
                            </a>
                        @elseif($order->status === 'Completed')
                            <a href="/billing/create/{{ $order->id }}"
                               style="display:inline-flex;align-items:center;gap:4px;background:#e3f2fd;color:#0d47a1;border:1px solid #42a5f5;border-radius:8px;padding:4px 11px;font-size:11px;font-weight:500;text-decoration:none;">
                                &#128203; Invoice
                            </a>
                        @else
                            <a href="/sales/orders"
                               style="display:inline-flex;align-items:center;gap:4px;color:#6b7280;font-size:11px;font-weight:500;text-decoration:none;">
                                View
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:32px;color:#9ca3af;font-size:13px;">
                        No orders yet. <a href="/sales/create" style="color:#2563eb;">Create one</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const revenueLabels = @json($monthly->pluck('month'));
    const revenueData   = @json($monthly->pluck('total'));

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Revenue (₹)',
                data: revenueData,
                backgroundColor: 'rgba(37,99,235,0.85)',
                borderRadius: 7,
                borderSkipped: false,
                hoverBackgroundColor: '#1d4ed8',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ₹ ' + Number(ctx.raw).toLocaleString('en-IN')
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af', font: { size: 11, family: 'DM Sans' } }
                },
                y: {
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11, family: 'DM Sans' },
                        callback: v => '₹' + (v >= 100000 ? (v/100000).toFixed(1)+'L' : (v/1000).toFixed(0)+'K')
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('statusDonut'), {
        type: 'doughnut',
        data: {
            labels: ['Quotation','Confirmed','In Production','Completed','Cancelled'],
            datasets: [{
                data: [
                    {{ $countQuotation }},
                    {{ $countConfirmed }},
                    {{ $countProduction }},
                    {{ $countCompleted }},
                    {{ $countCancelled }}
                ],
                backgroundColor: ['#fb8c00','#1e88e5','#7c3aed','#43a047','#e91e63'],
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
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.raw
                    }
                }
            }
        }
    });

});
</script>

@endsection