@extends('layouts.app')
@section('content')

<style>
body { font-family: 'DM Sans', sans-serif; background: #f4f5f7; }

.dash-wrap {
    padding: 28px 28px 48px;
    min-height: 100vh;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);
}

/* ── TOP GREETING BAR ── */
.topbar { margin-bottom: 28px; }
.topbar-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
}
.topbar-sub { font-size: 13px; color: #7c8394; margin-top: 2px; }
.topbar-date {
    font-size: 12px;
    color: #7c8394;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 7px 14px;
    display: inline-block;
}

/* ── STAT CARDS ── */
.stat-card {
    border-radius: 16px;
    padding: 22px 20px 18px;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    margin-bottom: 16px;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 100px; height: 100px;
    border-radius: 50%;
    opacity: 0.12;
    background: #fff;
}
.sc-blue   { background: linear-gradient(140deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 8px 24px rgba(37,99,235,0.30); }
.sc-violet { background: linear-gradient(140deg, #7c3aed 0%, #6d28d9 100%); box-shadow: 0 8px 24px rgba(124,58,237,0.30); }
.sc-green  { background: linear-gradient(140deg, #10b981 0%, #059669 100%); box-shadow: 0 8px 24px rgba(16,185,129,0.30); }

.stat-icon {
    width: 38px; height: 38px;
    background: rgba(255,255,255,0.18);
    border-radius: 10px;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 17px;
    margin-bottom: 16px;
}
.stat-val {
    font-family: 'Syne', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    line-height: 1;
    margin-bottom: 5px;
    letter-spacing: -0.5px;
}
.stat-label { font-size: 12.5px; color: rgba(255,255,255,0.78); font-weight: 400; }
.stat-badge {
    position: absolute;
    top: 16px; right: 16px;
    font-size: 10.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.3px;
    border: 1px solid rgba(255,255,255,0.35);
}
.sc-blue   .stat-badge { background: #1d4ed8; color: #bfdbfe; }
.sc-violet .stat-badge { background: #5b21b6; color: #ddd6fe; }
.sc-green  .stat-badge { background: #047857; color: #a7f3d0; }

/* ── PANEL ── */
.panel-custom {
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
.ph-title {
    font-family: 'Syne', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: #1a1d23;
}
.ph-count {
    margin-left: auto;
    font-size: 11px;
    color: #7c8394;
    background: #f4f5f7;
    padding: 2px 8px;
    border-radius: 20px;
}

/* ── TOOLBAR ── */
.toolbar {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: justify; -ms-flex-pack: justify; justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid #f0f2f5;
}
.search-wrap { position: relative; max-width: 300px; width: 100%; }
.search-wrap .search-icon {
    position: absolute;
    left: 10px; top: 50%;
    -webkit-transform: translateY(-50%); transform: translateY(-50%);
    font-size: 13px; color: #9ca3af; pointer-events: none;
}
.search-input {
    width: 100%;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 8px 12px 8px 32px;
    font-size: 12.5px;
    color: #1a1d23;
    background: #f9fafb;
    outline: none;
    font-family: 'DM Sans', sans-serif;
    -webkit-transition: border 0.2s, background 0.2s; transition: border 0.2s, background 0.2s;
    -webkit-box-shadow: none; box-shadow: none;
}
.search-input:focus { border-color: #2563eb; background: #fff; -webkit-box-shadow: none; box-shadow: none; }

.btn-add {
    background: -webkit-linear-gradient(320deg, #10b981, #059669);
    background: linear-gradient(140deg, #10b981, #059669);
    color: #fff !important;
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    -webkit-box-shadow: 0 4px 12px rgba(16,185,129,0.30); box-shadow: 0 4px 12px rgba(16,185,129,0.30);
    display: inline-block;
    font-family: 'DM Sans', sans-serif;
    white-space: nowrap;
}
.btn-add:hover { color: #fff !important; text-decoration: none; opacity: 0.9; }

/* ── TABLE ── */
.user-table { width: 100%; border-collapse: collapse; font-size: 12.5px; margin-bottom: 0; }
.user-table thead tr { background: #f9fafb; }
.user-table th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #f0f2f5 !important;
    border-top: none !important;
}
.user-table td {
    padding: 13px 16px;
    border-bottom: 1px solid #f9fafb !important;
    border-top: none !important;
    color: #374151;
    vertical-align: middle !important;
}
.user-table tr:last-child td { border-bottom: none !important; }
.user-table tbody tr:hover td { background: #fafbff; }

/* ── AVATAR ── */
.avatar-circle {
    width: 32px; height: 32px;
    border-radius: 10px;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center;
    font-size: 12px;
    font-weight: 700;
    vertical-align: middle;
}
.user-name-cell { display: -webkit-box; display: -ms-flexbox; display: flex; -webkit-box-align: center; -ms-flex-align: center; align-items: center; gap: 10px; }
.user-name { font-weight: 500; color: #1a1d23; }
.user-email { font-size: 11px; color: #9ca3af; margin-top: 1px; }

/* ── ROLE PILLS ── */
.role-pill {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-box-align: center; -ms-flex-align: center; align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid transparent;
}
.role-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; display: inline-block; margin-right: 4px; }
.role-admin { background: #dbeafe; color: #1d4ed8; border-color: #bfdbfe; }
.role-admin::before { background: #2563eb; }
.role-user  { background: #dcfce7; color: #15803d; border-color: #bbf7d0; }
.role-user::before  { background: #10b981; }

/* ── ACTION BUTTONS ── */
.action-wrap { display: -webkit-box; display: -ms-flexbox; display: flex; gap: 6px; }
.btn-edit {
    background: #fff8e1; color: #b45309;
    border: 1px solid #fde68a;
    padding: 5px 12px; border-radius: 8px;
    font-size: 11px; font-weight: 600; cursor: pointer;
    text-decoration: none; font-family: 'DM Sans', sans-serif;
    display: inline-block;
}
.btn-edit:hover { background: #fef3c7; color: #b45309; text-decoration: none; }
.btn-delete {
    background: #fff1f2; color: #be123c;
    border: 1px solid #fecdd3;
    padding: 5px 12px; border-radius: 8px;
    font-size: 11px; font-weight: 600; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
}
.btn-delete:hover { background: #ffe4e6; color: #be123c; }

/* ── EMPTY ── */
.empty-msg { text-align: center; padding: 40px; color: #9ca3af; font-size: 13px; }

/* ── ANIMATIONS ── */
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
@-webkit-keyframes fadeUp { from { opacity:0; -webkit-transform:translateY(16px); transform:translateY(16px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }
@-webkit-keyframes fadeDown { from { opacity:0; -webkit-transform:translateY(-12px); transform:translateY(-12px); } to { opacity:1; -webkit-transform:translateY(0); transform:translateY(0); } }

.topbar        { -webkit-animation: fadeDown 0.5s ease both; animation: fadeDown 0.5s ease both; }
.stat-card     { -webkit-animation: fadeUp 0.55s ease both;  animation: fadeUp 0.55s ease both; }
.stat-card:nth-child(1) { -webkit-animation-delay:0.05s; animation-delay:0.05s; }
.stat-card:nth-child(2) { -webkit-animation-delay:0.10s; animation-delay:0.10s; }
.stat-card:nth-child(3) { -webkit-animation-delay:0.15s; animation-delay:0.15s; }
.panel-custom  { -webkit-animation: fadeUp 0.6s ease 0.25s both; animation: fadeUp 0.6s ease 0.25s both; }
</style>

<div class="dash-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:3%;">
        <div class="row">
            <div class="col-xs-8 col-sm-9">
                <div class="topbar-title">Users Management</div>
                <div class="topbar-sub">Manage all registered users and roles</div>
            </div>
            <div class="col-xs-4 col-sm-3 text-right">
                <span class="topbar-date">{{ now()->format('D, d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="row" style="margin-bottom:24px;">

        <div class="col-xs-12 col-sm-4">
            <div class="stat-card sc-blue">
                <div class="stat-badge">Total</div>
                <div class="stat-icon">👥</div>
                <div class="stat-val">{{ $users->count() }}</div>
                <div class="stat-label">Registered Users</div>
            </div>
        </div>

        <div class="col-xs-12 col-sm-4">
            <div class="stat-card sc-violet">
                <div class="stat-badge">Role</div>
                <div class="stat-icon">🛡️</div>
                <div class="stat-val">{{ $users->where('role', 'admin')->count() }}</div>
                <div class="stat-label">Admins</div>
            </div>
        </div>

        <div class="col-xs-12 col-sm-4">
            <div class="stat-card sc-green">
                <div class="stat-badge">Role</div>
                <div class="stat-icon">👤</div>
                <div class="stat-val">{{ $users->where('role', '!=', 'Admin')->count() }}</div>
                <div class="stat-label">Regular Users</div>
            </div>
        </div>

    </div>

    {{-- MAIN PANEL --}}
    <div class="panel-custom">

        <div class="panel-head">
            <span class="ph-dot" style="background:#2563eb;"></span>
            <span class="ph-title">Registered Users</span>
            <span class="ph-count">{{ $users->count() }} users</span>
        </div>

        {{-- TOOLBAR --}}
        <div class="toolbar">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input class="search-input" type="text" id="searchInput" placeholder="Search by name, email or role…">
            </div>
            <a href="{{ url('/admin/UserCreate') }}" class="btn-add">
                + Add User
            </a>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th style="width:160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    @php
                        $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->implode('');
                        $colors = [
                            ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
                            ['bg' => '#dcfce7', 'text' => '#15803d'],
                            ['bg' => '#ede9fe', 'text' => '#6d28d9'],
                            ['bg' => '#fce7f3', 'text' => '#9d174d'],
                            ['bg' => '#fef3c7', 'text' => '#92400e'],
                        ];
                        $c = $colors[$user->id % count($colors)];
                    @endphp
                    <tr>
                        <td style="font-weight:500; color:#1a1d23;">#{{ $user->id }}</td>

                        <td>
                            <div class="user-name-cell">
                                <div class="avatar-circle" style="background:{{ $c['bg'] }}; color:{{ $c['text'] }};">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($user->role == 'Admin')
                                <span class="role-pill role-admin">Admin</span>
                            @else
                                <span class="role-pill role-user">{{ $user->role }}</span>
                            @endif
                        </td>

                        <td style="color:#9ca3af;">{{ $user->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="action-wrap">
                                <a href="{{ url('/users/edit/'.$user->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ url('/users/delete/'.$user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-delete" onclick="return confirm('Delete this user?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="empty-msg">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    var value = this.value.toLowerCase();
    document.querySelectorAll("tbody tr").forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().indexOf(value) > -1 ? "" : "none";
    });
});
</script>

@endsection