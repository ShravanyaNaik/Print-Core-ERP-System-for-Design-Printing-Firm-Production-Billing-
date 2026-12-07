@extends('layouts.app')
@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#ef4444,#dc2626);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(239,68,68,0.30);}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}
.btn-add{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(140deg,#ef4444,#dc2626);color:#fff;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;padding:10px 20px;border-radius:10px;border:none;text-decoration:none;cursor:pointer;box-shadow:0 4px 14px rgba(239,68,68,0.35);transition:transform 0.2s,box-shadow 0.2s;}
.btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(239,68,68,0.45);color:#fff;text-decoration:none;}

.main-panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.55s ease 0.1s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:15px 18px;border-bottom:1px solid #f0f2f5;}
.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:'Syne',sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 9px;border-radius:20px;}

.so-table{width:100%;border-collapse:collapse;}
.so-table thead tr{background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.so-table th{padding:10px 18px;text-align:left;font-size:10.5px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.06em;}
.so-table td{padding:14px 18px;border-bottom:1px solid #f9fafb;font-size:13px;color:#374151;vertical-align:middle;}
.so-table tr:last-child td{border-bottom:none;}
.so-table tbody tr{transition:background 0.15s;}
.so-table tbody tr:hover td{background:#fff8f8;}

.id-badge{display:inline-block;font-size:11.5px;font-weight:600;color:#7c8394;background:#f4f5f7;padding:3px 9px;border-radius:20px;border:1px solid #e9ebef;}
.item-tag{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;}
.qty-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:700;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;}
.qty-badge::before{content:'⬇';font-size:10px;}
.date-cell .date-main{font-size:12.5px;font-weight:500;color:#374151;}
.date-cell .date-time{font-size:11px;color:#9ca3af;margin-top:1px;}

.empty-state{text-align:center;padding:60px 20px;font-size:14px;color:#9ca3af;}
.empty-icon{font-size:40px;margin-bottom:12px;opacity:0.4;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">⬇</div>Stock Out History</div>
            <div class="page-sub">All items removed from inventory stock</div>
        </div>
        <a href="/inventory/stockout/create" class="btn-add">+ Add Stock Out</a>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#ef4444;"></span>
            <span class="ph-title">Stock Out Records</span>
            <span class="ph-count">{{ count($transactions) }} entries</span>
        </div>
        <table class="so-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td><span class="id-badge">#{{ $t->id }}</span></td>
                    <td><span class="item-tag">📦 {{ $t->inventory->name }}</span></td>
                    <td><span class="qty-badge">{{ $t->quantity }}</span></td>
                    <td class="date-cell">
                        <div class="date-main">{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y') }}</div>
                        <div class="date-time">{{ \Carbon\Carbon::parse($t->created_at)->format('h:i A') }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <div class="empty-icon">⬇</div>
                            <p>No stock out records found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection