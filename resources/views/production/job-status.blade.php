@extends('layouts.app')
@section('content')

<style>

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.page-wrap {
    font-family: 'DM Sans', sans-serif; padding: 30px 30px 60px;
    min-height: 100vh; background: #e8eaf0; color: #0f1117;
    margin-left: -15px; margin-right: -15px; margin-top: -20px;
    width: calc(100% + 30px); position: relative; overflow: hidden;
}
.page-wrap::before { content:''; position:absolute; top:-100px; right:-60px; width:500px; height:500px; background:radial-gradient(circle,rgba(99,102,241,0.09) 0%,transparent 70%); border-radius:50%; pointer-events:none; z-index:0; }
.page-wrap::after  { content:''; position:absolute; bottom:-80px; left:-40px; width:380px; height:380px; background:radial-gradient(circle,rgba(16,185,129,0.06) 0%,transparent 70%); border-radius:50%; pointer-events:none; z-index:0; }
.page-wrap > * { position: relative; z-index: 1; }
.topbar { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:26px; animation:slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both; flex-wrap:wrap; gap:12px; }
.topbar-left .eyebrow { font-size:11px; font-weight:600; letter-spacing:0.15em; text-transform:uppercase; color:#6366f1; margin-bottom:5px; }
.topbar-left h1 { font-family:'Instrument Serif',Georgia,serif; font-size:30px; font-weight:400; color:#1e2235; line-height:1.1; letter-spacing:-0.4px; }
.topbar-left h1 em { font-style:italic; color:#6366f1; }

.topbar-right { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.topbar-badge { display:flex; align-items:center; gap:6px; background:#fff; border:1px solid rgba(0,0,0,0.07); border-radius:40px; padding:7px 16px; font-size:12px; font-weight:600; color:#6b7280; box-shadow:0 1px 6px rgba(0,0,0,0.05); }
.topbar-badge .dot { width:7px; height:7px; border-radius:50%; background:#10b981; box-shadow:0 0 6px rgba(16,185,129,0.5); animation:pulse 2s ease infinite; }
.btn-back { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600; color:#6b7280; background:#fff; border:1px solid rgba(0,0,0,0.08); border-radius:10px; text-decoration:none; box-shadow:0 1px 6px rgba(0,0,0,0.04); transition:all 0.18s; }
.btn-back:hover { background:#f4f5f7; color:#374151; text-decoration:none; }

.section-label { font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#9ca3af; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
.section-label::before { content:''; width:3px; height:13px; background:#6366f1; border-radius:2px; }
.light-card { background:#fff; border:1px solid rgba(0,0,0,0.06); border-radius:16px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.04); }
.light-card-head { display:flex; align-items:center; gap:10px; padding:15px 18px; border-bottom:1px solid rgba(0,0,0,0.05); }
.lch-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }

.lch-title { font-family:'Instrument Serif',Georgia,serif; font-size:14px; color:#1e2235; }
.lch-count { margin-left:auto; font-size:11px; color:#9ca3af; background:#f4f5f7; padding:2px 9px; border-radius:20px; border:1px solid rgba(0,0,0,0.06); }
.status-pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:20px; font-size:11.5px; font-weight:700; border:1px solid transparent; }
.status-pill::before { content:''; width:5px; height:5px; border-radius:50%; flex-shrink:0; }

.s-completed { background:#f0fdf4; color:#059669; border-color:#bbf7d0; } .s-completed::before { background:#22c55e; }
.s-pending   { background:#fff7ed; color:#d97706; border-color:#fed7aa; } .s-pending::before   { background:#f97316; }
.s-indesign  { background:#faf5ff; color:#7c3aed; border-color:#ddd6fe; } .s-indesign::before  { background:#a855f7; }
.s-approved  { background:#f0fdf4; color:#059669; border-color:#bbf7d0; } .s-approved::before  { background:#22c55e; }
.s-rejected  { background:#fff1f2; color:#be123c; border-color:#fecdd3; } .s-rejected::before  { background:#f43f5e; }
.s-new       { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; } .s-new::before       { background:#3b82f6; }
.empty-state { text-align:center; padding:50px 20px; }

.empty-icon  { font-size:38px; margin-bottom:12px; opacity:0.35; }
.empty-state p { font-size:13px; color:#b0b5c4; }
.strip-card { background:#fff; border:1px solid rgba(0,0,0,0.06); border-radius:14px; padding:18px 16px; position:relative; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.04); transition:transform 0.2s,box-shadow 0.2s; }
.strip-card:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(99,102,241,0.09); }

.strip-card .sc-accent { position:absolute; top:0; left:0; width:3px; height:100%; border-radius:14px 0 0 14px; }
.sc-label { font-size:10.5px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#9ca3af; margin-bottom:6px; }
.sc-val { font-family:'Instrument Serif',Georgia,serif; font-size:24px; color:#1e2235; letter-spacing:-0.4px; line-height:1; }
.sc-val .sym { font-size:13px; color:#9ca3af; margin-right:1px; }
.sc-sub { font-size:11px; color:#b0b5c4; margin-top:5px; }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

.jobs-list { display:flex; flex-direction:column; gap:14px; animation:fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both; }
.job-card { background:#fff; border:1px solid rgba(0,0,0,0.06); border-radius:16px; padding:20px 22px; box-shadow:0 2px 10px rgba(0,0,0,0.04); transition:transform 0.2s,box-shadow 0.2s; display:flex; gap:18px; align-items:flex-start; flex-wrap:wrap; }
.job-card:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(99,102,241,0.09); }
.job-icon { width:46px; height:46px; border-radius:13px; background:rgba(99,102,241,0.08); display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.job-main { flex:1; min-width:200px; }

.job-id { font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#9ca3af; margin-bottom:4px; }
.job-service { font-family:'Instrument Serif',Georgia,serif; font-size:17px; color:#1e2235; letter-spacing:-0.2px; margin-bottom:6px; }
.job-meta { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
.job-meta-item { font-size:12px; color:#9ca3af; display:flex; align-items:center; gap:4px; }

.job-right { display:flex; flex-direction:column; align-items:flex-end; gap:10px; flex-shrink:0; }
.progress-section { width:100%; margin-top:14px; }
.progress-label-row { display:flex; justify-content:space-between; font-size:11.5px; color:#9ca3af; margin-bottom:6px; }
.progress-track { height:6px; background:#f0f2f9; border-radius:3px; overflow:hidden; }
.progress-fill { height:100%; border-radius:3px; transition:width 0.8s ease; }
.steps-row { display:flex; align-items:center; gap:0; margin-top:14px; }

.step-item { display:flex; flex-direction:column; align-items:center; gap:4px; flex:1; position:relative; }
.step-item:not(:last-child)::after { content:''; position:absolute; top:11px; left:60%; width:80%; height:2px; background:#f0f2f9; z-index:0; }
.step-item.done:not(:last-child)::after { background:linear-gradient(90deg,#10b981,#6ee7b7); }
.step-dot { width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; z-index:1; flex-shrink:0; border:2px solid #e9ebef; background:#fff; color:#b0b5c4; }
.step-dot.done    { background:#10b981; border-color:#10b981; color:#fff; }

.step-dot.current { background:#6366f1; border-color:#6366f1; color:#fff; box-shadow:0 0 0 4px rgba(99,102,241,0.15); }
.step-label { font-size:10px; font-weight:600; color:#b0b5c4; text-align:center; }
.step-label.done    { color:#10b981; }
.step-label.current { color:#6366f1; }
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>Job <em>Status</em></h1>
        </div>
        <div class="topbar-right">
            <a href="/production/dashboard" class="btn-back">← Dashboard</a>
            <div class="topbar-badge"><span class="dot"></span>{{ now()->format('D, d M Y') }}</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px;animation:fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;">
        <div class="strip-card"><div class="sc-accent" style="background:#6366f1;"></div><div class="sc-label">Total Jobs</div><div class="sc-val">{{ count($jobs) }}</div><div class="sc-sub">All time</div></div>
        <div class="strip-card"><div class="sc-accent" style="background:#3b82f6;"></div><div class="sc-label">New</div><div class="sc-val" style="color:#2563eb;">{{ collect($jobs)->where('status','Quotation')->count() }}</div><div class="sc-sub">Just ordered</div></div>
        <div class="strip-card"><div class="sc-accent" style="background:#a855f7;"></div><div class="sc-label">In Progress</div><div class="sc-val" style="color:#7c3aed;">{{ collect($jobs)->whereIn('status',['In Design','Assigned','Production'])->count() }}</div><div class="sc-sub">Being worked on</div></div>
        <div class="strip-card"><div class="sc-accent" style="background:#10b981;"></div><div class="sc-label">Completed</div><div class="sc-val" style="color:#059669;">{{ collect($jobs)->where('status','Completed')->count() }}</div><div class="sc-sub">Delivered</div></div>
    </div>

    @php
        $allSteps = ['Quotation','Assigned','In Design','Production','Completed'];
    @endphp

    @forelse($jobs as $job)
    @php
        $statusClass = match($job->status ?? '') {
            'Completed'  => 's-completed',
            'Pending'    => 's-pending',
            'In Design'  => 's-indesign',
            'New'        => 's-quotation',
            default      => 's-pending',
        };
        $currentIdx = array_search($job->status, $allSteps);
        $currentIdx = $currentIdx === false ? 0 : $currentIdx;
        $progressPct = round(($currentIdx / (count($allSteps)-1)) * 100);
    @endphp
    <div class="jobs-list" style="margin-bottom:0;">
    <div class="job-card">
        <div class="job-icon">📦</div>
        <div class="job-main">
            <div class="job-id">Order #{{ str_pad($job->id,4,'0',STR_PAD_LEFT) }}</div>
            <div class="job-service">{{ $job->service ?? 'Print Job' }}</div>
            <div class="job-meta">
                @if(isset($job->created_at))<div class="job-meta-item">📅 {{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }}</div>@endif
                @if(isset($job->designer_name) && $job->designer_name)<div class="job-meta-item">🎨 {{ $job->designer_name }}</div>@endif
                @if(isset($job->customer_name))<div class="job-meta-item">👤 {{ $job->customer_name }}</div>@endif
            </div>

            <div class="steps-row">
                @foreach($allSteps as $i => $step)
                @php
                    $cls = $i < $currentIdx ? 'done' : ($i == $currentIdx ? 'current' : '');
                @endphp
                <div class="step-item {{ $cls }}">
                    <div class="step-dot {{ $cls }}">{{ $i < $currentIdx ? '✓' : ($i+1) }}</div>
                    <div class="step-label {{ $cls }}">{{ $step }}</div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="job-right">
            <span class="status-pill {{ $statusClass }}">{{ $job->status ?? 'Pending' }}</span>
            @if(isset($job->total_price))<span style="font-family:'Instrument Serif',Georgia,serif;font-size:18px;color:#1e2235;letter-spacing:-0.3px;">₹{{ number_format($job->total_price,2) }}</span>@endif
        </div>
    </div>
    </div>
    @empty
    <div class="light-card">
        <div class="empty-state"><div class="empty-icon">📦</div><p>No jobs found. Place your first order to get started!</p></div>
    </div>
    @endforelse
</div>
@endsection