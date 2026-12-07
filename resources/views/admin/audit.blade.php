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

/* ── TOPBAR ── */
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
    background: -webkit-linear-gradient(320deg, #0891b2, #0e7490);
    background: linear-gradient(140deg, #0891b2, #0e7490);
    border-radius: 10px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 16px; -webkit-box-shadow: 0 4px 12px rgba(8,145,178,0.30); box-shadow: 0 4px 12px rgba(8,145,178,0.30);
    vertical-align: middle;
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

/* ── SUMMARY CHIPS ── */
.summary-row { margin-bottom: 20px; }
.summary-chip {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 7px; padding: 8px 16px; border-radius: 12px;
    font-size: 12.5px; font-weight: 600; border: 1px solid transparent;
    margin-right: 8px; margin-bottom: 8px;
}
.chip-total  { background: #ecfeff; color: #0e7490; border-color: #a5f3fc; }
.chip-create { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.chip-update { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
.chip-delete { background: #fff1f2; color: #be123c; border-color: #fecdd3; }

/* ── SEARCH BAR ── */
.search-bar { margin-bottom: 18px; }
.search-box { position: relative; max-width: 320px; }
.search-box svg {
    position: absolute; left: 11px; top: 50%;
    -webkit-transform: translateY(-50%); transform: translateY(-50%);
    color: #9ca3af; pointer-events: none;
}
.search-box input {
    width: 100%; padding: 9px 14px 9px 36px;
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    color: #1a1d23; background: #fff;
    border: 1px solid #e5e7eb; border-radius: 10px; outline: none;
    -webkit-box-shadow: none; box-shadow: none;
    -webkit-transition: border-color 0.2s; transition: border-color 0.2s;
}
.search-box input:focus { border-color: #0891b2; -webkit-box-shadow: 0 0 0 3px rgba(8,145,178,0.10); box-shadow: 0 0 0 3px rgba(8,145,178,0.10); }
.search-box input::-webkit-input-placeholder { color: #b0b7c3; }
.search-box input:-ms-input-placeholder { color: #b0b7c3; }
.search-box input::placeholder { color: #b0b7c3; }

.action-filter {
    padding: 9px 14px;
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    color: #374151; background: #fff;
    border: 1px solid #e5e7eb; border-radius: 10px;
    outline: none; cursor: pointer; min-width: 150px;
    -webkit-transition: border-color 0.2s; transition: border-color 0.2s;
    -webkit-box-shadow: none; box-shadow: none;
    -webkit-appearance: none; -moz-appearance: none; appearance: none;
}
.action-filter:focus { border-color: #0891b2; -webkit-box-shadow: none; box-shadow: none; }

.results-count { font-size: 12.5px; color: #7c8394; }
.results-count span { font-weight: 600; color: #1a1d23; }

/* ── MAIN PANEL ── */
.main-panel {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; overflow: hidden;
}
.panel-head {
    display: -webkit-box; display: -ms-flexbox; display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px; padding: 15px 18px; border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.ph-title { font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 600; color: #1a1d23; }
.ph-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; }

/* ── TABLE ── */
.logs-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.logs-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.logs-table th {
    padding: 10px 16px; text-align: left;
    font-size: 10.5px; font-weight: 600; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.06em; white-space: nowrap;
    border-bottom: 1px solid #f0f2f5 !important; border-top: none !important;
}
.logs-table td {
    padding: 13px 16px; border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    font-size: 12.5px; color: #374151; vertical-align: middle !important;
}
.logs-table tr:last-child td { border-bottom: none !important; }
.logs-table tbody tr:hover td { background: #f8fdff; }

.id-badge {
    display: inline-block; font-size: 11.5px; font-weight: 600;
    color: #7c8394; background: #f4f5f7;
    padding: 3px 9px; border-radius: 20px; border: 1px solid #e9ebef;
}

.user-badge {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 7px;
}
.user-avatar {
    width: 28px; height: 28px; border-radius: 7px;
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 11px; font-weight: 700;
}
.user-name { font-weight: 500; color: #1a1d23; font-size: 12.5px; }

/* Action pills */
.action-pill {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px; padding: 4px 11px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700;
    border: 1px solid transparent; white-space: nowrap;
}
.action-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; display: inline-block; margin-right: 3px; }
.a-create  { background:#f0fdf4; color:#15803d; border-color:#bbf7d0; }
.a-create::before  { background:#22c55e; }
.a-update  { background:#fff7ed; color:#c2410c; border-color:#fed7aa; }
.a-update::before  { background:#f97316; }
.a-delete  { background:#fff1f2; color:#be123c; border-color:#fecdd3; }
.a-delete::before  { background:#f43f5e; }
.a-login   { background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
.a-login::before   { background:#2563eb; }
.a-default { background:#f8fafc; color:#475569; border-color:#e2e8f0; }
.a-default::before { background:#94a3b8; }

.module-tag {
    display: inline-block; padding: 3px 10px;
    background: #ecfeff; color: #0e7490;
    border: 1px solid #a5f3fc; border-radius: 20px;
    font-size: 11.5px; font-weight: 600;
}

.desc-text { max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #6b7280; font-size: 12px; display: block; }
.desc-empty { color: #d1d5db; font-size: 12px; }

.ip-text {
    display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 6px;
    font-family: 'Courier New', monospace; font-size: 11.5px; color: #6b7280;
    background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 9px; border-radius: 7px;
}

.date-cell { white-space: nowrap; }
.date-main { font-size: 12.5px; color: #374151; font-weight: 500; }
.date-time { font-size: 11px; color: #9ca3af; margin-top: 2px; }

.empty-state { text-align:center; padding:60px 20px; }
.empty-icon { font-size:42px; margin-bottom:14px; opacity:0.35; }
.empty-state p { font-size:14px; color:#9ca3af; }

/* ── ANIMATIONS ── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp   { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar      { -webkit-animation: fadeDown 0.5s ease both;        animation: fadeDown 0.5s ease both; }
.summary-row { -webkit-animation: fadeUp 0.5s ease 0.05s both;    animation: fadeUp 0.5s ease 0.05s both; }
.search-bar  { -webkit-animation: fadeUp 0.5s ease 0.08s both;    animation: fadeUp 0.5s ease 0.08s both; }
.main-panel  { -webkit-animation: fadeUp 0.55s ease 0.12s both;   animation: fadeUp 0.55s ease 0.12s both; }
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="row">
            <div class="col-xs-12">
                <div class="page-title">
                    <div class="title-icon">🗂</div>
                    Audit Logs
                </div>
                <div class="page-sub">Complete record of all system activity and user actions</div>
            </div>
        </div>
    </div>

    {{-- SUMMARY CHIPS --}}
    <div class="summary-row">
        <span class="summary-chip chip-total">📋 {{ $logs->count() }} Total Logs</span>
        <span class="summary-chip chip-create">✅ {{ $logs->where('action','Create')->count() }} Creates</span>
        <span class="summary-chip chip-update">✏️ {{ $logs->where('action','Update')->count() }} Updates</span>
        <span class="summary-chip chip-delete">🗑 {{ $logs->where('action','Delete')->count() }} Deletes</span>
    </div>

    {{-- SEARCH & FILTER --}}
    <div class="search-bar">
        <div class="row">
            <div class="col-xs-12 col-sm-5 col-md-4">
                <div class="search-box">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchLog" placeholder="Search user, module, IP...">
                </div>
            </div>
            <div class="col-xs-12 col-sm-4 col-md-3" style="margin-top:8px;">
                <select class="action-filter" id="actionFilter" style="width:100%;">
                    <option value="">All Actions</option>
                    <option value="create">Create</option>
                    <option value="update">Update</option>
                    <option value="delete">Delete</option>
                    <option value="login">Login</option>
                </select>
            </div>
            <div class="col-xs-12 col-sm-3 col-md-3" style="margin-top:12px;">
                <div class="results-count">
                    Showing <span id="visibleCount">{{ $logs->count() }}</span> of {{ $logs->count() }} logs
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN PANEL --}}
    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#0891b2;"></span>
            <span class="ph-title">System Activity Records</span>
            <span class="ph-count">{{ $logs->count() }} entries</span>
        </div>

        <div class="table-responsive">
            <table class="logs-table" id="logsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php
                        $avatarColors = [
                            ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
                            ['bg'=>'#dcfce7','color'=>'#15803d'],
                            ['bg'=>'#ede9fe','color'=>'#6d28d9'],
                            ['bg'=>'#fce7f3','color'=>'#9d174d'],
                            ['bg'=>'#fff7ed','color'=>'#c2410c'],
                            ['bg'=>'#ecfeff','color'=>'#0e7490'],
                        ];
                        $av = $avatarColors[$log->id % count($avatarColors)];
                        $userName = $log->user ?? 'System';
                        $initials = strtoupper(substr($userName, 0, 1));
                    @endphp
                    <tr>
                        <td><span class="id-badge">#{{ $log->id }}</span></td>
                        <td>
                            <div class="user-badge">
                                <div class="user-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">
                                    {{ $initials }}
                                </div>
                                <span class="user-name">{{ $userName }}</span>
                            </div>
                        </td>
                        <td>
                            @if($log->action == 'Create')
                                <span class="action-pill a-create">Create</span>
                            @elseif($log->action == 'Update')
                                <span class="action-pill a-update">Update</span>
                            @elseif($log->action == 'Delete')
                                <span class="action-pill a-delete">Delete</span>
                            @elseif($log->action == 'Login')
                                <span class="action-pill a-login">Login</span>
                            @else
                                <span class="action-pill a-default">{{ $log->action }}</span>
                            @endif
                        </td>
                        <td><span class="module-tag">{{ $log->module ?? 'N/A' }}</span></td>
                        <td>
                            @if($log->description)
                                <span class="desc-text" title="{{ $log->description }}">{{ $log->description }}</span>
                            @else
                                <span class="desc-empty">—</span>
                            @endif
                        </td>
                        <td>
                            @if($log->ip_address)
                                <span class="ip-text">🌐 {{ $log->ip_address }}</span>
                            @else
                                <span class="desc-empty">—</span>
                            @endif
                        </td>
                        <td class="date-cell">
                            <div class="date-main">{{ $log->created_at->format('d M Y') }}</div>
                            <div class="date-time">{{ $log->created_at->format('h:i A') }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">🗂</div>
                                <p>No audit logs found.</p>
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
function filterLogs() {
    var search = document.getElementById("searchLog").value.toLowerCase();
    var action = document.getElementById("actionFilter").value.toLowerCase();
    var rows   = document.querySelectorAll("#logsTable tbody tr");
    var visible = 0;

    rows.forEach(function(row) {
        var text       = row.innerText.toLowerCase();
        var actionCell = row.cells[2] ? row.cells[2].innerText.toLowerCase() : '';
        var matchSearch = text.indexOf(search) > -1;
        var matchAction = action === "" || actionCell.indexOf(action) > -1;

        if (matchSearch && matchAction) {
            row.style.display = "";
            visible++;
        } else {
            row.style.display = "none";
        }
    });

    var countEl = document.getElementById("visibleCount");
    if (countEl) countEl.textContent = visible;
}

document.getElementById("searchLog").addEventListener("keyup", filterLogs);
document.getElementById("actionFilter").addEventListener("change", filterLogs);
</script>

@endsection