@extends('layouts.app')
@section('content')
<style>

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#2563eb,#1d4ed8);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(37,99,235,0.30);}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}
.btn-add{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(140deg,#2563eb,#1d4ed8);color:#fff;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;padding:10px 20px;border-radius:10px;border:none;text-decoration:none;cursor:pointer;box-shadow:0 4px 14px rgba(37,99,235,0.35);transition:transform 0.2s,box-shadow 0.2s;}
.btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(37,99,235,0.45);color:#fff;text-decoration:none;}

/* Alerts */
.alert-success-bar{display:flex;align-items:center;gap:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#15803d;animation:fadeUp 0.4s ease both;}
.alert-danger-bar{display:flex;align-items:center;gap:10px;background:#fff1f2;border:1px solid #fecdd3;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#be123c;animation:fadeUp 0.4s ease both;}

.main-panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.55s ease 0.1s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:15px 18px;border-bottom:1px solid #f0f2f5;}
.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:'Syne',sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 9px;border-radius:20px;}

.inv-table{width:100%;border-collapse:collapse;}
.inv-table thead tr{background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.inv-table th{padding:10px 14px;text-align:left;font-size:10.5px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.06em;white-space:nowrap;}
.inv-table td{padding:13px 14px;border-bottom:1px solid #f9fafb;font-size:12.5px;color:#374151;vertical-align:middle;}
.inv-table tr:last-child td{border-bottom:none;}
.inv-table tbody tr{transition:background 0.15s;}
.inv-table tbody tr:hover td{background:#fafbff;}
.inv-table tbody tr.low-row td{background:#fff5f5;}
.inv-table tbody tr.low-row:hover td{background:#fff0f0;}

.id-badge{display:inline-block;font-size:11.5px;font-weight:600;color:#7c8394;background:#f4f5f7;padding:3px 9px;border-radius:20px;border:1px solid #e9ebef;}
.item-cell{display:flex;align-items:center;gap:9px;}
.item-icon{width:30px;height:30px;border-radius:8px;background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.item-name{font-weight:500;color:#1a1d23;}
.cat-tag{display:inline-block;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;}
.unit-text{font-size:12px;color:#9ca3af;}

.stock-val{font-weight:700;font-size:14px;}
.stock-val.low{color:#ef4444;}
.stock-val.ok{color:#1d4ed8;}
.min-val{font-size:12px;color:#9ca3af;}

.status-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11.5px;font-weight:700;border:1px solid transparent;}
.status-pill::before{content:'';width:5px;height:5px;border-radius:50%;flex-shrink:0;}
.s-low{background:#fff1f2;color:#be123c;border-color:#fecdd3;}
.s-low::before{background:#f43f5e;box-shadow:0 0 4px rgba(244,63,94,0.6);}
.s-ok{background:#f0fdf4;color:#15803d;border-color:#bbf7d0;}
.s-ok::before{background:#22c55e;box-shadow:0 0 4px rgba(34,197,94,0.6);}

/* Stock in/out forms */
.stock-actions{display:flex;flex-direction:column;gap:7px;min-width:220px;}
.stock-form{display:flex;align-items:center;gap:6px;}
.stock-qty{width:72px;padding:6px 10px;font-family:'DM Sans',sans-serif;font-size:12.5px;color:#1a1d23;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:8px;outline:none;transition:border-color 0.2s;text-align:center;}
.stock-qty:focus{border-color:#2563eb;background:#fff;}
.btn-stock-in{display:inline-flex;align-items:center;gap:4px;padding:6px 12px;font-family:'DM Sans',sans-serif;font-size:11.5px;font-weight:700;color:#15803d;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;cursor:pointer;white-space:nowrap;transition:all 0.18s;}
.btn-stock-in:hover{background:#dcfce7;border-color:#4ade80;transform:translateY(-1px);}
.btn-stock-out{display:inline-flex;align-items:center;gap:4px;padding:6px 12px;font-family:'DM Sans',sans-serif;font-size:11.5px;font-weight:700;color:#be123c;background:#fff1f2;border:1px solid #fecdd3;border-radius:8px;cursor:pointer;white-space:nowrap;transition:all 0.18s;}
.btn-stock-out:hover{background:#ffe4e6;border-color:#f43f5e;transform:translateY(-1px);}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">📦</div>Inventory Module</div>
            <div class="page-sub">Track stock levels and manage inventory in/out</div>
        </div>
        <a href="/inventory/create" class="btn-add">+ Add Item</a>
    </div>

    @if(session('success'))
    <div class="alert-success-bar">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-danger-bar">⚠ {{ session('error') }}</div>
    @endif

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#2563eb;"></span>
            <span class="ph-title">Inventory Items</span>
            <span class="ph-count">{{ count($items) }} items</span>
        </div>
        <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Current Stock</th>
                    <th>Min. Stock</th>
                    <th>Status</th>
                    <th>Stock In / Out</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr class="{{ $item->current_stock <= $item->minimum_stock ? 'low-row' : '' }}">
                    <td><span class="id-badge">#{{ $item->id }}</span></td>
                    <td>
                        <div class="item-cell">
                            <div class="item-icon">📦</div>
                            <span class="item-name">{{ $item->name }}</span>
                        </div>
                    </td>
                    <td><span class="cat-tag">{{ $item->category }}</span></td>
                    <td><span class="unit-text">{{ $item->unit }}</span></td>
                    <td><span class="stock-val {{ $item->current_stock <= $item->minimum_stock ? 'low' : 'ok' }}">{{ $item->current_stock }}</span></td>
                    <td><span class="min-val">{{ $item->minimum_stock }}</span></td>
                    <td>
                        @if($item->current_stock <= $item->minimum_stock)
                            <span class="status-pill s-low">Low Stock</span>
                        @else
                            <span class="status-pill s-ok">Available</span>
                        @endif
                    </td>
                    <td>
                        <div class="stock-actions">
                            <form method="POST" action="/inventory/stock-in/{{ $item->id }}" class="stock-form">
                                @csrf
                                <input type="number" name="quantity" class="stock-qty" placeholder="Qty" min="1" required>
                                <button type="submit" class="btn-stock-in">⬆ Stock In</button>
                            </form>
                            <form method="POST" action="/inventory/stock-out/{{ $item->id }}" class="stock-form">
                                @csrf
                                <input type="number" name="quantity" class="stock-qty" placeholder="Qty" min="1" required>
                                <button type="submit" class="btn-stock-out">⬇ Stock Out</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection