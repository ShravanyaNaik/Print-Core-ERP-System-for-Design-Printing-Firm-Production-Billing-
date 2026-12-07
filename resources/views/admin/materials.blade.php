@extends('layouts.app')
@section('content')

<style>
body { font-family: 'DM Sans', sans-serif; background: #f4f5f7; }

.page-wrap {
    padding: 28px 28px 48px;
    min-height: 100vh;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);
}

/* TOPBAR */
.topbar { margin-bottom: 24px; }
.page-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: -webkit-linear-gradient(320deg, #f59e0b, #d97706);
    background: linear-gradient(140deg, #f59e0b, #d97706);
    border-radius: 10px;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 16px;
    -webkit-box-shadow: 0 4px 12px rgba(245,158,11,0.30); box-shadow: 0 4px 12px rgba(245,158,11,0.30);
    vertical-align: middle;
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

.btn-add {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 7px;
    background: -webkit-linear-gradient(320deg, #10b981, #059669);
    background: linear-gradient(140deg, #10b981, #059669);
    color: #fff !important;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 10px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    -webkit-box-shadow: 0 4px 14px rgba(16,185,129,0.35); box-shadow: 0 4px 14px rgba(16,185,129,0.35);
    white-space: nowrap;
}
.btn-add:hover { color: #fff !important; text-decoration: none; opacity: 0.9; }
.plus-icon {
    width: 18px; height: 18px;
    background: rgba(255,255,255,0.22);
    border-radius: 5px;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 14px;
}

/* SEARCH */
.search-bar { margin-bottom: 18px; }
.search-box { position: relative; max-width: 320px; }
.search-box svg {
    position: absolute; left: 11px; top: 50%;
    -webkit-transform: translateY(-50%); transform: translateY(-50%);
    color: #9ca3af; pointer-events: none;
}
.search-box input {
    width: 100%;
    padding: 9px 14px 9px 36px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    color: #1a1d23;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    outline: none;
    -webkit-box-shadow: none; box-shadow: none;
    -webkit-transition: border-color 0.2s, box-shadow 0.2s; transition: border-color 0.2s, box-shadow 0.2s;
}
.search-box input:focus {
    border-color: #f59e0b;
    -webkit-box-shadow: 0 0 0 3px rgba(245,158,11,0.10); box-shadow: 0 0 0 3px rgba(245,158,11,0.10);
}
.search-box input::-webkit-input-placeholder { color: #b0b7c3; }
.search-box input:-ms-input-placeholder { color: #b0b7c3; }
.search-box input::placeholder { color: #b0b7c3; }

/* PANEL */
.main-panel {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 24px;
}
.panel-head {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
    padding: 15px 18px;
    border-bottom: 1px solid #f0f2f5;
}
.ph-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.ph-title { font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 600; color: #1a1d23; }
.ph-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 9px; border-radius: 20px; }

/* TABLE */
.materials-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.materials-table thead tr { background: #f9fafb; border-bottom: 1px solid #f0f2f5; }
.materials-table th {
    padding: 10px 18px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border-bottom: 1px solid #f0f2f5 !important;
    border-top: none !important;
}
.materials-table td {
    padding: 14px 18px;
    border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    font-size: 13px;
    color: #374151;
    vertical-align: middle !important;
}
.materials-table tr:last-child td { border-bottom: none !important; }
.materials-table tbody tr:hover td { background: #fffdf5; }

.id-badge {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 600;
    color: #7c8394;
    background: #f4f5f7;
    padding: 3px 9px;
    border-radius: 20px;
    border: 1px solid #e9ebef;
}

.material-cell {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 10px;
}
.material-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    background: #fff7ed;
    color: #d97706;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 14px;
    border: 1px solid #fde68a;
}
.material-name { font-weight: 500; color: #1a1d23; }

/* Stock badges */
.stock-badge {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid transparent;
}
.stock-badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; display: inline-block; margin-right: 3px; }
.stock-low { background: #fff1f2; color: #be123c; border-color: #fecdd3; -webkit-box-shadow: 0 0 0 3px rgba(244,63,94,0.08); box-shadow: 0 0 0 3px rgba(244,63,94,0.08); }
.stock-low::before { background: #f43f5e; }
.stock-ok  { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; -webkit-box-shadow: 0 0 0 3px rgba(37,99,235,0.08); box-shadow: 0 0 0 3px rgba(37,99,235,0.08); }
.stock-ok::before  { background: #2563eb; }

/* Action buttons */
.action-group {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 7px;
}
.btn-edit {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px;
    padding: 5px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    color: #b45309 !important;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
}
.btn-edit:hover { background: #ffedd5; border-color: #fb923c; color: #92400e !important; text-decoration: none; }
.btn-delete {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px;
    padding: 5px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    color: #be123c !important;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
}
.btn-delete:hover { background: #ffe4e6; border-color: #f43f5e; color: #9f1239 !important; text-decoration: none; }

.empty-state { text-align: center; padding: 60px 20px; font-size: 14px; color: #9ca3af; }
.empty-icon { font-size: 40px; margin-bottom: 12px; opacity: 0.4; }

/* ── ANIMATIONS ── */
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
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
                    <div class="title-icon">🛒</div>
                    Materials Management
                </div>
                <div class="page-sub">Track and manage your material stock levels</div>
            </div>
            <div class="col-xs-4 col-sm-3 text-right">
                <a href="/admin/material_create" class="btn-add">
                    <span class="plus-icon">+</span> Add Material
                </a>
            </div>
        </div>
    </div>

    <div class="search-bar">
        <div class="search-box">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Search material...">
        </div>
    </div>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#f59e0b;"></span>
            <span class="ph-title">Material Stock List</span>
            <span class="ph-count">{{ $materials->count() }} items</span>
        </div>

        <div class="table-responsive">
            <table class="materials-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Material Name</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="materialsTable">
                    @forelse($materials as $material)
                    <tr>
                        <td><span class="id-badge">#{{ $material->id }}</span></td>
                        <td>
                            <div class="material-cell">
                                <div class="material-icon">📦</div>
                                <span class="material-name">{{ $material->name }}</span>
                            </div>
                        </td>
                        <td>
                            @if($material->current_stock <= $material->minimum_stock)
                                <span class="stock-badge stock-low">⚠ Low ({{ $material->current_stock }})</span>
                            @else
                                <span class="stock-badge stock-ok">{{ $material->current_stock }} units</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="/admin/material_edit/{{ $material->id }}" class="btn-edit">✏️ Edit</a>
                                <a href="/materials/delete/{{ $material->id }}" class="btn-delete"
                                   onclick="return confirm('Delete this material?')">🗑 Delete</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <div class="empty-icon">📦</div>
                                <p>No materials found. Add your first material!</p>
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
document.getElementById("searchInput").addEventListener("keyup", function() {
    var value = this.value.toLowerCase();
    document.querySelectorAll("#materialsTable tr").forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().indexOf(value) > -1 ? "" : "none";
    });
});
</script>

@endsection