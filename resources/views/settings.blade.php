@extends('layouts.app')
@section('page-title', 'Settings')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

/* ── PAGE WRAP ── */
.settings-page {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    padding: 32px 24px 60px;
    color: #1a1d23;
}

/* ── TOPBAR ── */
.sp-topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 28px; flex-wrap: wrap; gap: 12px;
    animation: fadeDown 0.5s ease both;
}
.sp-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: #0891b2; margin-bottom: 4px; }
.sp-heading { font-family: 'Syne', Georgia, sans-serif; font-size: 26px; font-weight: 800; color: #1a1d23; letter-spacing: -0.4px; }
.sp-heading em { font-style: italic; color: #0891b2; }
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
    text-decoration: none; transition: all 0.18s;
}
.btn-back:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

/* ── LAYOUT ── */
.sp-grid {
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 20px;
    animation: fadeUp 0.6s ease 0.08s both;
}

/* ── CARD BASE ── */
.sp-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}

/* ── LEFT: NAV SIDEBAR ── */
.sp-nav { padding: 12px; display: flex; flex-direction: column; gap: 3px; }
.sp-nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 10px;
    font-size: 13px; font-weight: 600; color: #6b7280;
    cursor: pointer; border: none; background: none; width: 100%; text-align: left;
    transition: all 0.18s;
}
.sp-nav-item:hover { background: #f4f5f7; color: #1a1d23; }
.sp-nav-item.active { background: #eef2ff; color: #4f46e5; }
.sp-nav-icon { font-size: 15px; flex-shrink: 0; }
.sp-nav-divider { height: 1px; background: #f0f2f5; margin: 8px 4px; }

/* ── RIGHT: CONTENT PANELS ── */
.sp-panels { display: flex; flex-direction: column; gap: 16px; }

/* Section title */
.sp-section-title {
    font-family: 'Syne', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: #9ca3af;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 18px;
}
.sp-section-title::before { content: ''; width: 3px; height: 13px; background: #0891b2; border-radius: 2px; }

/* Panel sections */
.sp-panel-body { padding: 22px 24px 24px; }

/* Flash messages */
.flash-ok {
    display: flex; align-items: center; gap: 10px;
    background: rgba(5,150,105,0.08); border: 1px solid rgba(5,150,105,0.2);
    border-radius: 11px; padding: 12px 16px; font-size: 13px;
    color: #059669; font-weight: 600; margin-bottom: 18px;
}
.flash-err {
    display: flex; align-items: center; gap: 10px;
    background: rgba(239,68,68,0.07); border: 1px solid rgba(239,68,68,0.2);
    border-radius: 11px; padding: 12px 16px; font-size: 13px;
    color: #dc2626; font-weight: 700; margin-bottom: 18px;
}

/* Field group */
.field-group { margin-bottom: 18px; }
.field-label {
    display: block; font-family: 'Syne', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 7px;
}
.field-label .opt { font-weight: 400; font-style: italic; text-transform: none; letter-spacing: 0; color: #b0b5c4; }
.field-required { color: #ef4444; margin-left: 2px; }

.field-input, .field-select {
    width: 100%; padding: 11px 14px;
    background: #f8f9fc; border: 1.5px solid rgba(0,0,0,0.08);
    border-radius: 11px; font-size: 14px; color: #1a1d23;
    font-family: 'DM Sans', sans-serif; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.field-input:focus, .field-select:focus {
    border-color: #0891b2; background: #fff;
    box-shadow: 0 0 0 3px rgba(8,145,178,0.10);
}
.field-input::placeholder { color: #c4cad4; }
.field-input[readonly] { background: #f4f5f7; color: #6b7280; cursor: not-allowed; }

/* Input with icon */
.input-icon-wrap { position: relative; }
.input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; pointer-events: none; }
.input-icon-wrap .field-input { padding-left: 38px; }

/* Password toggle */
.pwd-wrap { position: relative; }
.pwd-toggle {
    position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    font-size: 15px; color: #9ca3af; padding: 2px;
    transition: color 0.18s;
}
.pwd-toggle:hover { color: #0891b2; }
.pwd-wrap .field-input { padding-right: 42px; }

/* Password strength */
.pwd-strength { margin-top: 8px; }
.pwd-bars { display: flex; gap: 4px; margin-bottom: 4px; }
.pwd-bar { flex: 1; height: 4px; border-radius: 2px; background: #f0f2f5; transition: background 0.3s; }
.pwd-bar.filled-weak   { background: #ef4444; }
.pwd-bar.filled-fair   { background: #f59e0b; }
.pwd-bar.filled-good   { background: #10b981; }
.pwd-bar.filled-strong { background: #059669; }
.pwd-hint { font-size: 11px; color: #9ca3af; }

/* Field row */
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

/* Avatar upload */
.avatar-upload-wrap {
    display: flex; align-items: center; gap: 16px;
    padding: 16px; background: #f8f9fc; border: 1.5px dashed #e5e7eb;
    border-radius: 12px; cursor: pointer; margin-bottom: 18px;
    transition: border-color 0.2s, background 0.2s;
}
.avatar-upload-wrap:hover { border-color: #0891b2; background: #f0f9ff; }
.au-avatar {
    width: 60px; height: 60px; border-radius: 14px;
    background: linear-gradient(135deg, #4f46e5, #818cf8);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; font-weight: 800; color: #fff; flex-shrink: 0;
    overflow: hidden; position: relative;
}
.au-avatar img { width: 100%; height: 100%; object-fit: cover; }
.au-text .au-title { font-size: 13.5px; font-weight: 700; color: #1a1d23; }
.au-text .au-sub   { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }
.au-btn {
    margin-left: auto;
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 14px; font-size: 12px; font-weight: 700;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 8px;
    color: #6b7280; cursor: pointer; transition: all 0.18s; flex-shrink: 0;
}
.au-btn:hover { border-color: #0891b2; color: #0891b2; }

/* Submit button */
.sp-submit {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 28px; width: auto;
    background: linear-gradient(140deg, #0891b2, #0e7490);
    color: #fff; border: none; border-radius: 11px;
    font-size: 14px; font-weight: 700; font-family: 'DM Sans', sans-serif;
    cursor: pointer; box-shadow: 0 4px 14px rgba(8,145,178,0.28);
    transition: transform 0.2s, box-shadow 0.2s;
}
.sp-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(8,145,178,0.36); }
.sp-submit:active { transform: translateY(0); }

/* Danger zone */
.danger-zone {
    border: 1.5px solid #fecdd3; border-radius: 14px;
    padding: 18px 20px; margin-top: 4px;
}
.dz-title { font-size: 13px; font-weight: 700; color: #dc2626; margin-bottom: 8px; display: flex; align-items: center; gap: 7px; }
.dz-text  { font-size: 12.5px; color: #6b7280; margin-bottom: 14px; line-height: 1.5; }
.btn-danger-outline {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-size: 12.5px; font-weight: 700;
    background: #fff; border: 1.5px solid #fecdd3; border-radius: 9px;
    color: #dc2626; cursor: pointer; transition: all 0.18s;
}
.btn-danger-outline:hover { background: #fff1f2; border-color: #f87171; }

/* Notification toggles */
.notif-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 13px 0; border-bottom: 1px solid #f0f2f5;
}
.notif-item:last-child { border-bottom: none; }
.notif-left { display: flex; align-items: flex-start; gap: 10px; }
.notif-icon { font-size: 16px; margin-top: 1px; }
.notif-label { font-size: 13.5px; font-weight: 600; color: #1a1d23; }
.notif-sub   { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }

/* Toggle switch */
.toggle-wrap { position: relative; width: 42px; height: 24px; flex-shrink: 0; }
.toggle-wrap input { opacity: 0; width: 0; height: 0; position: absolute; }
.toggle-slider {
    position: absolute; inset: 0;
    background: #e5e7eb; border-radius: 24px; cursor: pointer;
    transition: background 0.25s;
}
.toggle-slider::before {
    content: ''; position: absolute;
    width: 18px; height: 18px; border-radius: 50%;
    background: #fff; left: 3px; top: 3px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    transition: transform 0.25s;
}
.toggle-wrap input:checked + .toggle-slider { background: #0891b2; }
.toggle-wrap input:checked + .toggle-slider::before { transform: translateX(18px); }

/* Animations */
@keyframes fadeDown { from{opacity:0;transform:translateY(-14px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp   { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }

@media(max-width:860px) {
    .sp-grid { grid-template-columns: 1fr; }
    .sp-nav  { display: grid; grid-template-columns: repeat(2,1fr); }
    .sp-nav-divider { display: none; }
}
@media(max-width:560px) {
    .settings-page { padding: 20px 16px 48px; }
    .field-row { grid-template-columns: 1fr; }
}
</style>

<div class="settings-page">

    {{-- TOPBAR --}}
    <div class="sp-topbar" style="margin-top:1%;">
        <div>
            <div class="sp-eyebrow">Account</div>
            <h1 class="sp-heading">Account <em>Settings</em></h1>
        </div>
        <a href="/profile" class="btn-back">← Profile</a>
    </div>

    <div class="sp-grid">

        {{-- LEFT: NAV --}}
        <div class="sp-card" style="height:fit-content; position:sticky; top:20px;">
            <div class="sp-nav">
                <button class="sp-nav-item active" onclick="showTab('profile', this)">
                    <span class="sp-nav-icon">👤</span> Profile
                </button>
                <button class="sp-nav-item" onclick="showTab('password', this)">
                    <span class="sp-nav-icon">🔒</span> Password
                </button>
                <button class="sp-nav-item" onclick="showTab('notifications', this)">
                    <span class="sp-nav-icon">🔔</span> Notifications
                </button>
                <div class="sp-nav-divider"></div>
                <button class="sp-nav-item" onclick="showTab('danger', this)" style="color:#dc2626;">
                    <span class="sp-nav-icon">⚠️</span> Danger Zone
                </button>
            </div>
        </div>

        {{-- RIGHT: PANELS --}}
        <div class="sp-panels">

            @if(session('success'))
                <div class="flash-ok">✅ {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="flash-err">⚠️ {{ $errors->first() }}</div>
            @endif

            {{-- ── PROFILE TAB ── --}}
            <div id="tab-profile" class="sp-card sp-panel-body">
                <div class="sp-section-title">Profile Information</div>

                {{-- Avatar upload --}}
                <div class="avatar-upload-wrap" onclick="document.getElementById('avatarFile').click()">
                    <div class="au-avatar">
                        @php $initial = strtoupper(substr(session('name') ?? 'U', 0, 1)); @endphp
                        {{ $initial }}
                    </div>
                    <div class="au-text">
                        <div class="au-title">Profile Photo</div>
                        <div class="au-sub">PNG, JPG up to 2MB</div>
                    </div>
                    <button type="button" class="au-btn">📷 Upload</button>
                    <input type="file" id="avatarFile" name="avatar" accept="image/*" style="display:none;">
                </div>

                <form method="POST" action="/settings/profile" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="field-row">
                        <div class="field-group">
                            <label class="field-label">Full Name <span class="field-required">*</span></label>
                            <div class="input-icon-wrap">
                                <span class="input-icon">👤</span>
                                <input type="text" name="name" class="field-input"
                                       value="{{ old('name', session('name')) }}"
                                       placeholder="Your full name" required>
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Email <span class="field-required">*</span></label>
                            <div class="input-icon-wrap">
                                <span class="input-icon">✉️</span>
                                <input type="email" name="email" class="field-input"
                                       value="{{ old('email', session('email')) }}"
                                       placeholder="your@email.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field-group">
                            <label class="field-label">Phone <span class="opt">(optional)</span></label>
                            <div class="input-icon-wrap">
                                <span class="input-icon">📱</span>
                                <input type="tel" name="phone" class="field-input"
                                       value="{{ old('phone', session('phone') ?? '') }}"
                                       placeholder="+91 9876543210">
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Role</label>
                            <div class="input-icon-wrap">
                                <span class="input-icon">🏷️</span>
                                <input type="text" class="field-input"
                                       value="{{ ucfirst(session('role') ?? 'User') }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Department <span class="opt">(optional)</span></label>
                        <div class="input-icon-wrap">
                            <span class="input-icon">🏢</span>
                            <input type="text" name="department" class="field-input"
                                   value="{{ old('department', session('department') ?? '') }}"
                                   placeholder="e.g. Sales, Design, Production">
                        </div>
                    </div>

                    <button type="submit" class="sp-submit">
                        💾 Save Changes
                    </button>
                </form>
            </div>

            {{-- ── PASSWORD TAB ── --}}
            <div id="tab-password" class="sp-card sp-panel-body" style="display:none;">
                <div class="sp-section-title">Change Password</div>

                <form method="POST" action="/settings/password">
                    @csrf
                    @method('PUT')

                    <div class="field-group">
                        <label class="field-label">Current Password <span class="field-required">*</span></label>
                        <div class="pwd-wrap">
                            <input type="password" name="current_password" id="pwd0"
                                   class="field-input" placeholder="Enter current password" required>
                            <button type="button" class="pwd-toggle" onclick="togglePwd('pwd0', this)">👁️</button>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">New Password <span class="field-required">*</span></label>
                        <div class="pwd-wrap">
                            <input type="password" name="password" id="pwd1"
                                   class="field-input" placeholder="Minimum 8 characters"
                                   required oninput="checkStrength(this.value)">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('pwd1', this)">👁️</button>
                        </div>
                        <div class="pwd-strength">
                            <div class="pwd-bars">
                                <div class="pwd-bar" id="bar1"></div>
                                <div class="pwd-bar" id="bar2"></div>
                                <div class="pwd-bar" id="bar3"></div>
                                <div class="pwd-bar" id="bar4"></div>
                            </div>
                            <span class="pwd-hint" id="pwdHint">Enter a password</span>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Confirm New Password <span class="field-required">*</span></label>
                        <div class="pwd-wrap">
                            <input type="password" name="password_confirmation" id="pwd2"
                                   class="field-input" placeholder="Repeat new password" required>
                            <button type="button" class="pwd-toggle" onclick="togglePwd('pwd2', this)">👁️</button>
                        </div>
                    </div>

                    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:11px;padding:12px 14px;margin-bottom:18px;font-size:12.5px;color:#0369a1;line-height:1.5;">
                        💡 Use at least 8 characters with a mix of letters, numbers, and symbols for a strong password.
                    </div>

                    <button type="submit" class="sp-submit">🔐 Update Password</button>
                </form>
            </div>

            {{-- ── NOTIFICATIONS TAB ── --}}
            <div id="tab-notifications" class="sp-card sp-panel-body" style="display:none;">
                <div class="sp-section-title">Notification Preferences</div>

                <form method="POST" action="/settings/notifications">
                    @csrf
                    @method('PUT')

                    @php
                        $notifSettings = [
                            ['icon'=>'📦','name'=>'New Order',       'sub'=>'When a new order is placed by customer',    'key'=>'notif_new_order',      'default'=>true],
                            ['icon'=>'🎨','name'=>'Design Approval', 'sub'=>'When customer approves or rejects design',   'key'=>'notif_design',         'default'=>true],
                            ['icon'=>'⚠️','name'=>'Low Stock Alert', 'sub'=>'When inventory falls below minimum level',   'key'=>'notif_stock',          'default'=>true],
                            ['icon'=>'💰','name'=>'Payment Received','sub'=>'When an invoice payment is recorded',         'key'=>'notif_payment',        'default'=>false],
                            ['icon'=>'✅','name'=>'Job Completed',   'sub'=>'When a production job is marked complete',    'key'=>'notif_job_complete',   'default'=>false],
                            ['icon'=>'📊','name'=>'Daily Summary',   'sub'=>'Daily ERP activity report via email',         'key'=>'notif_daily_summary',  'default'=>false],
                        ];
                    @endphp

                    @foreach($notifSettings as $notif)
                    <div class="notif-item">
                        <div class="notif-left">
                            <span class="notif-icon">{{ $notif['icon'] }}</span>
                            <div>
                                <div class="notif-label">{{ $notif['name'] }}</div>
                                <div class="notif-sub">{{ $notif['sub'] }}</div>
                            </div>
                        </div>
                        <label class="toggle-wrap">
                            <input type="checkbox" name="{{ $notif['key'] }}" value="1"
                                   {{ (session($notif['key']) ?? $notif['default']) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    @endforeach

                    <div style="margin-top:18px;">
                        <button type="submit" class="sp-submit">🔔 Save Preferences</button>
                    </div>
                </form>
            </div>

            <div id="tab-danger" class="sp-card sp-panel-body" style="display:none;">
                <div class="sp-section-title">Danger Zone</div>

                <div class="danger-zone">
                    <div class="dz-title">⚠️ Delete Account</div>
                    <div class="dz-text">
                        Once you delete your account, all your data will be permanently removed.
                        This action cannot be undone. Please be absolutely certain.
                    </div>
                    <button type="button" class="btn-danger-outline"
                            onclick="if(confirm('Are you sure? This cannot be undone.')) window.location='/settings/delete'">
                        🗑️ Delete My Account
                    </button>
                </div>

                <div class="danger-zone" style="margin-top:14px;">
                    <div class="dz-title">🚪 Sign Out All Devices</div>
                    <div class="dz-text">
                        This will sign you out from all active sessions across all devices immediately.
                    </div>
                    <a href="/logout/all" class="btn-danger-outline" style="text-decoration:none;">
                        🔐 Sign Out Everywhere
                    </a>
                </div>
            </div>

        </div>{{-- /sp-panels --}}
    </div>{{-- /sp-grid --}}

</div>

<script>
// ── Tab switching ──────────────────────────────────────────────────────────
function showTab(name, btn) {
    ['profile','password','notifications','danger'].forEach(t => {
        const el = document.getElementById('tab-' + t);
        if(el) el.style.display = t === name ? '' : 'none';
    });
    document.querySelectorAll('.sp-nav-item').forEach(b => b.classList.remove('active'));
    if(btn) btn.classList.add('active');
}

// ── Password visibility toggle ────────────────────────────────────────────
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    if(inp.type === 'password') { inp.type = 'text'; btn.textContent = '🙈'; }
    else                        { inp.type = 'password'; btn.textContent = '👁️'; }
}

// ── Password strength meter ───────────────────────────────────────────────
function checkStrength(val) {
    let score = 0;
    if(val.length >= 8)             score++;
    if(/[A-Z]/.test(val))           score++;
    if(/[0-9]/.test(val))           score++;
    if(/[^A-Za-z0-9]/.test(val))    score++;

    const bars  = ['bar1','bar2','bar3','bar4'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    const cls    = ['', 'filled-weak','filled-fair','filled-good','filled-strong'];

    bars.forEach((id,i) => {
        const el = document.getElementById(id);
        el.className = 'pwd-bar' + (i < score ? ' ' + cls[score] : '');
    });
    document.getElementById('pwdHint').textContent = val.length > 0 ? (labels[score] || 'Weak') + ' password' : 'Enter a password';
}

// ── Avatar preview ────────────────────────────────────────────────────────
document.getElementById('avatarFile').addEventListener('change', function(){
    if(this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const av = document.querySelector('.au-avatar');
            av.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">`;
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

@endsection