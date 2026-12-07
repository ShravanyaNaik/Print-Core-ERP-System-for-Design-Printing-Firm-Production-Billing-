@extends('layouts.app')
@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.page-wrap{font-family:"DM Sans",sans-serif;padding:24px 24px 60px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}

/* Topbar */
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:"Syne",sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#6366f1,#4f46e5);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(99,102,241,0.30);}
.page-sub{font-size:13px;color:#7c8394;margin-top:3px;margin-left:46px;}
.btn-primary{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;box-shadow:0 4px 12px rgba(99,102,241,0.30);transition:transform 0.15s,box-shadow 0.15s;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(99,102,241,0.40);}

/* Summary cards */
.summary-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:20px;animation:fadeUp 0.5s ease 0.05s both;}
.scard{background:#fff;border:1px solid #e9ebef;border-radius:14px;padding:14px 16px;display:flex;flex-direction:column;gap:4px;}
.scard-label{font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.07em;}
.scard-value{font-family:"Syne",sans-serif;font-size:22px;font-weight:700;color:#1a1d23;line-height:1.1;}
.scard-sub{font-size:11.5px;color:#7c8394;}
.scard-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;margin-bottom:4px;}
.si-blue{background:#eef2ff;} .si-green{background:#f0fdf4;} .si-red{background:#fff1f2;} .si-orange{background:#fff7ed;} .si-purple{background:#faf5ff;}

/* Filter bar */
.filter-bar{background:#fff;border:1px solid #e9ebef;border-radius:14px;padding:12px 16px;margin-bottom:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;animation:fadeUp 0.5s ease 0.08s both;}
.filter-bar input,.filter-bar select{font-family:"DM Sans",sans-serif;font-size:12.5px;border:1px solid #e9ebef;border-radius:8px;padding:7px 12px;color:#374151;background:#f9fafb;outline:none;transition:border 0.15s;}
.filter-bar input:focus,.filter-bar select:focus{border-color:#6366f1;background:#fff;}
.filter-bar input[type=text]{flex:1;min-width:160px;}
.filter-bar input[type=date]{min-width:130px;}
.btn-filter{padding:7px 14px;background:#f4f5f7;border:1px solid #e9ebef;border-radius:8px;font-size:12.5px;font-weight:600;color:#374151;cursor:pointer;transition:all 0.15s;}
.btn-filter:hover{background:#eef2ff;border-color:#6366f1;color:#4f46e5;}
.btn-filter.active{background:#eef2ff;border-color:#6366f1;color:#4f46e5;}
.btn-clear{padding:7px 12px;border:none;background:transparent;font-size:12px;color:#9ca3af;cursor:pointer;}
.btn-clear:hover{color:#ef4444;}

/* Main table panel */
.main-panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.55s ease 0.1s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:14px 18px;border-bottom:1px solid #f0f2f5;}
.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:"Syne",sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 9px;border-radius:20px;}

.inv-table{width:100%;border-collapse:collapse;}
.inv-table thead tr{background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.inv-table th{padding:10px 14px;text-align:left;font-size:10px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.07em;white-space:nowrap;}
.inv-table td{padding:12px 14px;border-bottom:1px solid #f9fafb;font-size:12.5px;color:#374151;vertical-align:middle;}
.inv-table tr:last-child td{border-bottom:none;}
.inv-table tbody tr:hover td{background:#fafbff;}

.id-badge{display:inline-block;font-size:11px;font-weight:700;color:#6366f1;background:#eef2ff;padding:3px 8px;border-radius:6px;}
.customer-cell{display:flex;align-items:center;gap:8px;}
.cust-avatar{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;}
.cust-name{font-weight:600;color:#1a1d23;font-size:12.5px;}
.cust-phone{font-size:11px;color:#9ca3af;}

.amt-cell{font-weight:600;font-size:12.5px;color:#374151;}
.sym{font-size:10.5px;color:#9ca3af;margin-right:1px;}
.amt-final{font-weight:700;font-size:13px;color:#1a1d23;}
.amt-paid{font-weight:700;font-size:12.5px;color:#15803d;}
.amt-balance{font-weight:700;font-size:12.5px;color:#be123c;}
.amt-zero{color:#9ca3af;}

.status-pill{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;border:1px solid transparent;}
.status-pill::before{content:"";width:5px;height:5px;border-radius:50%;}
.s-paid{background:#f0fdf4;color:#15803d;border-color:#bbf7d0;} .s-paid::before{background:#22c55e;}
.s-pending{background:#fff1f2;color:#be123c;border-color:#fecdd3;} .s-pending::before{background:#f43f5e;}
.s-partial{background:#fff7ed;color:#c2410c;border-color:#fed7aa;} .s-partial::before{background:#f97316;}
.s-overdue{background:#fef2f2;color:#dc2626;border-color:#fca5a5;} .s-overdue::before{background:#dc2626;}

.tax-cell{font-size:11.5px;color:#7c3aed;font-weight:600;}
.tax-breakdown{font-size:10.5px;color:#9ca3af;line-height:1.5;}

.action-btns{display:flex;align-items:center;gap:6px;}
.act-btn{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;border:1px solid #e9ebef;background:#f9fafb;cursor:pointer;font-size:13px;transition:all 0.15s;text-decoration:none;color:inherit;}
.act-btn:hover{transform:translateY(-1px);box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.act-view:hover{background:#eef2ff;border-color:#6366f1;}
.act-print:hover{background:#f0fdf4;border-color:#22c55e;}
.act-share:hover{background:#fff7ed;border-color:#f97316;}
.act-pay:hover{background:#faf5ff;border-color:#8b5cf6;}
.act-edit:hover{background:#fffbeb;border-color:#f59e0b;}
.act-del:hover{background:#fff1f2;border-color:#f43f5e;}

.overdue-row td{background:#fff5f5 !important;}
.overdue-badge{display:inline-block;font-size:10px;font-weight:700;color:#dc2626;background:#fee2e2;padding:2px 6px;border-radius:4px;margin-left:5px;}
.due-date{font-size:11px;color:#9ca3af;}

.empty-state{text-align:center;padding:60px 20px;font-size:14px;color:#9ca3af;}
.empty-icon{font-size:40px;margin-bottom:12px;opacity:0.4;}

/* Delete confirm modal */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:1000;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.2s;}
.modal-overlay.active{opacity:1;pointer-events:all;}
.modal-box{background:#fff;border-radius:16px;padding:28px;width:360px;text-align:center;transform:translateY(16px);transition:transform 0.2s;}
.modal-overlay.active .modal-box{transform:translateY(0);}
.modal-icon{font-size:36px;margin-bottom:12px;}
.modal-title{font-family:"Syne",sans-serif;font-size:17px;font-weight:700;margin-bottom:6px;color:#1a1d23;}
.modal-sub{font-size:13px;color:#7c8394;margin-bottom:20px;}
.modal-actions{display:flex;gap:10px;justify-content:center;}
.btn-danger{padding:9px 20px;background:#ef4444;color:#fff;border:none;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;}
.btn-cancel{padding:9px 20px;background:#f4f5f7;border:1px solid #e9ebef;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;color:#374151;}

/* Pagination */
.pagination-wrap{padding:14px 18px;border-top:1px solid #f0f2f5;display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#7c8394;}
.page-links{display:flex;gap:4px;}
.page-links a,.page-links span{padding:5px 10px;border-radius:7px;border:1px solid #e9ebef;color:#374151;text-decoration:none;font-size:12px;font-weight:500;}
.page-links .active{background:#6366f1;color:#fff;border-color:#6366f1;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <!-- Topbar -->
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">🧾</div>Invoice Management</div>
            <div class="page-sub">Track, manage and share all customer invoices</div>
        </div>
        <a href="/billing/create" class="btn-primary">➕ New Invoice</a>
    </div>

    <!-- Summary Cards -->
    <div class="summary-row">
        <div class="scard">
            <div class="scard-icon si-blue">🧾</div>
            <div class="scard-label">Total Invoices</div>
            <div class="scard-value">{{ $invoices->count() }}</div>
            <div class="scard-sub">All time</div>
        </div>
        <div class="scard">
            <div class="scard-icon si-green">✅</div>
            <div class="scard-label">Paid</div>
            <div class="scard-value">{{ $paidCount }}</div>
            <div class="scard-sub" style="color:#15803d;">₹{{ number_format($paidAmount,2) }}</div>
        </div>
        <div class="scard">
            <div class="scard-icon si-red">⏳</div>
            <div class="scard-label">Pending</div>
            <div class="scard-value">{{ $pendingCount }}</div>
            <div class="scard-sub" style="color:#be123c;">₹{{ number_format($pendingAmount,2) }}</div>
        </div>
        <div class="scard">
            <div class="scard-icon si-orange">🔴</div>
            <div class="scard-label">Overdue</div>
            <div class="scard-value" style="color:#dc2626;">{{ $overdueCount }}</div>
            <div class="scard-sub" style="color:#dc2626;">Needs follow-up</div>
        </div>
        <div class="scard">
            <div class="scard-icon si-purple">💰</div>
            <div class="scard-label">Total Revenue</div>
            <div class="scard-value">₹{{ number_format($totalRevenue/1000,1) }}k</div>
            <div class="scard-sub">Outstanding: ₹{{ number_format($totalOutstanding,0) }}</div>
        </div>
    </div>

    <form method="GET" action="billing" class="filter-bar">
        <input type="text" name="search" placeholder="🔍 Search customer, invoice #…" value="{{ request('search') }}">
        <select name="status">
            <option value="">All Status</option>
            <option value="Paid" {{ request('status')=='Paid'?'selected':'' }}>Paid</option>
            <option value="Pending" {{ request('status')=='Pending'?'selected':'' }}>Pending</option>
            <option value="Partial" {{ request('status')=='Partial'?'selected':'' }}>Partial</option>
            <option value="Overdue" {{ request('status')=='Overdue'?'selected':'' }}>Overdue</option>
        </select>
        <input type="date" name="from" value="{{ request('from') }}" placeholder="From">
        <input type="date" name="to" value="{{ request('to') }}" placeholder="To">
        <button type="submit" class="btn-filter">Apply</button>
        @if(request()->hasAny(['search','status','from','to']))
            <a href="billing" class="btn-clear">✕ Clear</a>
        @endif
    </form>

    <div class="main-panel">
        <div class="panel-head">
            <span class="ph-dot" style="background:#6366f1;"></span>
            <span class="ph-title">All Invoices</span>
            <span class="ph-count">{{ $invoices->count() }} records</span>
        </div>
        <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Date / Due</th>
                    <th>Total</th>
                    <th>Tax (GST)</th>
                    <th>Final</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                @php
                    $colors=[["bg"=>"#dbeafe","color"=>"#1d4ed8"],["bg"=>"#dcfce7","color"=>"#15803d"],["bg"=>"#ede9fe","color"=>"#6d28d9"],["bg"=>"#fce7f3","color"=>"#9d174d"],["bg"=>"#fff7ed","color"=>"#c2410c"],["bg"=>"#ecfeff","color"=>"#0e7490"]];
                    $av=$colors[$inv->id % count($colors)];
                    $isOverdue = $inv->status !== 'Paid' && $inv->due_date && \Carbon\Carbon::parse($inv->due_date)->isPast();
                @endphp
                <tr class="{{ $isOverdue ? 'overdue-row' : '' }}">
                    <td>
                        <span class="id-badge">#{{ str_pad($inv->id,4,'0',STR_PAD_LEFT) }}</span>
                    </td>
                    <td>
                        <div class="customer-cell">
                            <div class="cust-avatar" style="background:{{ $av['bg'] }};color:{{ $av['color'] }};">{{ strtoupper(substr($inv->customer_name,0,1)) }}</div>
                            <div>
                                <div class="cust-name">{{ $inv->customer_name }}</div>
                                @if($inv->customer_phone)<div class="cust-phone">{{ $inv->customer_phone }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($inv->due_date)
                        <div class="due-date">Due: {{ \Carbon\Carbon::parse($inv->due_date)->format('d M Y') }}
                            @if($isOverdue)<span class="overdue-badge">OVERDUE</span>@endif
                        </div>
                        @endif
                    </td>
                    <td><span class="amt-cell"><span class="sym">₹</span>{{ number_format($inv->total_amount,2) }}</span></td>
                    <td>
                        <div class="tax-cell">₹{{ number_format($inv->tax,2) }}</div>
                        @if($inv->cgst || $inv->sgst || $inv->igst)
                        <div class="tax-breakdown">
                            @if($inv->cgst)CGST: ₹{{ number_format($inv->cgst,2) }}<br>@endif
                            @if($inv->sgst)SGST: ₹{{ number_format($inv->sgst,2) }}<br>@endif
                            @if($inv->igst)IGST: ₹{{ number_format($inv->igst,2) }}@endif
                        </div>
                        @endif
                    </td>
                    <td><span class="amt-final">₹{{ number_format($inv->final_amount,2) }}</span></td>
                    <td><span class="amt-paid">₹{{ number_format($inv->paid_amount,2) }}</span></td>
                    <td>
                        @if($inv->balance > 0)
                            <span class="amt-balance">₹{{ number_format($inv->balance,2) }}</span>
                        @else
                            <span class="amt-zero">—</span>
                        @endif
                    </td>
                    <td>
                        @if($inv->status=='Paid')
                            <span class="status-pill s-paid">Paid</span>
                        @elseif($inv->status=='Partial')
                            <span class="status-pill s-partial">Partial</span>
                        @elseif($isOverdue)
                            <span class="status-pill s-overdue">Overdue</span>
                        @else
                            <span class="status-pill s-pending">Pending</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-btns">
                           <a href="{{ route('billing.show', $inv->id) }}" class="act-btn act-view" title="View">👁</a>                           
                            <a href="{{ route('billing.print', $inv->id) }}" target="_blank" class="act-btn act-print"title="Print">🖨</a>        
                            @if($inv->status !== 'Paid')
                            <a href="{{ route('billing.paymentForm', $inv->id)}}" class="act-btn act-pay"title="Record Payment">💳</a>
                            @endif
                           <a href="{{ route('billing.edit', $inv->id) }}" class="act-btn act-edit">✏️</a>                            
                           <button onclick="confirmDelete({{ $inv->id }},'{{ addslashes($inv->customer_name) }}')" class="act-btn act-del" title="Delete">🗑</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10"><div class="empty-state"><div class="empty-icon">🧾</div><p>No invoices found.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        @if($invoices->hasPages())
        <div class="pagination-wrap">
            <span>Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }}</span>
            <div class="page-links">{{ $invoices->links() }}</div>
        </div>
        @endif
    </div>
</div>

<div class="modal-overlay" id="delModal">
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Delete Invoice?</div>
        <div class="modal-sub" id="delModalSub">This action cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
            <form id="delForm" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('delModalSub').textContent =
        'Delete invoice for ' + name + '? This cannot be undone.';

    document.getElementById('delForm').action = '/billing/' + id;

    document.getElementById('delModal').classList.add('active');
}

function closeModal() {
    document.getElementById('delModal').classList.remove('active');
}

document.getElementById('delModal').addEventListener('click', function(e){
    if(e.target === this) closeModal();
});
</script>
@endsection