@extends('layouts.app')
@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#7c3aed,#6d28d9);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(124,58,237,0.3);}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}

.btn-add{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(140deg,#7c3aed,#6d28d9);color:#fff;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;padding:10px 20px;border-radius:10px;border:none;text-decoration:none;cursor:pointer;box-shadow:0 4px 14px rgba(124,58,237,0.35);transition:transform 0.2s,box-shadow 0.2s;}
.btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(124,58,237,0.45);color:#fff;text-decoration:none;}

.main-panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.55s ease 0.1s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:15px 18px;border-bottom:1px solid #f0f2f5;}
.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:'Syne',sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 9px;border-radius:20px;}

.vnd-table{width:100%;border-collapse:collapse;}
.vnd-table thead tr{background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.vnd-table th{padding:10px 16px;text-align:left;font-size:10.5px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.06em;}
.vnd-table td{padding:14px 16px;border-bottom:1px solid #f9fafb;font-size:13px;color:#374151;vertical-align:middle;}
.vnd-table tr:last-child td{border-bottom:none;}
.vnd-table tbody tr{transition:background 0.15s;}
.vnd-table tbody tr:hover td{background:#faf5ff;}

.id-badge{display:inline-block;font-size:11.5px;font-weight:600;color:#7c8394;background:#f4f5f7;padding:3px 9px;border-radius:20px;border:1px solid #e9ebef;}
.vendor-cell{display:flex;align-items:center;gap:9px;}
.vendor-avatar{width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);color:#6d28d9;font-size:13px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.vendor-name{font-weight:600;color:#1a1d23;}

.person-cell{display:flex;align-items:center;gap:6px;font-size:12.5px;color:#374151;}
.contact-link{display:inline-flex;align-items:center;gap:5px;font-size:12px;color:#7c8394;}
.addr-text{font-size:12px;color:#9ca3af;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}

.empty-state{text-align:center;padding:60px 20px;font-size:14px;color:#9ca3af;}
.empty-icon{font-size:40px;margin-bottom:12px;opacity:0.4;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}

</style>
<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">🏭</div>Vendors List</div>
            <div class="page-sub">All registered vendors and their contact details</div>
        </div>
        <a href="/vendors/create" class="btn-add">+ Add Vendor</a>
    </div>
    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#7c3aed;"></span>
            <span class="ph-title">All Vendors</span>
            <span class="ph-count">{{ count($vendors) }} vendors</span>
        </div>
        <table class="vnd-table">
            <thead>
                <tr><th>ID</th><th>Vendor</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Address</th></tr>
            </thead>
            <tbody>
                @forelse($vendors as $vendor)
                <tr>
                    <td><span class="id-badge">#{{ $vendor->id }}</span></td>
                    <td>
                        <div class="vendor-cell">
                            <div class="vendor-avatar">{{ strtoupper(substr($vendor->name,0,1)) }}</div>
                            <span class="vendor-name">{{ $vendor->name }}</span>
                        </div>
                    </td>
                    <td><div class="person-cell">👤 {{ $vendor->person_name }}</div></td>
                    <td><span class="contact-link">📞 {{ $vendor->phone ?? '—' }}</span></td>
                    <td><span class="contact-link">✉ {{ $vendor->email ?? '—' }}</span></td>
                    <td><span class="addr-text" title="{{ $vendor->address }}">{{ $vendor->address ?? '—' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">🏭</div><p>No vendors found. Add your first vendor!</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection