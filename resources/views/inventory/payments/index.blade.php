@extends('layouts.app')
@section('content')

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.dash-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}

@keyframes fadeDown{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}

.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;animation:fadeDown 0.5s ease both;}
.topbar-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;letter-spacing:-0.3px;}
.topbar-sub{font-size:13px;color:#7c8394;margin-top:2px;}
.topbar-date{font-size:12px;color:#7c8394;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:7px 14px;}

.stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;}
.stat-card{border-radius:16px;padding:22px 20px 18px;position:relative;overflow:hidden;cursor:pointer;transition:transform 0.25s cubic-bezier(.34,1.56,.64,1),box-shadow 0.25s ease;animation:fadeUp 0.55s ease both;}
.stat-card:nth-child(1){animation-delay:.05s}.stat-card:nth-child(2){animation-delay:.10s}.stat-card:nth-child(3){animation-delay:.15s}
.stat-card:hover{transform:translateY(-5px) scale(1.015);}
.stat-card::before{content:'';position:absolute;top:-30px;right:-30px;width:100px;height:100px;border-radius:50%;opacity:.12;background:#fff;}

.sc-blue{background:linear-gradient(140deg,#2563eb,#1d4ed8);box-shadow:0 8px 24px rgba(37,99,235,.30);}
.sc-green{background:linear-gradient(140deg,#10b981,#059669);box-shadow:0 8px 24px rgba(16,185,129,.30);}
.sc-amber{background:linear-gradient(140deg,#f59e0b,#d97706);box-shadow:0 8px 24px rgba(245,158,11,.30);}
.sc-blue:hover{box-shadow:0 18px 36px rgba(37,99,235,.40);}
.sc-green:hover{box-shadow:0 18px 36px rgba(16,185,129,.40);}
.sc-amber:hover{box-shadow:0 18px 36px rgba(245,158,11,.40);}

.stat-icon{width:38px;height:38px;background:rgba(255,255,255,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:16px;}
.stat-val{font-family:'Syne',sans-serif;font-size:28px;font-weight:700;color:#fff;line-height:1;margin-bottom:5px;letter-spacing:-.5px;}
.stat-label{font-size:12.5px;color:rgba(255,255,255,.78);font-weight:400;}
.stat-badge{position:absolute;top:16px;right:16px;font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:20px;border:1px solid rgba(255,255,255,.35);}

.sc-blue .stat-badge{background:#1d4ed8;color:#bfdbfe;}
.sc-green .stat-badge{background:#047857;color:#a7f3d0;}
.sc-amber .stat-badge{background:#b45309;color:#fde68a;}

.panel{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;animation:fadeUp 0.6s ease 0.25s both;}
.panel-head{display:flex;align-items:center;gap:10px;padding:15px 18px;border-bottom:1px solid #f0f2f5;}
.ph-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.ph-title{font-family:'Syne',sans-serif;font-size:13.5px;font-weight:600;color:#1a1d23;}
.ph-count{margin-left:auto;font-size:11px;color:#7c8394;background:#f4f5f7;padding:2px 8px;border-radius:20px;}

.toolbar{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #f0f2f5;gap:12px;}
.search-wrap{position:relative;flex:1;max-width:300px;}
.search-wrap .si{position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#9ca3af;pointer-events:none;}
.search-input{width:100%;border:1px solid #e5e7eb;border-radius:10px;padding:8px 12px 8px 32px;font-size:12.5px;color:#1a1d23;background:#f9fafb;outline:none;transition:border .2s,background .2s;font-family:'DM Sans',sans-serif;}
.search-input:focus{border-color:#2563eb;background:#fff;}

.btn-add{background:linear-gradient(140deg,#10b981,#059669);color:#fff;padding:8px 16px;border-radius:10px;font-size:12.5px;font-weight:600;text-decoration:none;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(16,185,129,.30);transition:transform .2s,box-shadow .2s;display:inline-flex;align-items:center;gap:6px;font-family:'DM Sans',sans-serif;}
.btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(16,185,129,.40);color:#fff;text-decoration:none;}

.p-table{width:100%;border-collapse:collapse;font-size:12.5px;}
.p-table thead tr{background:#f9fafb;}
.p-table th{padding:10px 16px;text-align:left;font-size:10.5px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f2f5;}
.p-table td{padding:13px 16px;border-bottom:1px solid #f9fafb;color:#374151;vertical-align:middle;}
.p-table tr:last-child td{border-bottom:none;}
.p-table tbody tr:hover td{background:#fafbff;}

.amount-tag{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:#059669;}
.method-pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;background:#f0f2f5;color:#374151;border:1px solid #e5e7eb;}
.status-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:600;border:1px solid transparent;}
.status-pill::before{content:'';width:5px;height:5px;border-radius:50%;flex-shrink:0;}

.pill-paid{background:#e8f5e9;color:#1b5e20;border-color:#66bb6a;}
.pill-paid::before{background:#43a047;}
.pill-pending{background:#fff3e0;color:#bf360c;border-color:#ffb74d;}
.pill-pending::before{background:#fb8c00;}

.empty-msg{text-align:center;padding:40px;color:#9ca3af;font-size:13px;}
.alert-success-custom{display:flex;align-items:center;gap:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 16px;margin:14px 18px;font-size:13px;color:#15803d;}
</style>

<div class="dash-wrap">
  <div class="topbar" style="margin-top:5%;">
    <div>
      <div class="topbar-title">Vendor Payments</div>
      <div class="topbar-sub">Track all payments made to vendors</div>
    </div>
    <div class="topbar-date">{{ now()->format('D, d M Y') }}</div>
  </div>

  <div class="stat-grid">
    <div class="stat-card sc-blue">
      <div class="stat-badge">Total</div>
      <div class="stat-icon">💳</div>
      <div class="stat-val">{{ $payments->count() }}</div>
      <div class="stat-label">Total Payments</div>
    </div>
    <div class="stat-card sc-green">
      <div class="stat-badge">Paid</div>
      <div class="stat-icon">✅</div>
      <div class="stat-val">₹{{ number_format($payments->where('status','Paid')->sum('amount'),0) }}</div>
      <div class="stat-label">Amount Paid</div>
    </div>
    <div class="stat-card sc-amber">
      <div class="stat-badge">Due</div>
      <div class="stat-icon">⏳</div>
      <div class="stat-val">₹{{ number_format($payments->where('status','Pending')->sum('amount'),0) }}</div>
      <div class="stat-label">Amount Pending</div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <span class="ph-dot" style="background:#10b981;"></span>
      <span class="ph-title">Payment History</span>
      <span class="ph-count">{{ $payments->count() }} payments</span>
    </div>

    @if(session('success'))
    <div class="alert-success-custom">✅ {{ session('success') }}</div>
    @endif

    <div class="toolbar">
      <div class="search-wrap">
        <span class="si">🔍</span>
        <input class="search-input" type="text" id="searchInput" placeholder="Search payments…">
      </div>
      <a href="{{ url('/inventory/payments/create') }}" class="btn-add">+ Add Payment</a>
    </div>

    <div class="table-responsive">
      <table class="p-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Vendor</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Date</th>
            <th>Status</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody id="paymentTableBody">
          @forelse($payments as $payment)
          <tr>
            <td style="font-weight:500;color:#1a1d23;">#{{ $payment->id }}</td>
            <td style="font-weight:500;">🏢 {{ $payment->vendor->name }}</td>
            <td><span class="amount-tag">₹{{ number_format($payment->amount,2) }}</span></td>
            <td>
              <span class="method-pill">
                @if($payment->payment_method=='Cash') 💵
                @elseif($payment->payment_method=='UPI') 📱
                @elseif($payment->payment_method=='Cheque') 📄
                @else 🏦
                @endif
                {{ $payment->payment_method }}
              </span>
            </td>
            <td style="color:#9ca3af;">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
            <td>
              @if($payment->status=='Paid')
                <span class="status-pill pill-paid">Paid</span>
              @else
                <span class="status-pill pill-pending">Pending</span>
              @endif
            </td>
            <td style="color:#9ca3af;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $payment->notes ?? '—' }}</td>
          </tr>
          @empty
          <tr><td colspan="7" class="empty-msg">No payments recorded yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup",function(){
  let v=this.value.toLowerCase();
  document.querySelectorAll("#paymentTableBody tr").forEach(r=>{r.style.display=r.innerText.toLowerCase().includes(v)?"":"none";});
});
</script>
@endsection