@extends('layouts.app')
@section('content')


<style>

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:"DM Sans",sans-serif;padding:24px 24px 60px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;animation:fadeDown 0.5s ease both;flex-wrap:wrap;gap:10px;}
.page-title{font-family:"Syne",sans-serif;font-size:20px;font-weight:700;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#6366f1,#4f46e5);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;}
.topbar-actions{display:flex;gap:8px;flex-wrap:wrap;}

.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:12.5px;font-weight:600;cursor:pointer;text-decoration:none;border:1px solid transparent;transition:all 0.15s;}
.btn-primary{background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;box-shadow:0 3px 10px rgba(99,102,241,0.25);}
.btn-primary:hover{transform:translateY(-1px);}
.btn-outline{background:#fff;color:#374151;border-color:#e9ebef;}
.btn-outline:hover{background:#f4f5f7;}

.btn-green{background:#f0fdf4;color:#15803d;border-color:#bbf7d0;}
.btn-green:hover{background:#dcfce7;}
.btn-orange{background:#fff7ed;color:#c2410c;border-color:#fed7aa;}
.btn-orange:hover{background:#ffedd5;}

.detail-grid{display:grid;grid-template-columns:1fr 340px;gap:18px;animation:fadeUp 0.5s ease 0.05s both;}
@media(max-width:900px){.detail-grid{grid-template-columns:1fr;}}

.card{background:#fff;border:1px solid #e9ebef;border-radius:16px;padding:20px;margin-bottom:18px;}
.card-title{font-family:"Syne",sans-serif;font-size:13.5px;font-weight:700;color:#1a1d23;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #f0f2f5;display:flex;align-items:center;gap:8px;}

.inv-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px;flex-wrap:wrap;gap:12px;}
.inv-number{font-family:"Syne",sans-serif;font-size:24px;font-weight:700;color:#1a1d23;}
.inv-number span{font-size:13px;color:#7c8394;font-weight:400;display:block;margin-top:2px;}
.status-pill{display:inline-flex;align-items:center;gap:5px;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid transparent;}
.status-pill::before{content:"";width:6px;height:6px;border-radius:50%;}

.s-paid{background:#f0fdf4;color:#15803d;border-color:#bbf7d0;} .s-paid::before{background:#22c55e;}
.s-pending{background:#fff1f2;color:#be123c;border-color:#fecdd3;} .s-pending::before{background:#f43f5e;}
.s-partial{background:#fff7ed;color:#c2410c;border-color:#fed7aa;} .s-partial::before{background:#f97316;}
.s-overdue{background:#fef2f2;color:#dc2626;border-color:#fca5a5;} .s-overdue::before{background:#dc2626;}

.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;}
.info-block label{font-size:10.5px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.07em;display:block;margin-bottom:3px;}
.info-block p{font-size:13px;color:#1a1d23;font-weight:500;}
.info-block p small{font-size:11.5px;color:#7c8394;font-weight:400;display:block;}

.items-table{width:100%;border-collapse:collapse;}
.items-table thead tr{background:#f9fafb;}
.items-table th{padding:9px 12px;text-align:left;font-size:10px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.07em;border-bottom:1px solid #f0f2f5;}
.items-table td{padding:11px 12px;border-bottom:1px solid #f9fafb;font-size:13px;color:#374151;}
.items-table tr:last-child td{border-bottom:none;}
.items-table .num{text-align:right;}

.totals-section{margin-top:8px;border-top:1px solid #f0f2f5;padding-top:12px;}
.totals-row{display:flex;justify-content:space-between;padding:6px 0;font-size:13px;}
.totals-label{color:#7c8394;}
.totals-value{font-weight:600;color:#374151;}

.totals-final{font-size:16px;font-weight:700;color:#1a1d23;border-top:2px solid #e9ebef;margin-top:6px;padding-top:10px;}
.totals-final-val{font-size:18px;font-weight:700;color:#6366f1;}
.tax-val{color:#7c3aed;}
.paid-val{color:#15803d;}
.bal-val{color:#be123c;}

.pay-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #f4f5f7;}
.pay-item:last-child{border-bottom:none;}
.pay-icon{width:32px;height:32px;border-radius:8px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
.pay-info{flex:1;}

.pay-method{font-size:12.5px;font-weight:600;color:#1a1d23;}
.pay-date{font-size:11px;color:#9ca3af;}
.pay-note{font-size:11.5px;color:#7c8394;margin-top:1px;}
.pay-amount{font-size:14px;font-weight:700;color:#15803d;}

.outstanding-alert{background:linear-gradient(135deg,#fff1f2,#fff5f5);border:1px solid #fecdd3;border-radius:12px;padding:14px 16px;margin-bottom:16px;}
.oa-title{font-weight:700;color:#be123c;font-size:13.5px;margin-bottom:4px;}
.oa-amount{font-size:22px;font-weight:700;color:#be123c;font-family:"Syne",sans-serif;}
.oa-sub{font-size:12px;color:#9f1239;margin-top:2px;}

.progress-wrap{margin:10px 0 4px;}
.progress-label{display:flex;justify-content:space-between;font-size:11px;color:#7c8394;margin-bottom:4px;}
.progress-bar{height:6px;border-radius:3px;background:#f4f5f7;overflow:hidden;}
.progress-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,#22c55e,#16a34a);transition:width 0.5s ease;}

.notes-box{background:#f9fafb;border:1px solid #f0f2f5;border-radius:9px;padding:12px;font-size:12.5px;color:#374151;line-height:1.6;}

.action-list{display:flex;flex-direction:column;gap:8px;}
.action-item{display:flex;align-items:center;gap:10px;padding:11px 14px;border:1px solid #e9ebef;border-radius:10px;text-decoration:none;color:#374151;font-size:13px;font-weight:600;transition:all 0.15s;cursor:pointer;background:#fff;}
.action-item:hover{background:#f4f5f7;transform:translateX(3px);}
.action-item .ai-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}

.overdue-banner{background:linear-gradient(135deg,#fef2f2,#fff5f5);border:1px solid #fca5a5;border-radius:12px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;}
.ob-text{font-size:13px;color:#dc2626;font-weight:600;}
.ob-text small{font-weight:400;display:block;color:#9f1239;font-size:11.5px;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

.<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title">
                <div class="title-icon">🧾</div>
                Invoice #{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('billing.print', $invoice->id) }}" target="_blank" class="btn btn-outline">🖨 Print </a>           
            <a href="{{ route('billing.exportpdf', $invoice->id)}}" target="_blank" class="btn btn-outline">📄 PDF</a>
            <a href="{{ route('billing.share',$invoice->id) }}" class="action-item">🔗 Share</a>            
            @if($invoice->status !== 'Paid')
            <a href="billing.paymentForm, $invoice->id" class="action-item">
                💳 Payment </a>            
            @endif
<a href="{{ route('billing.edit', $invoice->id) }}" class="action-item">✏️ Edit</a>           
 <a href="billing.index" class="btn btn-outline">← Back</a>
        </div>
    </div>  
 
    @php
        $isOverdue = $invoice->status !== 'Paid' && $invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast();
        $paidPct   = $invoice->final_amount > 0 ? min(100, ($invoice->paid_amount / $invoice->final_amount) * 100) : 0;
    @endphp

    @if($isOverdue)
    <div class="overdue-banner">
        <span style="font-size:22px;">🔴</span>
        <div class="ob-text">This invoice is OVERDUE
            <small>Due date was {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
            ({{ \Carbon\Carbon::parse($invoice->due_date)->diffForHumans() }})</small>
        </div>
    </div>
    @endif

    <div class="detail-grid">

        <div>
            <div class="card">
                <div class="inv-header">
                    <div>
                        <div class="inv-number">
                            {{ $invoice->invoice_number ?? ('INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT)) }}
                            <span>Issued {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</span>
                        </div>
                    </div>
                    @if($invoice->status == 'Paid')
                        <span class="status-pill s-paid">✓ Paid</span>
                    @elseif($invoice->status == 'Partial')
                        <span class="status-pill s-partial">Partial</span>
                    @elseif($isOverdue)
                        <span class="status-pill s-overdue">Overdue</span>
                    @else
                        <span class="status-pill s-pending">Pending</span>
                    @endif
                </div>

                <div class="info-grid">
                    <div class="info-block">
                        <label>Customer</label>
                        <p>{{ $invoice->customer_name }}
                            <small>{{ $invoice->customer_email }}</small>
                            <small>{{ $invoice->customer_phone }}</small>
                        </p>
                    </div>

                    @if($invoice->customer_gstin)
                    <div class="info-block">
                        <label>Customer GSTIN</label>
                        <p>{{ $invoice->customer_gstin }}</p>
                    </div>
                    @endif

                    @if($invoice->due_date)
                    <div class="info-block">
                        <label>Due Date</label>
                        <p style="{{ $isOverdue ? 'color:#dc2626;' : '' }}">
                            {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                        </p>
                    </div>
                    @endif

                    @if($invoice->payment_terms)
                    <div class="info-block">
                        <label>Payment Terms</label>
                        <p>{{ $invoice->payment_terms }}</p>
                    </div>
                    @endif

                    @if($invoice->customer_address)
                    <div class="info-block" style="grid-column:span 2;">
                        <label>Billing Address</label>
                        <p>{{ $invoice->customer_address }}</p>
                    </div>
                    @endif
                </div>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Description</th>
                            <th class="num">Qty</th>
                            <th class="num">Unit Price</th>
                            <th class="num">Disc %</th>
                            <th class="num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
@forelse($invoice->items as $idx => $item)
<tr>
    <td>{{ $idx + 1 }}</td>
    <td>{{ $item->description }}</td>
    <td>{{ $item->quantity }}</td>
    <td>₹{{ number_format($item->unit_price, 2) }}</td>
    <td>{{ $item->discount ?? 0 }}%</td>
    <td>₹{{ number_format($item->amount, 2) }}</td>
</tr>
@empty
<tr>
    <td colspan="6" style="text-align:center;">
        No items found
    </td>
</tr>
@endforelse                    

                    </tbody>
                </table>

                <div class="totals-section">
                    <div class="totals-row">
                        <span class="totals-label">Subtotal</span>
                        <span class="totals-value">₹{{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                    @if($invoice->cgst)
                    <div class="totals-row">
                        <span class="totals-label">CGST</span>
                        <span class="totals-value tax-val">₹{{ number_format($invoice->cgst, 2) }}</span>
                    </div>
                    @endif
                    @if($invoice->sgst)
                    <div class="totals-row">
                        <span class="totals-label">SGST</span>
                        <span class="totals-value tax-val">₹{{ number_format($invoice->sgst, 2) }}</span>
                    </div>
                    @endif
                    @if($invoice->igst)
                    <div class="totals-row">
                        <span class="totals-label">IGST</span>
                        <span class="totals-value tax-val">₹{{ number_format($invoice->igst, 2) }}</span>
                    </div>
                    @endif
                    @if($invoice->tax)
                    <div class="totals-row">
                        <span class="totals-label">Total GST</span>
                        <span class="totals-value tax-val">₹{{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    @endif
                    <div class="totals-row totals-final">
                        <span class="totals-label">Grand Total</span>
                        <span class="totals-final-val">₹{{ number_format($invoice->final_amount, 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span class="totals-label">Amount Paid</span>
                        <span class="totals-value paid-val">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                    </div>
                    @if($invoice->balance > 0)
                    <div class="totals-row">
                        <span class="totals-label" style="font-weight:700;">Balance Due</span>
                        <span class="totals-value bal-val" style="font-size:15px;">₹{{ number_format(max(0, $invoice->final_amount - $invoice->paid_amount), 2) }}</span>
                    </div>
                    @endif
                </div>

                <div class="progress-wrap">
                    <div class="progress-label">
                        <span>Payment Progress</span>
                        <span>{{ number_format($paidPct, 1) }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $paidPct }}%;"></div>
                    </div>
                </div>
            </div>

            @if($invoice->notes || $invoice->terms)
            <div class="card">
                <div class="card-title">📝 Notes & Terms</div>
                @if($invoice->notes)
                    <div style="margin-bottom:12px;">
                        <p style="font-size:11px;font-weight:700;color:#9ca3af;margin-bottom:5px;">NOTES</p>
                        <div class="notes-box">{{ $invoice->notes }}</div>
                    </div>
                @endif
                @if($invoice->terms)
                    <div>
                        <p style="font-size:11px;font-weight:700;color:#9ca3af;margin-bottom:5px;">TERMS & CONDITIONS</p>
                        <div class="notes-box">{{ $invoice->terms }}</div>
                    </div>
                @endif
            </div>
            @endif

            <div class="card">
                <div class="card-title">💳 Payment History</div>
                @forelse($invoice->payments ?? [] as $pay)
                <div class="pay-item">
                    <div class="pay-icon">💰</div>
                    <div class="pay-info">
                        <div class="pay-method">{{ $pay->payment_method ?? 'Payment' }}</div>
                        <div class="pay-date">{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') }}</div>
                        @if($pay->note)<div class="pay-note">{{ $pay->note }}</div>@endif
                    </div>
                    <div class="pay-amount">₹{{ number_format($pay->amount, 2) }}</div>
                </div>
                @empty
                <p style="font-size:13px;color:#9ca3af;text-align:center;padding:20px 0;">No payments recorded yet.</p>
                @endforelse
            </div>
        </div>

        <div>
            @if($invoice->balance > 0)
            <div class="outstanding-alert">
                <div class="oa-title">🔴 Outstanding Amount</div>
                <div class="oa-amount">₹{{ number_format($invoice->balance, 2) }}</div>
                <div class="oa-sub">{{ $invoice->customer_name }} owes this amount</div>
            </div>
            @endif

            <div class="card">
                <div class="card-title">⚡ Quick Actions</div>
                <div class="action-list">

                    <a href="{{ route('billing.print', $invoice->id) }}" target="_blank" class="action-item">
                        <div class="ai-icon" style="background:#f0fdf4;">🖨</div>
                        <div>
                            <div>Print Invoice</div>
                            <small style="font-size:11px;color:#9ca3af;">Open print dialog</small>
                        </div>
                    </a>

                    <a href="{{ route('billing.exportpdf', $invoice->id) }}" target="_blank" class="action-item">
                        <div class="ai-icon" style="background:#f0fdf4;">📄</div>
                        <div>
                            <div>Download PDF</div>
                            <small style="font-size:11px;color:#9ca3af;">Save as PDF file</small>
                        </div>
                    </a>
                        <a href="{{ route('billing.share',$invoice->id) }}" class="action-item">            
                        <div class="ai-icon" style="background:#fff7ed;">📤</div>
                        <div>
                            <div>Share Invoice</div>
                            <small style="font-size:11px;color:#9ca3af;">Email, WhatsApp, link</small>
                        </div>
                    </a>

                    
                   <a href="{{ route('billing.paymentForm', $invoice->id) }}" class="action-item">
                    <div class="ai-icon" style="background:#faf5ff;">💳</div>    
                        <div>
                            <div>Record Payment</div>
                            <small style="font-size:11px;color:#9ca3af;">Add partial or full payment</small>
                        </div>
                    </a>

                    <a href="{{ route('billing.paymentPage', $invoice->id) }}"
   class="btn btn-green">
   💳 Pay Online
</a>
                    
                    <a href="{{ route('billing.reminder', $invoice->id) }}" class="action-item"
                       onclick="return confirm('Send payment reminder to {{ $invoice->customer_email }}?')">
                        <div class="ai-icon" style="background:#fff1f2;">📧</div>
                        <div>
                            <div>Send Reminder</div>
                            <small style="font-size:11px;color:#9ca3af;">Email payment reminder</small>
                        </div>
                    </a>
                    

                   <a href="{{ route('billing.edit', $invoice->id) }}" class="action-item">
                    <div class="ai-icon" style="background:#fffbeb;">✏️</div>
                        <div>
                            <div>Edit Invoice</div>
                            <small style="font-size:11px;color:#9ca3af;">Modify details</small>
                        </div>
                    </a>

                </div>
            </div>

            <div class="card">
                <div class="card-title">📊 Summary</div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#7c8394;">Invoice Date</span>
                        <span style="font-weight:600;">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</span>
                    </div>
                    @if($invoice->due_date)
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#7c8394;">Due Date</span>
                        <span style="font-weight:600;color:{{ $isOverdue ? '#dc2626' : '#374151' }};">
                            {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                        </span>
                    </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#7c8394;">GST Type</span>
                        <span style="font-weight:600;">
                            {{ $invoice->gst_type == 'inter' ? 'IGST (Inter-state)' : 'CGST+SGST (Intra-state)' }}
                        </span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#7c8394;">GST Rate</span>
                        <span style="font-weight:600;">{{ $invoice->gst_rate ?? 0 }}%</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#7c8394;">Payments Made</span>
                        <span style="font-weight:600;">{{ $invoice->payments->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection