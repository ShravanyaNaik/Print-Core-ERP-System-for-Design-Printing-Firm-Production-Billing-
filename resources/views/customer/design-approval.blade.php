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
    background: #e8eaf0;
    color: #0f1117;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative; overflow: hidden;
}
.page-wrap::before {
    content: ''; position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.09) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap > * { position: relative; z-index: 1; }

/* TOPBAR */
.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 26px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 5px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 30px; font-weight: 400; color: #1e2235;
    line-height: 1.1; letter-spacing: -0.4px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.topbar-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    border-radius: 40px; padding: 7px 16px;
    font-size: 12px; font-weight: 600; color: #6b7280;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
}
.topbar-badge .dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; box-shadow: 0 0 6px rgba(16,185,129,0.5);
    animation: pulse 2s ease infinite;
}
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid rgba(0,0,0,0.08);
    border-radius: 10px; text-decoration: none;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04); transition: all 0.18s;
}
.btn-back:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

/* SUMMARY STRIP */
.summary-strip {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 24px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;
}
.strip-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px; padding: 18px 16px;
    position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.strip-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.09); }
.strip-card .sc-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 14px 0 0 14px;
}
.sc-label {
    font-size: 10.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 6px;
}
.sc-val {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 26px; letter-spacing: -0.4px; line-height: 1;
}
.sc-sub { font-size: 11px; color: #b0b5c4; margin-top: 5px; }

/* STATUS PILLS */
.status-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 30px;
    font-size: 12px; font-weight: 700; border: 1px solid transparent;
    backdrop-filter: blur(4px);
}
.status-pill::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; flex-shrink: 0;
}
.s-pending  { background: rgba(255,247,237,0.95); color: #d97706; border-color: rgba(253,215,170,0.8); }
.s-pending::before  { background: #f97316; box-shadow: 0 0 5px rgba(249,115,22,0.5); }
.s-approved { background: rgba(240,253,244,0.95); color: #059669; border-color: rgba(187,247,208,0.8); }
.s-approved::before { background: #22c55e; box-shadow: 0 0 5px rgba(34,197,94,0.5); }
.s-rejected { background: rgba(255,241,242,0.95); color: #be123c; border-color: rgba(254,205,211,0.8); }
.s-rejected::before { background: #f43f5e; box-shadow: 0 0 5px rgba(244,63,94,0.5); }

/* DESIGNS GRID */
.designs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 20px;
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}

/* DESIGN CARD — fully self-contained */
.design-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.07);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 14px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}
.design-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(99,102,241,0.12);
}

/* Image section */
.dc-image {
    position: relative;
    height: 220px;
    background: #f4f5f7;
    overflow: hidden;
    flex-shrink: 0;
}
.dc-image img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
    display: block;
}
.design-card:hover .dc-image img { transform: scale(1.04); }
.dc-status-overlay {
    position: absolute;
    top: 12px; right: 12px;
    z-index: 2;
}
.dc-no-image {
    width: 100%; height: 100%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 8px; color: #b0b5c4;
}
.dc-no-image-icon { font-size: 38px; opacity: 0.35; }
.dc-no-image-text { font-size: 12.5px; }

/* Card body */
.dc-body {
    padding: 18px 20px 14px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0;
}
.dc-order-id {
    font-size: 10.5px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 5px;
}
.dc-service {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 18px; font-weight: 400; color: #1e2235;
    letter-spacing: -0.2px; margin-bottom: 10px; line-height: 1.2;
}
.dc-meta {
    display: flex; align-items: center; gap: 14px;
    margin-bottom: 16px; flex-wrap: wrap;
}
.dc-meta-item {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12.5px; color: #7c8394;
    background: #f8f9fc; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 20px; padding: 3px 10px;
}
.dc-comment-label {
    font-size: 10.5px; font-weight: 700; letter-spacing: 0.09em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 7px;
}
.dc-textarea {
    width: 100%;
    padding: 10px 13px;
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    color: #1e2235; background: #f8f9fc;
    border: 1.5px solid rgba(0,0,0,0.08);
    border-radius: 10px; outline: none;
    resize: vertical; min-height: 78px;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    margin-bottom: 14px;
}
.dc-textarea:focus {
    border-color: #6366f1; background: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
}
.dc-textarea::placeholder { color: #c4cad4; }

.dc-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: auto;
}
.btn-approve {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 12px 16px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 700;
    color: #fff;
    background: linear-gradient(140deg, #10b981, #059669);
    border: none; border-radius: 11px; cursor: pointer;
    box-shadow: 0 4px 12px rgba(16,185,129,0.30);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16,185,129,0.42);
}
.btn-reject {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 12px 16px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 700;
    color: #be123c;
    background: #fff1f2;
    border: 1.5px solid #fecdd3;
    border-radius: 11px; cursor: pointer;
    transition: all 0.2s;
}
.btn-reject:hover {
    background: #ffe4e6; border-color: #f43f5e;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(244,63,94,0.18);
}

.dc-actioned {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 16px; border-radius: 11px;
    font-size: 13px; font-weight: 600;
    grid-column: span 2;
}
.dc-actioned-approved {
    background: #f0fdf4; color: #059669; border: 1px solid #bbf7d0;
}
.dc-actioned-rejected {
    background: #fff1f2; color: #be123c; border: 1px solid #fecdd3;
}

.empty-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px; padding: 60px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both;
}
.empty-icon { font-size: 42px; margin-bottom: 14px; opacity: 0.35; }
.empty-card p { font-size: 14px; color: #b0b5c4; }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

@media (max-width: 720px) {
    .designs-grid { grid-template-columns: 1fr; }
    .summary-strip { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>Design <em>Approval</em></h1>
        </div>
        <div class="topbar-right">
            <a href="/customer/dashboard" class="btn-back">← Dashboard</a>
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    @php
        $pending  = isset($designs) ? collect($designs)->whereNotIn('status',['Approved','Rejected'])->count() : 0;
        $approved = isset($designs) ? collect($designs)->where('status','Approved')->count() : 0;
        $rejected = isset($designs) ? collect($designs)->where('status','Rejected')->count() : 0;
    @endphp

    <div class="summary-strip">
        <div class="strip-card">
            <div class="sc-accent" style="background:#f59e0b;"></div>
            <div class="sc-label">Awaiting Review</div>
            <div class="sc-val" style="color:#d97706;">{{ $pending }}</div>
            <div class="sc-sub">Needs your action</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#10b981;"></div>
            <div class="sc-label">Approved</div>
            <div class="sc-val" style="color:#059669;">{{ $approved }}</div>
            <div class="sc-sub">Ready to print</div>
        </div>
        <div class="strip-card">
            <div class="sc-accent" style="background:#ef4444;"></div>
            <div class="sc-label">Rejected</div>
            <div class="sc-val" style="color:#dc2626;">{{ $rejected }}</div>
            <div class="sc-sub">Revision requested</div>
        </div>
    </div>

    @forelse($designs as $design)
        @if($loop->first)
        <div class="designs-grid">
        @endif

        <div class="design-card">

            <div class="dc-image">
                @if($design->artwork_file)
                    <img src="{{ asset('storage/'.$design->artwork_file) }}"
                         alt="Artwork for order #{{ $design->order_id ?? $design->id }}">
                @else
                    <div class="dc-no-image">
                        <span class="dc-no-image-icon">🎨</span>
                        <span class="dc-no-image-text">No artwork uploaded yet</span>
                    </div>
                @endif
                <div class="dc-status-overlay">
                    @if(($design->design_approval ?? '') === 'Approved')
    <span class="status-pill s-approved">✓ Approved</span>

@elseif(($design->design_approval ?? '') === 'Rejected')
    <span class="status-pill s-rejected">✕ Rejected</span>

@else
    <span class="status-pill s-pending">● Pending Review</span>
@endif
                </div>
            </div>

            <div class="dc-body">
                <form method="POST"
                      action="/customer/design-approval/{{ $design->id }}"
                      style="display:flex; flex-direction:column; flex:1; gap:0;">
                    @csrf

                    <div class="dc-order-id">Order #{{ str_pad($design->order_id ?? $design->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="dc-service">{{ $design->service ?? ($design->order->service ?? 'Design Job') }}</div>

                    <div class="dc-meta">
                        <span class="dc-meta-item">
                            🎨 {{ $design->designer_name ?? 'Designer' }}
                        </span>
                        @if(isset($design->created_at))
                        <span class="dc-meta-item">
                            📅 {{ \Carbon\Carbon::parse($design->created_at)->format('d M Y') }}
                        </span>
                        @endif
                    </div>

                    <div class="dc-comment-label">Your Comments</div>
                    <textarea name="comments"
                              class="dc-textarea"
                              placeholder="Add a note or revision request...">{{ $design->approval_comment ?? '' }}</textarea>

                    <div class="dc-actions">
                        @if(($design->design_approval ?? '') === 'Approved')

<div class="dc-actioned dc-actioned-approved">
    ✅ Design Approved
</div>

@elseif(($design->design_approval ?? '') === 'Rejected')

<div class="dc-actioned dc-actioned-rejected">
    ✕ Design Rejected
</div>

@else
                            <button type="submit" name="status" value="Approved"
                                    class="btn-approve">
                                ✅ Approve
                            </button>
                            <button type="submit" name="status" value="Rejected"
                                    class="btn-reject">
                                ✕ Reject
                            </button>
                        @endif
                    </div>

                </form>
            </div>

        </div>

        @if($loop->last)
        </div>
        @endif

    @empty
        <div class="empty-card">
            <div class="empty-icon">🎨</div>
            <p>No designs awaiting your approval right now.</p>
        </div>
    @endforelse

</div>
@endsection