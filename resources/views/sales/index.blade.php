@extends('layouts.app')

@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.so-wrap {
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

.so-topbar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 28px;
    margin-top: 5%;
    animation: soFadeDown 0.5s ease both;
}
.so-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
}
.so-sub {
    font-size: 13px;
    color: #7c8394;
    margin-top: 2px;
}
.so-new-btn {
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
.so-new-btn:hover {
    box-shadow: 0 8px 20px rgba(37,99,235,0.40);
    transform: translateY(-2px);
    color: #fff;
    text-decoration: none;
}

.so-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
    animation: soFadeUp 0.55s ease 0.1s both;
}

/* Filter bar */
.so-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-bottom: 1px solid #f0f2f5;
    background: #fafbfc;
    flex-wrap: wrap;
}
.so-filter input,
.so-filter select {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 8px 13px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: #1a1d23;
    outline: none;
    transition: border-color 0.15s;
}
.so-filter input { width: 220px; }
.so-filter input::placeholder { color: #9ca3af; }
.so-filter input:focus,
.so-filter select:focus { border-color: #2563eb; }
.so-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 8px 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s;
}
.so-filter-btn:hover { background: #1d4ed8; }
.so-clear-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f4f5f7;
    color: #5c6370;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 8px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.15s;
}
.so-clear-btn:hover { background: #e9ebef; color: #1a1d23; text-decoration: none; }

/* Table */
.so-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.so-table thead tr { background: #f9fafb; }
.so-table th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #f0f2f5;
}
.so-table td {
    padding: 13px 16px;
    border-bottom: 1px solid #f9fafb;
    color: #374151;
    vertical-align: middle;
}
.so-table tr:last-child td { border-bottom: none; }
.so-table tbody tr:hover td { background: #fafbff; }

.so-id { font-weight: 500; color: #1a1d23; font-size: 12px; }
.so-price { font-weight: 500; color: #1a1d23; }

/* Status pills */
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

/* Action buttons */
.so-confirm-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #e8f5e9;
    color: #1b5e20;
    border: 1px solid #66bb6a;
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background 0.15s;
}
.so-confirm-btn:hover { background: #c8e6c9; color: #1b5e20; text-decoration: none; }
.so-done {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #43a047;
    font-weight: 500;
}

/* Pagination */
.so-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 14px 16px;
    border-top: 1px solid #f0f2f5;
    background: #fafbfc;
}
.so-pagination .pagination { margin: 0; }
.so-pagination .pagination > li > a,
.so-pagination .pagination > li > span { color: #2563eb; border-color: #e5e7eb; border-radius: 7px !important; margin: 0 2px; font-size: 12px; }
.so-pagination .pagination > .active > span,
.so-pagination .pagination > .active > a { background: #2563eb; border-color: #2563eb; color: #fff; }

@keyframes soFadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes soFadeDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
</style>

<div class="so-wrap">

    <div class="so-topbar" style="margin-top:1%;">
        <div>
            <div class="so-title">Sales Orders</div>
            <div class="so-sub">Manage quotations, confirmed orders, and their statuses.</div>
        </div>
        <a href="/sales/create" class="so-new-btn">
            + Create new order
        </a>
    </div>

    <div class="so-card">

        {{-- Filter bar --}}
        <form method="GET" action="{{ url('/sales/orders') }}">
            <div class="so-filter">
                <input type="text"
                       name="search"
                       placeholder="Search customer..."
                       value="{{ request('search') }}">

                <select name="status">
                    <option value="">All Status</option>
                    <option value="Quotation"    {{ request('status')=='Quotation'    ? 'selected' : '' }}>Quotation</option>
                    <option value="Confirmed"    {{ request('status')=='Confirmed'    ? 'selected' : '' }}>Confirmed</option>
                    <option value="In Production"{{ request('status')=='In Production'? 'selected' : '' }}>In Production</option>
                    <option value="Completed"    {{ request('status')=='Completed'    ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled"    {{ request('status')=='Cancelled'    ? 'selected' : '' }}>Cancelled</option>
                </select>

                <button type="submit" class="so-filter-btn">Filter</button>
                <a href="{{ url('/sales/orders') }}" class="so-clear-btn">&#x2715; Clear</a>
            </div>
        </form>

        {{-- Table --}}
        <table class="so-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td><span class="so-id">{{ $orders->firstItem() + $loop->index }}</span></td>
                    <td>{{ $order->customer_name }}</td>
                    <td style="color:#6b7280;">{{ $order->service }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td><span class="so-price">₹ {{ number_format($order->total_price, 2) }}</span></td>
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
                        @if($order->status == 'Quotation')
                            <a href="/sales/confirm/{{ $order->id }}" class="so-confirm-btn">
                                &#10003; Confirm
                            </a>
                        @else
                            <span class="so-done">&#10004; Confirmed</span>
                        @endif

                        @if($order->status == 'Completed')
                        <a href="/billing/create/{{ $order->id }}" class="so-confirm-btn">
                          &#10003; Create Invoice
</a>
                            @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="so-pagination">
            {{ $orders->appends(request()->query())->links() }}
        </div>

    </div>
</div>

@endsection

