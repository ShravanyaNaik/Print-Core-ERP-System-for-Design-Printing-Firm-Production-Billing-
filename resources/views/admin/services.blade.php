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
    color: #1a1d23;
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: -webkit-linear-gradient(320deg, #10b981, #059669);
    background: linear-gradient(140deg, #10b981, #059669);
    border-radius: 10px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 16px;
    -webkit-box-shadow: 0 4px 12px rgba(16,185,129,.30); box-shadow: 0 4px 12px rgba(16,185,129,.30);
    vertical-align: middle;
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

.count-chip {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 6px; background: #d1fae5; color: #065f46;
    border: 1px solid #a7f3d0; font-size: 12px; font-weight: 700;
    padding: 6px 14px; border-radius: 20px;
}

/* SEARCH */
.search-bar { margin-bottom: 18px; }
.search-box { position: relative; max-width: 280px; }
.search-box svg {
    position: absolute; left: 11px; top: 50%;
    -webkit-transform: translateY(-50%); transform: translateY(-50%);
    color: #9ca3af; pointer-events: none;
}
.search-box input {
    width: 100%; padding: 9px 14px 9px 36px;
    font-size: 13px; color: #1a1d23; background: #fff;
    border: 1px solid #e5e7eb; border-radius: 10px; outline: none;
    -webkit-box-shadow: none; box-shadow: none;
    font-family: 'DM Sans', sans-serif;
    -webkit-transition: border-color 0.2s; transition: border-color 0.2s;
}
.search-box input:focus { border-color: #10b981; -webkit-box-shadow: 0 0 0 3px rgba(16,185,129,.10); box-shadow: 0 0 0 3px rgba(16,185,129,.10); }
.search-box input::-webkit-input-placeholder { color: #b0b7c3; }
.search-box input:-ms-input-placeholder { color: #b0b7c3; }
.search-box input::placeholder { color: #b0b7c3; }

/* PANEL */
.main-panel { background: #fff; border: 1px solid #e9ebef; border-radius: 16px; overflow: hidden; }
.panel-head {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px; padding: 15px 18px; border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block; }
.ph-title { font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 600; }
.ph-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; }

/* TABLE */
.services-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.services-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.services-table th {
    padding: 10px 18px; text-align: left;
    font-size: 10.5px; font-weight: 600; color: #9ca3af; text-transform: uppercase;
    border-bottom: 1px solid #f0f2f5 !important; border-top: none !important;
}
.services-table td {
    padding: 14px 18px; border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    font-size: 13px; vertical-align: middle !important;
}
.services-table tr:last-child td { border-bottom: none !important; }
.services-table tbody tr:hover td { background: #f0fdf8; }

.row-num {
    width: 26px; height: 26px;
    background: #f4f5f7; color: #7c8394;
    border: 1px solid #e9ebef; border-radius: 7px;
    font-size: 12px; font-weight: 600;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
}

.service-name-cell {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 10px;
}
.service-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block; }
.service-name { font-weight: 500; color: #1a1d23; }

.price-form {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 10px;
}
.price-input {
    padding: 8px 12px; border: 1px solid #d1d5db;
    border-radius: 10px; width: 130px; font-size: 13px; outline: none;
    -webkit-box-shadow: none; box-shadow: none;
    -webkit-transition: border-color 0.2s; transition: border-color 0.2s;
    font-family: 'DM Sans', sans-serif;
}
.price-input:focus { border-color: #10b981; -webkit-box-shadow: 0 0 0 3px rgba(16,185,129,.10); box-shadow: 0 0 0 3px rgba(16,185,129,.10); }
.save-btn {
    background: #10b981; color: white; border: none;
    padding: 8px 16px; border-radius: 10px;
    font-size: 13px; font-weight: 600; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    -webkit-transition: background 0.2s; transition: background 0.2s;
}
.save-btn:hover { background: #059669; }

.empty-state { text-align: center; padding: 60px 20px; color: #9ca3af; }
.empty-icon { font-size: 40px; margin-bottom: 12px; }

/* ── ANIMATIONS ── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp   { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar     { -webkit-animation: fadeDown 0.5s ease both;       animation: fadeDown 0.5s ease both; }
.search-bar { -webkit-animation: fadeUp 0.5s ease 0.05s both;   animation: fadeUp 0.5s ease 0.05s both; }
.main-panel { -webkit-animation: fadeUp 0.55s ease 0.10s both;  animation: fadeUp 0.55s ease 0.10s both; }
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="row">
            <div class="col-xs-8 col-sm-9">
                <div class="page-title">
                    <div class="title-icon">💼</div>
                    Services &amp; Pricing
                </div>
                <div class="page-sub">View all available services and their pricing</div>
            </div>
            <div class="col-xs-4 col-sm-3 text-right">
                <div class="count-chip">✦ {{ $services->count() }} Services</div>
            </div>
        </div>
    </div>

    <div class="search-bar">
        <div class="row">
            <div class="col-xs-12 col-sm-5 col-md-4">
                <div class="search-box">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchService" placeholder="Search service...">
                </div>
            </div>
        </div>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot"></span>
            <span class="ph-title">Available Services</span>
            <span class="ph-count">{{ $services->count() }} total</span>
        </div>

        <div class="table-responsive">
            <table class="services-table" id="serviceTable">
                <thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th>Service Name</th>
                        <th style="text-align:right;">Price (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $index => $service)
                    <tr>
                        <td><div class="row-num">{{ $index + 1 }}</div></td>
                        <td>
                            <div class="service-name-cell">
                                <span class="service-dot"></span>
                                <span class="service-name">{{ $service->service_name }}</span>
                            </div>
                        </td>
                        <td>
                            <form action="{{ route('services.updatePrice', $service->id) }}" method="POST" class="price-form">
                                @csrf
                                <input type="number" name="price" value="{{ $service->price }}"
                                       placeholder="Enter Price" step="0.01" class="price-input" required>
                                <button type="submit" class="save-btn">Save</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <div class="empty-icon">💼</div>
                                <p>No services available yet.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.getElementById('searchService').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    document.querySelectorAll('#serviceTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().indexOf(value) > -1 ? '' : 'none';
    });
});
</script>

@endsection