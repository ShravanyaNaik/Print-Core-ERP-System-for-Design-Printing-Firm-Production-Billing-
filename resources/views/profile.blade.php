@extends('layouts.app')
@section('page-title', 'Profile')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.profile-page {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    padding: 32px 24px 60px;
    color: #1a1d23;
    position: relative;
}

.pp-topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 28px; flex-wrap: wrap; gap: 12px;
    animation: fadeDown 0.5s ease both;
}
.pp-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: #6366f1; margin-bottom: 4px; }
.pp-heading { font-family: 'Syne', Georgia, sans-serif; font-size: 26px; font-weight: 800; color: #1a1d23; letter-spacing: -0.4px; }
.pp-heading em { font-style: italic; color: #6366f1; }
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
    text-decoration: none; transition: all 0.18s;
}
.btn-back:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

.pp-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 20px;
    animation: fadeUp 0.6s ease 0.08s both;
}

.pp-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 2px 14px rgba(0,0,0,0.05);
}

.pc-banner {
    height: 90px;
    background: linear-gradient(135deg, #4f46e5 0%, #818cf8 50%, #a78bfa 100%);
    position: relative;
}
.pc-banner::after {
    content: '';
    position: absolute; bottom: 0; left: 0; right: 0; height: 30px;
    background: #fff; border-radius: 20px 20px 0 0;
}
.pc-avatar-wrap {
    display: flex; justify-content: center;
    margin-top: -44px; position: relative; z-index: 2;
}
.pc-avatar {
    width: 88px; height: 88px; border-radius: 50%;
    background: linear-gradient(135deg, #4f46e5, #818cf8);
    border: 4px solid #fff;
    box-shadow: 0 4px 16px rgba(79,70,229,0.3);
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; font-weight: 800; color: #fff;
    position: relative; overflow: hidden;
}
.pc-avatar img {
    width: 100%; height: 100%; object-fit: cover; border-radius: 50%;
    position: absolute; top: 0; left: 0;
}
.pc-avatar-edit {
    position: absolute; bottom: 0; right: 0;
    width: 26px; height: 26px; border-radius: 50%;
    background: #4f46e5; border: 2px solid #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 11px;
}

.pc-body { padding: 0 20px 24px; text-align: center; }
.pc-name  { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; color: #1a1d23; margin-top: 10px; margin-bottom: 3px; }
.pc-email { font-size: 13px; color: #9ca3af; margin-bottom: 14px; }

.pc-role-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 16px; border-radius: 30px;
    font-size: 12px; font-weight: 700;
    background: rgba(79,70,229,0.10); color: #4f46e5;
    border: 1px solid rgba(79,70,229,0.18);
    margin-bottom: 20px;
}

.pc-divider { height: 1px; background: #f0f2f5; margin: 0 0 18px; }

.pc-stat-row {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 1px; background: #f0f2f5; border-radius: 12px; overflow: hidden;
    margin-bottom: 20px;
}
.pc-stat {
    background: #fff; padding: 12px 8px; text-align: center;
}
.pc-stat-val   { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; color: #1a1d23; line-height: 1; }
.pc-stat-label { font-size: 10.5px; color: #9ca3af; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-top: 3px; }

.pc-info-list { display: flex; flex-direction: column; gap: 10px; }
.pc-info-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    background: #f8f9fc; border: 1px solid #f0f2f5; border-radius: 10px;
    font-size: 13px;
}
.pc-info-icon {
    width: 30px; height: 30px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; flex-shrink: 0;
}
.pc-info-key   { font-size: 10.5px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #9ca3af; }
.pc-info-val   { font-size: 13px; font-weight: 600; color: #1a1d23; }

.right-col { display: flex; flex-direction: column; gap: 16px; }

.pp-section-title {
    font-family: 'Syne', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: #9ca3af;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 14px;
}
.pp-section-title::before { content: ''; width: 3px; height: 13px; background: #6366f1; border-radius: 2px; }

.access-card { padding: 22px 22px 18px; }
.access-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}
.access-item {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 14px;
    border-radius: 12px; border: 1px solid #f0f2f5;
    background: #fafbfc; transition: all 0.18s;
}
.access-item:hover { border-color: #c7d2fe; background: #eef2ff; }
.access-icon {
    width: 34px; height: 34px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; flex-shrink: 0;
}
.access-name  { font-size: 12.5px; font-weight: 600; color: #1a1d23; }
.access-level { font-size: 11px; color: #9ca3af; margin-top: 1px; }
.access-check {
    margin-left: auto;
    width: 18px; height: 18px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px;
}
.check-yes { background: #dcfce7; color: #059669; }
.check-no  { background: #f1f5f9; color: #94a3b8; }

.activity-card { padding: 22px 22px 18px; }
.activity-list { display: flex; flex-direction: column; gap: 0; }
.activity-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 11px 0;
    border-bottom: 1px dashed #f0f2f5;
    position: relative;
}
.activity-item:last-child { border-bottom: none; }
.act-dot {
    width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 14px;
}
.act-body { flex: 1; }
.act-msg  { font-size: 13px; font-weight: 500; color: #1a1d23; line-height: 1.4; }
.act-time { font-size: 11px; color: #9ca3af; margin-top: 2px; }

.security-card { padding: 22px; }
.sec-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 14px; border-radius: 11px; border: 1px solid #f0f2f5;
    background: #fafbfc; margin-bottom: 10px;
    transition: border-color 0.18s;
}
.sec-item:last-child { margin-bottom: 0; }
.sec-item:hover { border-color: #c7d2fe; }
.sec-left { display: flex; align-items: center; gap: 10px; }
.sec-icon { font-size: 16px; }
.sec-label { font-size: 13px; font-weight: 600; color: #1a1d23; }
.sec-sub   { font-size: 11px; color: #9ca3af; margin-top: 1px; }
.sec-badge {
    font-size: 11px; font-weight: 700; padding: 3px 10px;
    border-radius: 20px;
}
.sec-ok  { background: #dcfce7; color: #059669; }
.sec-warn{ background: #fef9c3; color: #b45309; }

@keyframes fadeDown { from{opacity:0;transform:translateY(-14px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp   { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }

@media(max-width:900px) { .pp-grid{grid-template-columns:1fr;} }
@media(max-width:560px) { .profile-page{padding:20px 16px 48px;} .access-grid{grid-template-columns:1fr;} }
</style>

<div class="profile-page">

    <div class="pp-topbar" style="margin-top:1%;">
        <div>
            <div class="pp-eyebrow">Account</div>
            <h1 class="pp-heading">My <em>Profile</em></h1>
        </div>
        <a href="javascript:history.back()" class="btn-back">← Back</a>
    </div>

    <div class="pp-grid">

        <div class="pp-card">
            <div class="pc-banner"></div>
            <div class="pc-avatar-wrap">
                <div class="pc-avatar">
                    @if(session('avatar') && file_exists(public_path('storage/app/public/images/Pro.png')))
                        <img src="{{ asset('storage/app/public/images/Pro.png') }}" alt="Profile">
                    @else
                        {{ strtoupper(substr(session('name') ?? 'U', 0, 1)) }}
                    @endif
                    <div class="pc-avatar-edit">✏️</div>
                </div>
            </div>
            <div class="pc-body">
                <div class="pc-name">{{ session('user') ?? 'User' }}</div>
                <div class="pc-email">{{ session('email') ?? 'admin@example.com' }}</div>
                <div class="pc-role-badge">
                    <span>👤</span> {{ ucfirst(session('role') ?? 'User') }}
                </div>

                <div class="pc-divider"></div>

                <div class="pc-stat-row">
                    <div class="pc-stat">
                        <div class="pc-stat-val">{{ $totalOrders ?? '—' }}</div>
                        <div class="pc-stat-label">Orders</div>
                    </div>
                    <div class="pc-stat">
                        <div class="pc-stat-val">{{ $activeJobs ?? '—' }}</div>
                        <div class="pc-stat-label">Active</div>
                    </div>
                    <div class="pc-stat">
                        <div class="pc-stat-val">{{ $completedJobs ?? '—' }}</div>
                        <div class="pc-stat-label">Done</div>
                    </div>
                </div>

                <div class="pc-info-list">
                    <div class="pc-info-item">
                        <div class="pc-info-icon" style="background:#eef2ff;">🏢</div>
                        <div>
                            <div class="pc-info-key">Company</div>
                            <div class="pc-info-val">PrintCore ERP</div>
                        </div>
                    </div>
                    <div class="pc-info-item">
                        <div class="pc-info-icon" style="background:#f0fdf4;">📅</div>
                        <div>
                            <div class="pc-info-key">Member Since</div>
                            <div class="pc-info-val">{{ isset($user->created_at) ? \Carbon\Carbon::parse($user->created_at)->format('d M Y') : now()->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="pc-info-item">
                        <div class="pc-info-icon" style="background:#fffbeb;">🔐</div>
                        <div>
                            <div class="pc-info-key">Last Login</div>
                            <div class="pc-info-val">{{ now()->format('d M Y, h:i A') }}</div>
                        </div>
                    </div>
                    <div class="pc-info-item">
                        <div class="pc-info-icon" style="background:#f0fdf4;">✅</div>
                        <div>
                            <div class="pc-info-key">Account Status</div>
                            <div class="pc-info-val" style="color:#059669;">Active</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-col">

            <div class="pp-card access-card">
                <div class="pp-section-title">Module Access</div>
                <div class="access-grid">
                    @php
                        $role = session('role');
                        $modules = [
                            ['icon' => '📊', 'name' => 'Dashboard',   'level' => 'View',       'access' => true],
                            ['icon' => '🛒', 'name' => 'Sales',        'level' => 'Full',        'access' => in_array($role, ['admin','sales'])],
                            ['icon' => '🎨', 'name' => 'Design',       'level' => 'Upload',      'access' => in_array($role, ['admin','designer'])],
                            ['icon' => '🖨️', 'name' => 'Production',   'level' => 'Manage',      'access' => in_array($role, ['admin','production'])],
                            ['icon' => '📦', 'name' => 'Inventory',    'level' => 'Full',        'access' => in_array($role, ['admin','production'])],
                            ['icon' => '🧾', 'name' => 'Billing',      'level' => 'Create',      'access' => in_array($role, ['admin','accountant'])],
                            ['icon' => '📒', 'name' => 'Accountant',   'level' => 'Full',        'access' => in_array($role, ['admin','accountant'])],
                            ['icon' => '👤', 'name' => 'Admin Panel',  'level' => 'Superuser',   'access' => $role === 'admin'],
                        ];
                    @endphp
                    @foreach($modules as $mod)
                    <div class="access-item">
                        <div class="access-icon" style="background:{{ $mod['access'] ? '#eef2ff' : '#f1f5f9' }};">{{ $mod['icon'] }}</div>
                        <div>
                            <div class="access-name">{{ $mod['name'] }}</div>
                            <div class="access-level">{{ $mod['level'] }}</div>
                        </div>
                        <div class="access-check {{ $mod['access'] ? 'check-yes' : 'check-no' }}">
                            {{ $mod['access'] ? '✓' : '—' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pp-card activity-card">
                <div class="pp-section-title">Recent Activity</div>
                <div class="activity-list">
                    @if(isset($recentActivity) && count($recentActivity) > 0)
                        @foreach($recentActivity as $act)
                        <div class="activity-item">
                            <div class="act-dot" style="background:#eef2ff;">🔹</div>
                            <div class="act-body">
                                <div class="act-msg">{{ $act->description }}</div>
                                <div class="act-time">{{ \Carbon\Carbon::parse($act->created_at)->diffForHumans() }}</div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="activity-item">
                            <div class="act-dot" style="background:#dbeafe;">📦</div>
                            <div class="act-body">
                                <div class="act-msg">Logged into PrintCore ERP</div>
                                <div class="act-time">Just now</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="act-dot" style="background:#dcfce7;">✅</div>
                            <div class="act-body">
                                <div class="act-msg">Profile viewed</div>
                                <div class="act-time">{{ now()->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="act-dot" style="background:#ede9fe;">🎨</div>
                            <div class="act-body">
                                <div class="act-msg">Account created successfully</div>
                                <div class="act-time">{{ isset($user->created_at) ? \Carbon\Carbon::parse($user->created_at)->diffForHumans() : 'Some time ago' }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pp-card security-card">
                <div class="pp-section-title">Security & Account</div>
                <div class="sec-item">
                    <div class="sec-left">
                        <span class="sec-icon">🔒</span>
                        <div>
                            <div class="sec-label">Password</div>
                            <div class="sec-sub">Last changed: Unknown</div>
                        </div>
                    </div>
                    <a href="/settings" style="font-size:12px;font-weight:700;color:#6366f1;text-decoration:none;">Change →</a>
                </div>
                <div class="sec-item">
                    <div class="sec-left">
                        <span class="sec-icon">✉️</span>
                        <div>
                            <div class="sec-label">Email</div>
                            <div class="sec-sub">{{ session('email') ?? 'Not set' }}</div>
                        </div>
                    </div>
                    <span class="sec-badge sec-ok">Verified</span>
                </div>
                <div class="sec-item">
                    <div class="sec-left">
                        <span class="sec-icon">🛡️</span>
                        <div>
                            <div class="sec-label">Role</div>
                            <div class="sec-sub">{{ ucfirst(session('role') ?? 'User') }} access level</div>
                        </div>
                    </div>
                    <span class="sec-badge sec-ok">Active</span>
                </div>
                <div style="margin-top:14px;">
                    <a href="/settings" style="
                        display:inline-flex;align-items:center;gap:7px;
                        width:100%;justify-content:center;
                        padding:11px 16px;
                        background:linear-gradient(140deg,#4f46e5,#818cf8);
                        color:#fff;border:none;border-radius:11px;
                        font-size:13.5px;font-weight:700;text-decoration:none;
                        box-shadow:0 4px 14px rgba(79,70,229,0.25);
                        transition:all 0.2s;
                    " onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        ⚙️ Edit Profile & Settings
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection