@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body {
    overflow-x: hidden;
}

.prod-dash {
    font-family: 'DM Sans', sans-serif;
    padding: 28px;
    min-height: calc(100vh - 70px);

    background: #f4f5f7;
    color: #1a1d23;

    width: 100%;
    margin: 0;
    position: relative;

    overflow: hidden;
}

.prod-dash::before {
    content: '';
    position: absolute; top: -100px; right: -60px;
    width: 440px; height: 440px;
    background: radial-gradient(circle, rgba(16,185,129,0.08) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.prod-dash::after {
    content: '';
    position: absolute; bottom: -80px; left: -40px;
    width: 360px; height: 360px;
    background: radial-gradient(circle, rgba(59,130,246,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.prod-dash > * { position: relative; z-index: 1; }

.pd-topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 26px; margin-top: 0;
    animation: fadeDown 0.5s ease both;
    flex-wrap: wrap; gap: 12px;
}
.pd-eyebrow {
    font-size: 11px; font-weight: 700; letter-spacing: 0.15em;
    text-transform: uppercase; color: #10b981; margin-bottom: 5px;
}
.pd-heading {
    font-family: 'Syne', sans-serif;
    font-size: 28px; font-weight: 800; color: #1a1d23; letter-spacing: -0.5px;
}
.pd-heading em { font-style: italic; color: #10b981; }
.pd-sub { font-size: 13px; color: #7c8394; margin-top: 4px; }
.pd-topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

.pd-date-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 40px;
    padding: 7px 16px; font-size: 12px; font-weight: 600; color: #6b7280;
    box-shadow: 0 1px 5px rgba(0,0,0,0.05);
}
.pd-date-badge::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; box-shadow: 0 0 6px rgba(16,185,129,0.5);
    animation: blink 2s ease infinite;
}
.pd-create-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: linear-gradient(140deg, #10b981, #059669);
    color: #fff; border: none; border-radius: 10px; padding: 9px 18px;
    font-size: 13px; font-weight: 700; text-decoration: none;
    box-shadow: 0 4px 14px rgba(16,185,129,0.28);
    transition: box-shadow 0.2s, transform 0.2s;
}
.pd-create-btn:hover { box-shadow: 0 8px 20px rgba(16,185,129,0.38); transform: translateY(-2px); color: #fff; text-decoration: none; }
.pd-jobs-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: #fff; color: #374151; border: 1px solid #e5e7eb;
    border-radius: 10px; padding: 9px 16px; font-size: 13px; font-weight: 600;
    text-decoration: none; transition: all 0.18s;
}
.pd-jobs-btn:hover { background: #f4f5f7; color: #1a1d23; text-decoration: none; }

.pd-stat-grid {
    display: grid; grid-template-columns: repeat(5, 1fr);
    gap: 14px; margin-bottom: 20px;
    animation: fadeUp 0.55s ease 0.06s both;
}
.pd-stat {
    background: #fff; border: 1px solid #e9ebef; border-radius: 16px;
    padding: 20px 18px 16px; position: relative; overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: transform 0.22s, box-shadow 0.22s;
    cursor: default;
}
.pd-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.07); }
.pd-stat .st-accent { position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 16px 16px 0 0; }
.st-icon  { font-size: 22px; margin-bottom: 12px; }
.st-val   { font-family: 'Syne', sans-serif; font-size: 30px; font-weight: 800; color: #1a1d23; line-height: 1; }
.st-label { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #9ca3af; margin-top: 5px; }
.st-sub   { font-size: 11px; color: #b0b5c4; margin-top: 3px; }

.pd-pipeline-hero {
    background: #fff; border: 1px solid #e9ebef; border-radius: 18px;
    padding: 24px 26px; margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.55s ease 0.10s both;
}
.pdp-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 22px; flex-wrap: wrap; gap: 10px;
}
.pdp-title {
    font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase; color: #9ca3af;
    display: flex; align-items: center; gap: 8px;
}
.pdp-title::before { content: ''; width: 3px; height: 13px; background: #10b981; border-radius: 2px; }
.pdp-total { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; color: #6b7280; }

.pdp-steps {
    display: flex; align-items: stretch; gap: 0;
    border-radius: 12px; overflow: hidden; border: 1px solid #f0f2f5;
}
.pdp-step {
    flex: 1; padding: 18px 14px; text-align: center;
    border-right: 1px solid #f0f2f5; position: relative;
    transition: background 0.18s;
}
.pdp-step:last-child { border-right: none; }
.pdp-step:hover { background: #fafbfc; }
.pdp-step-icon { font-size: 22px; margin-bottom: 8px; }
.pdp-step-count {
    font-family: 'Syne', sans-serif;
    font-size: 26px; font-weight: 800; line-height: 1;
    margin-bottom: 5px;
}
.pdp-step-name { font-size: 11.5px; font-weight: 600; color: #6b7280; line-height: 1.3; }
.pdp-step-bar {
    height: 4px; border-radius: 2px; margin: 10px auto 0;
    transition: width 0.8s cubic-bezier(0.16,1,0.3,1);
}

.pdp-step::after {
    content: '›';
    position: absolute; right: -11px; top: 50%; transform: translateY(-50%);
    font-size: 18px; color: #d1d5db; font-weight: 700; z-index: 2;
}
.pdp-step:last-child::after { display: none; }

.pd-main-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 16px; margin-bottom: 16px;
    animation: fadeUp 0.55s ease 0.14s both;
}

.pd-card {
    background: #fff; border: 1px solid #e9ebef; border-radius: 16px;
    overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.pd-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 15px 18px; border-bottom: 1px solid #f0f2f5; background: #fafbfc;
}
.pch-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.pch-title { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; color: #1a1d23; }
.pch-count { margin-left: auto; font-size: 11px; color: #7c8394; background: #f4f5f7; padding: 2px 8px; border-radius: 20px; }
.pch-link  { margin-left: auto; font-size: 12px; font-weight: 700; color: #10b981; text-decoration: none; transition: opacity 0.18s; }
.pch-link:hover { opacity: 0.7; text-decoration: none; }

.pd-jobs-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.pd-jobs-table thead tr { background: #f9fafb; }
.pd-jobs-table th { padding: 9px 14px; text-align: left; font-size: 10px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #f0f2f5; }
.pd-jobs-table td { padding: 12px 14px; border-bottom: 1px solid #f9fafb; color: #374151; vertical-align: middle; }
.pd-jobs-table tr:last-child td { border-bottom: none; }
.pd-jobs-table tbody tr:hover td { background: #f8fffb; }

.jt-id   { font-size: 11px; font-weight: 600; color: #7c8394; background: #f4f5f7; padding: 2px 8px; border-radius: 20px; border: 1px solid #e9ebef; display: inline-block; }
.jt-type { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }

.jt-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 10.5px; font-weight: 700; border: 1px solid transparent; }
.jt-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.jp-started  { background:#fff3e0; color:#bf360c; border-color:#ffb74d; }
.jp-started::before  { background:#fb8c00; }
.jp-printed  { background:#e3f2fd; color:#0d47a1; border-color:#42a5f5; }
.jp-printed::before  { background:#1e88e5; }
.jp-qc       { background:#e8f5e9; color:#1b5e20; border-color:#66bb6a; }
.jp-qc::before       { background:#43a047; }

.jp-dispatch { background:#ede9fe; color:#5b21b6; border-color:#a78bfa; }
.jp-dispatch::before { background:#7c3aed; }
.jp-rework   { background:#fffbeb; color:#92400e; border-color:#fcd34d; }
.jp-rework::before   { background:#f59e0b; animation: blink 1.5s ease infinite; }
.jp-rejected { background:#fff1f2; color:#9f1239; border-color:#fda4af; }
.jp-rejected::before { background:#f43f5e; }
.jp-default  { background:#f1f5f9; color:#334155; border-color:#94a3b8; }
.jp-default::before  { background:#64748b; }

.type-breakdown { padding: 16px 18px; }
.type-row {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 13px;
}
.type-row:last-child { margin-bottom: 0; }
.type-label { font-size: 13px; color: #374151; font-weight: 500; flex: 1; display: flex; align-items: center; gap: 7px; }
.type-bar-wrap { flex: 2; height: 7px; background: #f0f2f5; border-radius: 4px; overflow: hidden; }
.type-bar { height: 100%; border-radius: 4px; transition: width 0.9s cubic-bezier(0.16,1,0.3,1); }
.type-count { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 800; color: #1a1d23; min-width: 28px; text-align: right; }
.type-pct { font-size: 11px; color: #9ca3af; min-width: 34px; text-align: right; }

.pd-bottom-grid {
    display: grid; grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    animation: fadeUp 0.55s ease 0.18s both;
}

.priority-list { padding: 12px 16px 14px; display: flex; flex-direction: column; gap: 10px; }
.prio-item {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 14px; background: #f8f9fc; border: 1px solid #f0f2f5;
    border-radius: 11px; transition: border-color 0.18s;
}
.prio-item:hover { border-color: #d1fae5; }
.prio-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.prio-label { font-size: 13px; font-weight: 600; color: #1a1d23; flex: 1; }
.prio-count { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; }

.rework-list { padding: 12px 0 0; display: flex; flex-direction: column; }
.rw-item {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 18px; border-bottom: 1px solid #f9fafb;
    transition: background 0.15s;
}
.rw-item:last-child { border-bottom: none; }
.rw-item:hover { background: #fffbeb; }
.rw-id { font-size: 11.5px; font-weight: 600; color: #7c8394; }
.rw-type { flex: 1; font-size: 12.5px; font-weight: 500; color: #1a1d23; }
.rw-badge { font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px; background: #fffbeb; color: #92400e; border: 1px solid #fcd34d; }

.operator-list { padding: 12px 0 0; display: flex; flex-direction: column; }
.op-item {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 18px; border-bottom: 1px solid #f9fafb;
    transition: background 0.15s;
}
.op-item:last-child { border-bottom: none; }
.op-item:hover { background: #fafbfc; }
.op-avatar {
    width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
}
.op-name  { font-size: 13px; font-weight: 600; color: #1a1d23; flex: 1; }
.op-jobs  { font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 800; color: #1a1d23; }
.op-label { font-size: 10px; color: #9ca3af; text-align: right; }

.pd-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 36px 16px; gap: 8px; color: #9ca3af; }
.pd-empty .ei { font-size: 32px; opacity: 0.3; }
.pd-empty p   { font-size: 13px; }

.chart-container { position: relative; height: 200px; padding: 16px 18px 14px; }

@keyframes fadeDown { from{opacity:0;transform:translateY(-14px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp   { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes blink    { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.5;transform:scale(1.2);} }

@media(max-width:1100px) { .pd-bottom-grid{grid-template-columns:1fr 1fr;} }
@media(max-width:900px)  { .pd-stat-grid{grid-template-columns:repeat(3,1fr);} .pd-main-grid{grid-template-columns:1fr;} .pdp-steps{flex-wrap:wrap;} .pdp-step{min-width:45%;border:1px solid #f0f2f5;border-radius:10px;} .pdp-step::after{display:none;} }
@media(max-width:620px)  { .pd-stat-grid{grid-template-columns:repeat(2,1fr); gap:10px;} .pd-bottom-grid{grid-template-columns:1fr;} .prod-dash{padding:20px 16px 48px;} }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<div class="prod-dash">

    <div class="pd-topbar" style="margin-top:1%;">
        <div>
            <div class="pd-eyebrow">Production Module</div>
            <h1 class="pd-heading">Production <em>Dashboard</em></h1>
            <div class="pd-sub">Real-time overview of all print jobs and production pipeline.</div>
        </div>
        <div class="pd-topbar-right">
            <div class="pd-date-badge">{{ now()->format('D, d M Y') }}</div>
            <a href="{{ url('/production/index') }}" class="pd-jobs-btn">📋 All Jobs</a>
            <a href="{{ url('/production/create') }}" class="pd-create-btn">+ New Job</a>
        </div>
    </div>

    @php
    $totalJobs   = $jobs->count();
    $started     = $jobs->where('status','Printing Started')->count();
    $printed     = $jobs->where('status','Printing Completed')->count();
    $qc          = $jobs->where('status','Quality Check')->count();
    $dispatch    = $jobs->where('status','Ready for Dispatch')->count();
    $reworks     = $jobs->where('status','Rework')->count();
    $rejected    = $jobs->where('status','Rejected')->count();

    $activeJobs = $jobs->whereIn('status', [
    'Printing Started',
    'Completed',
    'Quality Check',
    'Rework'
])->count();

    $completedJobs = $jobs->whereIn('status', [
        'Completed',
        'Ready for Dispatch'
    ])->count();

    $completed = $totalJobs > 0
        ? round(($completedJobs / $totalJobs) * 100)
        : 0;

    $byType = $jobs->groupBy('print_type');

    $todayJobs = $jobs->filter(fn($j) =>
        isset($j->created_at) &&
        \Carbon\Carbon::parse($j->created_at)->isToday()
    )->count();
@endphp

    <div class="pd-stat-grid">
        <div class="pd-stat">
            <div class="st-accent" style="background:linear-gradient(90deg,#3b82f6,#60a5fa);"></div>
            <div class="st-icon">🖨️</div>
            <div class="st-val">{{ $totalJobs }}</div>
            <div class="st-label">Total Jobs</div>
            <div class="st-sub">All time</div>
        </div>
        <div class="pd-stat">
            <div class="st-accent" style="background:linear-gradient(90deg,#f59e0b,#fbbf24);"></div>
            <div class="st-icon">⚙️</div>
            <div class="st-val">{{ $activeJobs }}</div>
            <div class="st-label">Active Now</div>
            <div class="st-sub">In workflow</div>
        </div>
        <div class="pd-stat">
            <div class="st-accent" style="background:linear-gradient(90deg,#8b5cf6,#a78bfa);"></div>
            <div class="st-icon">📦</div>
            <div class="st-val">{{ $dispatch }}</div>
            <div class="st-label">Ready</div>
            <div class="st-sub">For dispatch</div>
        </div>
        <div class="pd-stat">
            <div class="st-accent" style="background:linear-gradient(90deg,#10b981,#34d399);"></div>
            <div class="st-icon">📊</div>
            <div class="st-val">{{ $completed }}%</div>
            <div class="st-label">Completion</div>
            <div class="st-sub">Rate</div>
        </div>
        <div class="pd-stat">
            <div class="st-accent" style="background:linear-gradient(90deg,#ef4444,#f87171);"></div>
            <div class="st-icon">🔄</div>
            <div class="st-val">{{ $reworks }}</div>
            <div class="st-label">Reworks</div>
            <div class="st-sub">Needs fix</div>
        </div>
    </div>

    <div class="pd-pipeline-hero">
        <div class="pdp-header">
            <div class="pdp-title">Production Pipeline — Live Status</div>
            <div class="pdp-total">{{ $totalJobs }} total jobs</div>
        </div>
        <div class="pdp-steps">
            @php
                $stages = [
                    ['label'=>'Printing<br>Started',   'icon'=>'⚙️',  'count'=>$started,  'color'=>'#f59e0b', 'bg'=>'#fffbeb'],
                    ['label'=>'Printing<br>Completed', 'icon'=>'🖨️', 'count'=>$completed,  'color'=>'#3b82f6', 'bg'=>'#eff6ff'],
                    ['label'=>'Quality<br>Check',      'icon'=>'🔍',  'count'=>$qc,       'color'=>'#10b981', 'bg'=>'#f0fdf4'],
                    ['label'=>'Ready for<br>Dispatch', 'icon'=>'📦',  'count'=>$dispatch, 'color'=>'#8b5cf6', 'bg'=>'#f5f3ff'],
                    ['label'=>'Rework<br>Required',    'icon'=>'🔄',  'count'=>$reworks,  'color'=>'#ef4444', 'bg'=>'#fff1f2'],
                ];
                $grandTotal = max(array_sum(array_column($stages,'count')), 1);
            @endphp
            @foreach($stages as $st)
            @php $pct = min(100, round(($st['count']/$grandTotal)*100)); @endphp
            <div class="pdp-step" style="background:{{ $pct > 0 ? $st['bg'] : '#fff' }};">
                <div class="pdp-step-icon">{{ $st['icon'] }}</div>
                <div class="pdp-step-count" style="color:{{ $st['color'] }};">{{ $st['count'] }}</div>
                <div class="pdp-step-name">{!! $st['label'] !!}</div>
                <div class="pdp-step-bar" style="width:{{ max(8, $pct) }}%;background:{{ $st['color'] }};opacity:0.4;"></div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="pd-main-grid">

        <div class="pd-card">
            <div class="pd-card-head">
                <span class="pch-dot" style="background:#10b981; animation:blink 2s ease infinite;"></span>
                <span class="pch-title">Recent Jobs</span>
                <a href="{{ url('/production/index') }}" class="pch-link">View all →</a>
            </div>
            @if($jobs->isEmpty())
                <div class="pd-empty"><div class="ei">🖨️</div><p>No production jobs yet.</p></div>
            @else
            <table class="pd-jobs-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs->sortByDesc('created_at')->take(8) as $job)
                    @php
                        $pc = match($job->status) {
                            'Printing Started'   => 'jp-started',
                            'Printing Completed' => 'jp-printed',
                            'Quality Check'      => 'jp-qc',
                            'Ready for Dispatch' => 'jp-dispatch',
                            'Rework'             => 'jp-rework',
                            'Rejected'           => 'jp-rejected',
                            default              => 'jp-default',
                        };
                        $custName = $job->order->customer_name ?? '—';
                    @endphp
                    <tr>
                        <td><span class="jt-id">#{{ str_pad($job->id,4,'0',STR_PAD_LEFT) }}</span></td>
                        <td><span class="jt-type">{{ ucfirst($job->print_type) }}</span></td>
                        <td style="font-size:12.5px;font-weight:500;color:#1a1d23;">{{ Str::limit($custName, 16) }}</td>
                        <td><span class="jt-pill {{ $pc }}">{{ $job->status }}</span></td>
                        <td style="font-size:11.5px;color:#9ca3af;">
                            {{ isset($job->created_at) ? \Carbon\Carbon::parse($job->created_at)->format('d M') : '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        <div class="pd-card">
            <div class="pd-card-head">
                <span class="pch-dot" style="background:#3b82f6;"></span>
                <span class="pch-title">Jobs by Print Type</span>
                <span class="pch-count">{{ $totalJobs }} total</span>
            </div>
            <div class="chart-container">
                <canvas id="typeDonut"></canvas>
            </div>
            <div class="type-breakdown">
                @php
                    $typeColors = ['Offset'=>'#3b82f6','Digital'=>'#8b5cf6','Flex'=>'#10b981','Screen'=>'#f59e0b','Large'=>'#ec4899','Other'=>'#6b7280'];
                    $typeTotal  = max($jobs->count(), 1);
                @endphp
                @foreach($byType as $typeName => $typeJobs)
                @php
                    $tCount = $typeJobs->count();
                    $tPct   = round(($tCount/$typeTotal)*100);
                    $tColor = $typeColors[$typeName] ?? '#6b7280';
                @endphp
                <div class="type-row">
                    <div class="type-label">
                        <span style="width:10px;height:10px;border-radius:3px;background:{{ $tColor }};display:inline-block;flex-shrink:0;"></span>
                        {{ ucfirst($typeName) }}
                    </div>
                    <div class="type-bar-wrap">
                        <div class="type-bar" style="width:{{ $tPct }}%;background:{{ $tColor }};"></div>
                    </div>
                    <span class="type-count">{{ $tCount }}</span>
                    <span class="type-pct">{{ $tPct }}%</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    <div class="pd-bottom-grid">

        <div class="pd-card">
            <div class="pd-card-head">
                <span class="pch-dot" style="background:#f59e0b;"></span>
                <span class="pch-title">Priority Breakdown</span>
            </div>
            <div class="priority-list">
                @php
                    $urgent = $jobs->where('priority','Urgent')->count();
                    $high   = $jobs->where('priority','High')->count();
                    $normal = $jobs->where('priority','Normal')->count();
                    $unset  = $totalJobs - $urgent - $high - $normal;
                @endphp
                <div class="prio-item">
                    <div class="prio-dot" style="background:#ef4444; box-shadow:0 0 5px rgba(239,68,68,0.4);"></div>
                    <span class="prio-label">🔴 Urgent</span>
                    <span class="prio-count" style="color:#dc2626;">{{ $urgent }}</span>
                </div>
                <div class="prio-item">
                    <div class="prio-dot" style="background:#f59e0b; box-shadow:0 0 5px rgba(245,158,11,0.4);"></div>
                    <span class="prio-label">🟡 High</span>
                    <span class="prio-count" style="color:#d97706;">{{ $high }}</span>
                </div>
                <div class="prio-item">
                    <div class="prio-dot" style="background:#10b981; box-shadow:0 0 5px rgba(16,185,129,0.4);"></div>
                    <span class="prio-label">🟢 Normal</span>
                    <span class="prio-count" style="color:#059669;">{{ $normal }}</span>
                </div>
                @if($unset > 0)
                <div class="prio-item">
                    <div class="prio-dot" style="background:#94a3b8;"></div>
                    <span class="prio-label">⚪ Not Set</span>
                    <span class="prio-count" style="color:#94a3b8;">{{ $unset }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="pd-card">
            <div class="pd-card-head">
                <span class="pch-dot" style="background:#f59e0b; animation:blink 1.5s ease infinite;"></span>
                <span class="pch-title">Rework Jobs</span>
                <span class="pch-count" style="{{ $reworks > 0 ? 'background:#fffbeb;color:#92400e;' : '' }}">{{ $reworks }}</span>
            </div>
            @if($jobs->where('status','Rework')->isEmpty())
                <div class="pd-empty"><div class="ei">✅</div><p>No rework jobs right now!</p></div>
            @else
            <div class="rework-list">
                @foreach($jobs->where('status','Rework')->take(6) as $rj)
                <div class="rw-item">
                    <span class="rw-id">#{{ str_pad($rj->id,4,'0',STR_PAD_LEFT) }}</span>
                    <span class="rw-type">{{ ucfirst($rj->print_type) }}</span>
                    <a href="/production/index" class="rw-badge" style="text-decoration:none;">↺ Fix</a>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="pd-card">
            <div class="pd-card-head">
                <span class="pch-dot" style="background:#8b5cf6;"></span>
                <span class="pch-title">Today's Summary</span>
            </div>
            <div class="priority-list">
                <div class="prio-item">
                    <span style="font-size:16px;">📅</span>
                    <span class="prio-label">Today's Jobs</span>
                    <span class="prio-count" style="color:#8b5cf6;">{{ $todayJobs }}</span>
                </div>
                <div class="prio-item">
                    <span style="font-size:16px;">🏭</span>
                    <span class="prio-label">In Production</span>
                    <span class="prio-count" style="color:#f59e0b;">{{ $activeJobs }}</span>
                </div>
                <div class="prio-item">
                    <span style="font-size:16px;">📦</span>
                    <span class="prio-label">Ready to Ship</span>
                    <span class="prio-count" style="color:#10b981;">{{ $dispatch }}</span>
                </div>
                <div class="prio-item">
                    <span style="font-size:16px;">❌</span>
                    <span class="prio-label">Rejected</span>
                    <span class="prio-count" style="color:#dc2626;">{{ $rejected }}</span>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.color       = '#9ca3af';

const typeLabels = @json($byType->keys()->toArray());
const typeCounts = @json($byType->map->count()->values()->toArray());
const typeColors = ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ec4899','#6b7280'];

const donutCtx = document.getElementById('typeDonut').getContext('2d');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: typeLabels,
        datasets: [{
            data: typeCounts,
            backgroundColor: typeColors.slice(0, typeLabels.length),
            borderColor: '#fff',
            borderWidth: 3,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
            legend: { position: 'right', labels: { font: { size: 11 }, boxWidth: 10, padding: 10 } },
            tooltip: {
                backgroundColor: '#1a1d23', titleColor: '#f9fafb',
                bodyColor: '#9ca3af', padding: 10, cornerRadius: 8,
            }
        }
    }
});
</script>

@endsection