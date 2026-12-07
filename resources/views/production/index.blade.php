@extends('layouts.app')

@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.pj-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 48px;
    min-height: 100vh;
    background: #f4f5f7;
    color: #1a1d23;
    margin-left: -15px;
    margin-right: -15px;
    margin-top: -20px;
    width: calc(100% + 30px);
}

.pj-topbar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 28px;
    margin-top: 5%;
    animation: pjFadeDown 0.5s ease both;
}
.pj-title {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #1a1d23;
    letter-spacing: -0.3px;
}
.pj-sub { font-size: 13px; color: #7c8394; margin-top: 2px; }

.pj-new-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(140deg, #10b981 0%, #059669 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 9px 18px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(16,185,129,0.30);
    transition: box-shadow 0.2s, transform 0.2s;
}
.pj-new-btn:hover {
    box-shadow: 0 8px 20px rgba(16,185,129,0.40);
    transform: translateY(-2px);
    color: #fff;
    text-decoration: none;
}

.pj-card {
    background: #fff;
    border: 1px solid #e9ebef;
    border-radius: 16px;
    overflow: hidden;
    animation: pjFadeUp 0.55s ease 0.1s both;
}
.pj-card-head {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-bottom: 1px solid #f0f2f5;
    background: #fafbfc;
}
.pj-head-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; flex-shrink: 0; }
.pj-head-title {
    font-family: 'Syne', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: #1a1d23;
}

.pj-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.pj-table thead tr { background: #f9fafb; }
.pj-table th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #f0f2f5;
}
.pj-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f9fafb;
    color: #374151;
    vertical-align: middle;
}
.pj-table tr:last-child td { border-bottom: none; }
.pj-table tbody tr:hover td { background: #fafffe; }

.pj-id { font-size: 12px; color: #7c8394; font-weight: 500; }

.pj-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    background: #dbeafe;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}

/* Status pills */
.pj-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid transparent;
}
.pj-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.pjp-started   { background: #fff3e0; color: #bf360c; border-color: #ffb74d; }
.pjp-started::before  { background: #fb8c00; }
.pjp-printed   { background: #e3f2fd; color: #0d47a1; border-color: #42a5f5; }
.pjp-printed::before  { background: #1e88e5; }
.pjp-qc        { background: #e8f5e9; color: #1b5e20; border-color: #66bb6a; }
.pjp-qc::before       { background: #43a047; }
.pjp-dispatch  { background: #ede9fe; color: #5b21b6; border-color: #a78bfa; }
.pjp-dispatch::before { background: #7c3aed; }
.pjp-default   { background: #f1f5f9; color: #334155; border-color: #94a3b8; }
.pjp-default::before  { background: #64748b; }

/* Inline form action row */
.pj-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.pj-sel {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    color: #1a1d23;
    outline: none;
    cursor: pointer;
}
.pj-sel:focus { border-color: #2563eb; }
.pj-remark {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    color: #1a1d23;
    outline: none;
    width: 130px;
}
.pj-remark::placeholder { color: #9ca3af; }
.pj-remark:focus { border-color: #2563eb; background: #fff; }
.pj-upd-btn {
    background: linear-gradient(140deg, #2563eb 0%, #1d4ed8 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: opacity 0.15s;
    box-shadow: 0 2px 8px rgba(37,99,235,0.25);
}
.pj-upd-btn:hover { opacity: 0.88; }
.pj-sep { width: 1px; height: 22px; background: #e5e7eb; margin: 0 4px; }
.pj-rework-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff3e0;
    color: #b45309;
    border: 1px solid #fcd34d;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background 0.15s;
}
.pj-rework-btn:hover { background: #fde68a; color: #92400e; text-decoration: none; }
.pj-reject-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff1f2;
    color: #9f1239;
    border: 1px solid #fda4af;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background 0.15s;
}
.pj-reject-btn:hover { background: #ffe4e6; color: #881337; text-decoration: none; }

@keyframes pjFadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes pjFadeDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
</style>

<div class="pj-wrap">

    <div class="pj-topbar" style="margin-top:1%;">
        <div>
            <div class="pj-title">Production Job Orders</div>
            <div class="pj-sub">Track and update print job statuses in real time.</div>
        </div>
        <a href="{{ url('/production/create') }}" class="pj-new-btn">
            + Create job
        </a>
    </div>

    <div class="pj-card">
        <div class="pj-card-head">
            <span class="pj-head-dot"></span>
            <span class="pj-head-title">All Production Jobs</span>
        </div>

        <table class="pj-table">
            <thead>
                <tr>
                    <th style="width:7%">ID</th>
                    <th style="width:14%">Print type</th>
                    <th style="width:16%">Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td><span class="pj-id">#{{ $job->id }}</span></td>
                    <td><span class="pj-tag">{{ ucfirst($job->print_type) }}</span></td>
                    <td>
                        @php
                            $pjPill = match($job->status) {
                                'Printing Started'   => 'pjp-started',
                                'Printing Completed' => 'pjp-printed',
                                'Quality Check'      => 'pjp-qc',
                                'Ready for Dispatch' => 'pjp-dispatch',
                                default              => 'pjp-default',
                            };
                        @endphp
                        <span class="pj-pill {{ $pjPill }}">{{ $job->status }}</span>
                    </td>
                    <td>
                        <form method="POST" action="/production/status/{{ $job->id }}">
                            @csrf
                            <div class="pj-actions">
                                <select name="status" class="pj-sel">
                                    <option @selected($job->status=='Printing Started')>Printing Started</option>
                                    <option @selected($job->status=='Printing Completed')>Printing Completed</option>
                                    <option @selected($job->status=='Quality Check')>Quality Check</option>
                                    <option @selected($job->status=='Ready for Dispatch')>Ready for Dispatch</option>
                                </select>
                                <input type="text" name="remarks" class="pj-remark" placeholder="Remarks...">
                                <button type="submit" class="pj-upd-btn">Update</button>
                                <div class="pj-sep"></div>
                                <a href="/production/rework/{{ $job->id }}" class="pj-rework-btn">&#8635; Rework</a>
                                <a href="/production/reject/{{ $job->id }}" class="pj-reject-btn">&times; Reject</a>
                            </div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection