@extends('layouts.app')
@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}

.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#6366f1,#4f46e5);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(99,102,241,0.3);}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}

.reports-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;animation:fadeUp 0.55s ease 0.1s both;}
.report-card{background:#fff;border:1px solid #e9ebef;border-radius:16px;padding:24px 22px;text-decoration:none;color:inherit;display:flex;flex-direction:column;gap:14px;transition:transform 0.22s ease,box-shadow 0.22s ease;cursor:pointer;position:relative;overflow:hidden;}
.report-card:hover{transform:translateY(-5px);text-decoration:none;color:inherit;}
.report-card::after{content:'→';position:absolute;bottom:20px;right:20px;font-size:18px;opacity:0.2;transition:opacity 0.2s,transform 0.2s;}
.report-card:hover::after{opacity:0.7;transform:translateX(4px);}

.rc-icon{width:48px;height:48px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:22px;}
.rc-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:#1a1d23;}
.rc-desc{font-size:12.5px;color:#7c8394;line-height:1.5;}
.rc-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;margin-top:4px;width:fit-content;}

.card-danger{border-color:#fecdd3;}
.card-danger:hover{box-shadow:0 16px 36px rgba(239,68,68,0.18);}
.card-danger .rc-icon{background:#fff1f2;color:#ef4444;}
.card-danger .rc-badge{background:#fff1f2;color:#be123c;border:1px solid #fecdd3;}

.card-info{border-color:#bfdbfe;}
.card-info:hover{box-shadow:0 16px 36px rgba(37,99,235,0.18);}
.card-info .rc-icon{background:#eff6ff;color:#2563eb;}
.card-info .rc-badge{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;}

.card-success{border-color:#bbf7d0;}
.card-success:hover{box-shadow:0 16px 36px rgba(16,185,129,0.18);}
.card-success .rc-icon{background:#f0fdf4;color:#10b981;}
.card-success .rc-badge{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">📊</div>Inventory Reports</div>
            <div class="page-sub">Detailed reports on stock, usage, and vendor purchases</div>
        </div>
    </div>
    <div class="reports-grid">
        <a href="/inventory/reports/low-stock" class="report-card card-danger">
            <div class="rc-icon">⚠️</div>
            <div>
                <div class="rc-title">Low Stock Report</div>
                <div class="rc-desc">View items that are below their minimum stock level and need restocking.</div>
                <span class="rc-badge">🔴 Urgent</span>
            </div>
        </a>
        <a href="/inventory/reports/usage" class="report-card card-info">
            <div class="rc-icon">📈</div>
            <div>
                <div class="rc-title">Stock Usage Report</div>
                <div class="rc-desc">View stock movement history and track how items are being used over time.</div>
                <span class="rc-badge">📊 Analytics</span>
            </div>
        </a>
        <a href="/inventory/reports/vendor" class="report-card card-success">
            <div class="rc-icon">🏭</div>
            <div>
                <div class="rc-title">Vendor Purchase Report</div>
                <div class="rc-desc">View all purchases made from vendors and their complete transaction history.</div>
                <span class="rc-badge">🛒 Purchases</span>
            </div>
        </a>
    </div>
</div>
@endsection