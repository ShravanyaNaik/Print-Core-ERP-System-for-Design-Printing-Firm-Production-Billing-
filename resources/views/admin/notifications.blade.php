@extends('layouts.app')
@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap');
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 30px 30px 60px;
    min-height: 100vh;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative; overflow: hidden;
}
.page-wrap::before {
    content: ''; position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.07) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(16,185,129,0.05) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap > * { position: relative; z-index: 1; }

/* TOPBAR */
.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 24px; margin-top: 3%;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 5px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 28px; font-weight: 400; color: #1a1d23;
    line-height: 1.1; letter-spacing: -0.4px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right { display: flex; align-items: center; gap: 10px; }
.topbar-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    border-radius: 40px; padding: 7px 16px;
    font-size: 12px; font-weight: 600; color: #6b7280;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
}
.topbar-badge .live-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; box-shadow: 0 0 6px rgba(16,185,129,0.5);
    animation: pulse 2s ease infinite;
}

/* SUMMARY STRIP */
.summary-strip {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 22px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;
}
.strip-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px; padding: 16px 16px;
    position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.strip-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.09); }
.strip-card .sc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.sc-label { font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: #9ca3af; margin-bottom: 5px; }
.sc-val   { font-family: 'Instrument Serif', Georgia, serif; font-size: 22px; color: #1a1d23; letter-spacing: -0.3px; line-height: 1; }
.sc-sub   { font-size: 11px; color: #b0b5c4; margin-top: 4px; }

/* MARK ALL READ BTN */
.btn-mark-all {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 12.5px; font-weight: 600; color: #6366f1;
    background: #eef2ff; border: 1px solid #c7d2fe;
    border-radius: 10px; text-decoration: none; cursor: pointer;
    transition: all 0.18s;
}
.btn-mark-all:hover { background: #e0e7ff; border-color: #a5b4fc; text-decoration: none; color: #4f46e5; }

/* NOTIFICATION LIST */
.notif-list {
    display: flex; flex-direction: column; gap: 10px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.12s both;
}

/* INDIVIDUAL NOTIFICATION CARD */
.notif-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px; padding: 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex; align-items: stretch;
    position: relative;
}
.notif-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99,102,241,0.10);
}
.notif-card.unread { border-left: 3px solid #6366f1; }
.notif-card.unread .notif-accent { background: #6366f1; }

/* Left accent bar */
.notif-accent {
    width: 3px; flex-shrink: 0;
    background: transparent;
}

/* Icon bubble */
.notif-icon-wrap {
    padding: 16px 14px 16px 16px;
    display: flex; align-items: flex-start; flex-shrink: 0;
}
.notif-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; flex-shrink: 0;
}

/* Body */
.notif-body {
    flex: 1; padding: 16px 16px 16px 0;
    display: flex; flex-direction: column; gap: 4px;
}
.notif-message {
    font-size: 13.5px; font-weight: 500; color: #1a1d23; line-height: 1.45;
}
.notif-card.unread .notif-message { font-weight: 600; color: #0f1117; }
.notif-meta {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.notif-time {
    font-size: 11.5px; color: #9ca3af;
    display: flex; align-items: center; gap: 4px;
}
.notif-type-tag {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 8px; border-radius: 20px;
    font-size: 10.5px; font-weight: 700;
}

/* Unread indicator dot */
.unread-dot {
    position: absolute; top: 14px; right: 14px;
    width: 8px; height: 8px; border-radius: 50%;
    background: #6366f1;
    box-shadow: 0 0 6px rgba(99,102,241,0.5);
    animation: pulse 2s ease infinite;
}

/* Notification type colors */
.type-order   { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.type-payment { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.type-design  { background: #faf5ff; color: #6d28d9; border: 1px solid #ddd6fe; }
.type-stock   { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
.type-system  { background: #f4f5f7; color: #6b7280; border: 1px solid #e5e7eb; }

.icon-order   { background: #eff6ff; }
.icon-payment { background: #f0fdf4; }
.icon-design  { background: #faf5ff; }
.icon-stock   { background: #fff1f2; }
.icon-system  { background: #f4f5f7; }

/* EMPTY STATE */
.empty-state {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 70px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both;
}
.empty-icon { font-size: 48px; margin-bottom: 14px; opacity: 0.3; }
.empty-title {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 18px; color: #1a1d23; margin-bottom: 6px;
}
.empty-sub { font-size: 13px; color: #9ca3af; }

/* Animations */
@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

@media (max-width: 640px) {
    .summary-strip { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">System</div>
            <h1>My <em>Notifications</em></h1>
        </div>
        <div class="topbar-right">
            @if($notifications->count() > 0)
            <a href="{{ url('/notifications/mark-all-read') }}" class="btn-mark-all">
                ✔ Mark all as read
            </a>
            @endif
            <div class="topbar-badge">
                <span class="live-dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    {{-- SUMMARY STRIP --}}
    @php
        $total    = $notifications->count();
        $unread   = $notifications->whereNull('read_at')->count();
        $read     = $total - $unread;
    @endphp
    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#6366f1;"></div>
            <div class="sc-label">Total</div>
            <div class="sc-val">{{ $total }}</div>
            <div class="sc-sub">All notifications</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Unread</div>
            <div class="sc-val" style="color:#d97706;">{{ $unread }}</div>
            <div class="sc-sub">Needs attention</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Read</div>
            <div class="sc-val" style="color:#059669;">{{ $read }}</div>
            <div class="sc-sub">Already seen</div>
        </div>
    </div>

    {{-- NOTIFICATIONS --}}
    @if($notifications->count() > 0)

    <div class="notif-list">
        @foreach($notifications as $notification)
        @php
            $msg     = $notification->data['message'] ?? 'Notification';
            $isUnread = is_null($notification->read_at);

            /* Auto-detect type from message keywords */
            $msgLower = strtolower($msg);
            if (str_contains($msgLower, 'order') || str_contains($msgLower, 'quotation') || str_contains($msgLower, 'sales')) {
                $type = 'order';   $icon = '📦'; $tag = 'Order'; $tagClass = 'type-order'; $iconClass = 'icon-order';
            } elseif (str_contains($msgLower, 'payment') || str_contains($msgLower, 'invoice') || str_contains($msgLower, 'paid') || str_contains($msgLower, 'billing')) {
                $type = 'payment'; $icon = '💳'; $tag = 'Payment'; $tagClass = 'type-payment'; $iconClass = 'icon-payment';
            } elseif (str_contains($msgLower, 'design') || str_contains($msgLower, 'artwork') || str_contains($msgLower, 'approval')) {
                $type = 'design';  $icon = '🎨'; $tag = 'Design'; $tagClass = 'type-design'; $iconClass = 'icon-design';
            } elseif (str_contains($msgLower, 'stock') || str_contains($msgLower, 'inventory') || str_contains($msgLower, 'material')) {
                $type = 'stock';   $icon = '⚠️'; $tag = 'Stock Alert'; $tagClass = 'type-stock'; $iconClass = 'icon-stock';
            } else {
                $type = 'system';  $icon = '🔔'; $tag = 'System'; $tagClass = 'type-system'; $iconClass = 'icon-system';
            }
        @endphp

        <div class="notif-card {{ $isUnread ? 'unread' : '' }}">

            {{-- Icon --}}
            <div class="notif-icon-wrap">
                <div class="notif-icon {{ $iconClass }}">{{ $icon }}</div>
            </div>

            {{-- Body --}}
            <div class="notif-body">
                <div class="notif-message">{{ $msg }}</div>
                <div class="notif-meta">
                    <span class="notif-time">
                        🕐 {{ $notification->created_at->diffForHumans() }}
                    </span>
                    <span class="notif-type-tag {{ $tagClass }}">{{ $tag }}</span>
                    @if($isUnread)
                        <span class="notif-type-tag" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;">New</span>
                    @endif
                </div>
            </div>

            {{-- Unread dot --}}
            @if($isUnread)
                <div class="unread-dot"></div>
            @endif

        </div>
        @endforeach
    </div>

    @else

    {{-- EMPTY STATE --}}
    <div class="empty-state">
        <div class="empty-icon">🔔</div>
        <div class="empty-title">You're all caught up!</div>
        <div class="empty-sub">No notifications yet. We'll let you know when something needs your attention.</div>
    </div>

    @endif

</div>
@endsection