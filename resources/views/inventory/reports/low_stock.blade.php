@extends('layouts.app')
@section('content')

<style>

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}

.btn-back{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#6b7280;background:#fff;border:1px solid #e5e7eb;border-radius:10px;text-decoration:none;transition:all 0.18s;}
.btn-back:hover{background:#f9fafb;color:#374151;text-decoration:none;}

.main-panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.55s ease 0.1s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:15px 18px;border-bottom:1px solid #f0f2f5;}

.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:'Syne',sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 9px;border-radius:20px;}

.rpt-table{width:100%;border-collapse:collapse;}
.rpt-table thead tr{background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.rpt-table th{padding:10px 18px;text-align:left;font-size:10.5px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.06em;}
.rpt-table td{padding:14px 18px;border-bottom:1px solid #f9fafb;font-size:13px;color:#374151;vertical-align:middle;}
.rpt-table tr:last-child td{border-bottom:none;}
.rpt-table tbody tr{transition:background 0.15s;}

.item-cell{display:flex;align-items:center;gap:9px;}
.item-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.item-name{font-weight:500;color:#1a1d23;}
.date-val{font-size:12.5px;font-weight:500;color:#374151;}

.empty-state{text-align:center;padding:60px 20px;font-size:14px;color:#9ca3af;}
.empty-icon{font-size:40px;margin-bottom:12px;opacity:0.4;}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}

.title-icon-red{background:linear-gradient(140deg,#ef4444,#dc2626);box-shadow:0 4px 12px rgba(239,68,68,0.3);}
.rpt-table tbody tr:hover td{background:#fff8f8;}
.stock-val{font-weight:700;font-size:14px;color:#ef4444;}
.min-val{font-size:12px;color:#9ca3af;}

.status-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11.5px;font-weight:700;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;}
.status-pill::before{content:'';width:5px;height:5px;border-radius:50%;background:#f43f5e;box-shadow:0 0 4px rgba(244,63,94,0.6);flex-shrink:0;}
.pct-bar{height:5px;background:#f0f2f5;border-radius:99px;overflow:hidden;margin-top:4px;max-width:100px;}
.pct-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#ef4444,#f97316);}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon title-icon-red">⚠️</div>Low Stock Report</div>
            <div class="page-sub">Items that have fallen below their minimum stock level</div>
        </div>
        <a href="/inventory/reports" class="btn-back">← Reports</a>
    </div>
    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#ef4444;"></span>
            <span class="ph-title">Items Below Minimum Stock</span>
            <span class="ph-count">{{ count($items) }} items</span>
        </div>
        <table class="rpt-table">
            <thead><tr><th>Item</th><th>Current Stock</th><th>Minimum Stock</th><th>Level</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><div class="item-cell"><span class="item-dot" style="background:#ef4444;box-shadow:0 0 4px rgba(239,68,68,0.5);"></span><span class="item-name">{{ $item->name }}</span></div></td>
                    <td><span class="stock-val">{{ $item->current_stock }}</span></td>
                    <td><span class="min-val">{{ $item->minimum_stock }}</span></td>
                    <td style="min-width:120px;"><div class="pct-bar"><div class="pct-fill" style="width:{{ $item->minimum_stock > 0 ? min(100, round(($item->current_stock/$item->minimum_stock)*100)) : 0 }}%;"></div></div></td>
                    <td><span class="status-pill">Low Stock</span></td>
                </tr>
                @empty
                <tr><td colspan="5"><div class="empty-state"><div class="empty-icon">✅</div><p>No low stock items. All items are well stocked!</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection