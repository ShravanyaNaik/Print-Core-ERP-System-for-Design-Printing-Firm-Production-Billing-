@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: #f4f5f7; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 48px; min-height: 100vh;
    background: #f4f5f7; color: #1a1d23;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
}

/* TOPBAR */
.topbar { margin-bottom: 24px; }
.page-title {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700;
    color: #1a1d23; letter-spacing: -0.3px;
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: -webkit-linear-gradient(320deg, #6366f1, #4f46e5);
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    border-radius: 10px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 16px;
    -webkit-box-shadow: 0 4px 12px rgba(99,102,241,0.30); box-shadow: 0 4px 12px rgba(99,102,241,0.30);
    vertical-align: middle;
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

.count-chip {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 6px; background: #eef2ff; color: #4338ca;
    border: 1px solid #c7d2fe; font-size: 12px; font-weight: 700;
    padding: 6px 14px; border-radius: 20px;
}

.btn-primary-custom {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 6px;
    background: -webkit-linear-gradient(320deg, #6366f1, #4f46e5);
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    color: #fff !important; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600;
    padding: 8px 16px; border-radius: 10px; border: none;
    text-decoration: none; cursor: pointer;
    -webkit-box-shadow: 0 4px 12px rgba(99,102,241,0.30); box-shadow: 0 4px 12px rgba(99,102,241,0.30);
    -webkit-transition: opacity 0.2s; transition: opacity 0.2s;
}
.btn-primary-custom:hover { opacity: 0.9; color: #fff !important; text-decoration: none; }

/* PANEL */
.main-panel { background: #fff; border: 1px solid #e9ebef; border-radius: 16px; overflow: hidden; }
.panel-head {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px; padding: 15px 18px; border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.ph-title { font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 600; color: #1a1d23; }
.ph-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; }

/* TABLE */
.tax-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.tax-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.tax-table th {
    padding: 10px 18px; text-align: left;
    font-size: 10.5px; font-weight: 600; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.06em;
    border-bottom: 1px solid #f0f2f5 !important; border-top: none !important;
}
.tax-table td {
    padding: 16px 18px; border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    font-size: 13px; color: #374151; vertical-align: middle !important;
}
.tax-table tr:last-child td { border-bottom: none !important; }
.tax-table tbody tr:hover td { background: #f5f5ff; }

.id-badge {
    display: inline-block; font-size: 11.5px; font-weight: 600;
    color: #7c8394; background: #f4f5f7;
    padding: 3px 9px; border-radius: 20px; border: 1px solid #e9ebef;
}

.tax-name-cell {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 10px;
}
.tax-icon {
    width: 34px; height: 34px; border-radius: 9px;
    background: #eef2ff; color: #4338ca;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 14px; border: 1px solid #c7d2fe; font-weight: 700;
}
.tax-name { font-weight: 600; color: #1a1d23; font-size: 13.5px; }

.pct-badge {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 6px;
    background: -webkit-linear-gradient(315deg, #f0fdf4, #dcfce7);
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #15803d; border: 1.5px solid #86efac;
    padding: 5px 16px; border-radius: 20px;
    font-size: 14px; font-weight: 800;
    -webkit-box-shadow: 0 0 0 3px rgba(34,197,94,0.10); box-shadow: 0 0 0 3px rgba(34,197,94,0.10);
    letter-spacing: -0.2px;
}
.pct-badge::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: #22c55e; display: inline-block; margin-right: 3px;
}

.pct-bar-wrap {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 12px; margin-top: 6px;
}
.pct-bar { -webkit-box-flex: 1; -ms-flex: 1; flex: 1; max-width: 160px; height: 5px; background: #f0f2f5; border-radius: 99px; overflow: hidden; }
.pct-bar-fill { height: 100%; border-radius: 99px; background: -webkit-linear-gradient(left, #22c55e, #10b981); background: linear-gradient(90deg, #22c55e, #10b981); }

.empty-state { text-align:center; padding:60px 20px; font-size:14px; color:#9ca3af; }
.empty-icon { font-size:40px; margin-bottom:12px; opacity:0.4; }

/* ── ANIMATIONS ── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp   { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar     { -webkit-animation: fadeDown 0.5s ease both;       animation: fadeDown 0.5s ease both; }
.main-panel { -webkit-animation: fadeUp 0.55s ease 0.10s both;  animation: fadeUp 0.55s ease 0.10s both; }
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="row">
            <div class="col-xs-8 col-sm-9">
                <div class="page-title">
                    <div class="title-icon">💲</div>
                    Tax &amp; Billing Settings
                </div>
                <div class="page-sub">Configured tax rates applied to invoices and billing</div>
            </div>
            <div class="col-xs-4 col-sm-3 text-right">
                <a href="{{ route('tax.create') }}" class="btn-primary-custom" style="margin-bottom:6px;">➕ Add Tax</a>
                <div class="count-chip" style="margin-top:4px;">✦ {{ $taxes->count() }} Tax Rates</div>
            </div>
        </div>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#6366f1;"></span>
            <span class="ph-title">Configured Tax Rates</span>
            <span class="ph-count">{{ $taxes->count() }} records</span>
        </div>

        <div class="table-responsive">
            <table class="tax-table">
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Tax Name</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($taxes as $tax)
                    <tr>
                        <td><span class="id-badge">#{{ $tax->id }}</span></td>
                        <td>
                            <div class="tax-name-cell">
                                <div class="tax-icon">%</div>
                                <span class="tax-name">{{ $tax->tax_name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="pct-badge">{{ $tax->tax_percentage }}%</span>
                            <div class="pct-bar-wrap">
                                <div class="pct-bar">
                                    <div class="pct-bar-fill" style="width: {{ min(100, $tax->tax_percentage * 5) }}%;"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <div class="empty-icon">💲</div>
                                <p>No tax records found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection