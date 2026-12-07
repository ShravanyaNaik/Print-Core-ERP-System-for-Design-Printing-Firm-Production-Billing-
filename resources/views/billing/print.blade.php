<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice #{{ str_pad($invoice->id,4,'0',STR_PAD_LEFT) }} – {{ $invoice->customer_name }}</title>
<style>

* { box-sizing: border-box; margin: 0; padding: 0; }

body { font-family: 'DM Sans', 'Segoe UI', sans-serif; font-size: 13px; color: #1a1d23; background: #fff; }

.page { max-width: 800px; margin: 0 auto; padding: 40px 40px 60px; }

.inv-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 36px; }
.company-logo { font-size: 22px; font-weight: 800; color: #4f46e5; letter-spacing: -0.5px; }
.company-info { font-size: 11px; color: #6b7280; margin-top: 4px; line-height: 1.7; }
.inv-badge { text-align: right; }

.inv-title { font-size: 28px; font-weight: 800; color: #4f46e5; letter-spacing: -1px; }
.inv-number { font-size: 13px; color: #6b7280; margin-top: 4px; }
.inv-date { font-size: 12px; color: #9ca3af; }

.status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid; margin-top: 6px; }
.s-paid { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.s-pending { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
.s-partial { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
.s-overdue { background: #fef2f2; color: #dc2626; border-color: #fca5a5; }

.divider { height: 2px; background: linear-gradient(90deg, #4f46e5, #e9ebef); border-radius: 2px; margin: 20px 0; }

.parties { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
.party-box { padding: 16px; border: 1px solid #f0f2f5; border-radius: 10px; }
.party-label { font-size: 9.5px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px; }
.party-name { font-size: 14px; font-weight: 700; color: #1a1d23; margin-bottom: 4px; }
.party-detail { font-size: 11.5px; color: #6b7280; line-height: 1.7; }

.meta-row { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 24px; }
.meta-item { flex: 1; min-width: 120px; padding: 10px 14px; background: #f9fafb; border: 1px solid #f0f2f5; border-radius: 8px; }
.meta-label { font-size: 9.5px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 3px; }
.meta-value { font-size: 12.5px; font-weight: 700; color: #1a1d23; }

table.items { width: 100%; border-collapse: collapse; margin-bottom: 0; }
table.items thead tr { background: #4f46e5; }
table.items thead th { padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.07em; }
table.items thead th.num { text-align: right; }

table.items tbody td { padding: 11px 12px; border-bottom: 1px solid #f4f5f7; font-size: 12.5px; color: #374151; }
table.items tbody tr:last-child td { border-bottom: none; }
table.items tbody tr:nth-child(even) td { background: #fafbff; }
table.items .num { text-align: right; font-weight: 600; }
table.items .desc { font-weight: 500; color: #1a1d23; }

.totals-wrap { display: flex; justify-content: flex-end; margin-top: 0; }
.totals-table { width: 280px; }
.totals-table table { width: 100%; border-collapse: collapse; }
.totals-table td { padding: 7px 0; font-size: 12.5px; color: #374151; }
.totals-table .label-col { color: #6b7280; }

.totals-table .val-col { text-align: right; font-weight: 600; }
.totals-table .tax-row td { color: #7c3aed; }
.totals-table .grand-row { border-top: 2px solid #e9ebef; }

.totals-table .grand-row td { padding-top: 10px; font-size: 16px; font-weight: 800; color: #1a1d23; }
.totals-table .grand-row .val-col { color: #4f46e5; }
.totals-table .paid-row td { color: #15803d; }
.totals-table .bal-row td { color: #be123c; font-size: 14px; }

.gst-box { border: 1px solid #e9ebef; border-radius: 10px; padding: 14px 16px; margin-top: 24px; background: #fafbff; }
.gst-box-title { font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 10px; }
.gst-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.gst-item label { font-size: 10px; color: #9ca3af; font-weight: 600; display: block; margin-bottom: 2px; }
.gst-item p { font-size: 12.5px; font-weight: 700; color: #1a1d23; }

.payment-info { margin-top: 20px; padding: 14px 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; }
.payment-info p { font-size: 12px; color: #15803d; }

.notes-section { margin-top: 20px; }
.notes-title { font-size: 10.5px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 6px; }
.notes-content { font-size: 12px; color: #6b7280; line-height: 1.7; }

.inv-footer { margin-top: 40px; padding-top: 16px; border-top: 1px solid #f0f2f5; display: flex; justify-content: space-between; align-items: center; }
.footer-thank { font-size: 13px; font-weight: 700; color: #4f46e5; }
.footer-page { font-size: 10.5px; color: #9ca3af; }

.watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%,-50%) rotate(-30deg); font-size: 100px; font-weight: 900; color: rgba(34,197,94,0.07); pointer-events: none; z-index: 0; letter-spacing: -4px; }

@media print {
    body { font-size: 12px; }
    .page { padding: 20px 24px; }
    .no-print { display: none !important; }
    @page { margin: 10mm; size: A4; }
}
</style>
</head>
<body>

@php
    $isOverdue = $invoice->status !== 'Paid' && $invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast();
@endphp

@if($invoice->status === 'Paid')
<div class="watermark">PAID</div>
@endif

<div class="no-print" style="background:#1a1d23;padding:10px 40px;display:flex;justify-content:space-between;align-items:center;">
    <span style="color:#fff;font-size:13px;font-weight:600;">Invoice Preview</span>
    <div style="display:flex;gap:8px;">
        <button onclick="window.print()" style="padding:7px 16px;background:#6366f1;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">🖨 Print</button>
        <button onclick="window.close()" style="padding:7px 16px;background:#374151;color:#fff;border:none;border-radius:8px;font-size:13px;cursor:pointer;">✕ Close</button>
    </div>
</div>

<div class="page">

    <div class="inv-header">
        <div>
            <div class="company-logo">{{ config('app.name','YourBusiness') }}</div>
            <div class="company-info">
                {{ config('invoice.company_address','123 Business Street, City, State') }}<br>
                GSTIN: {{ config('invoice.company_gstin','N/A') }}<br>
                {{ config('invoice.company_phone','') }} | {{ config('invoice.company_email','') }}
            </div>
        </div>
        <div class="inv-badge">
            <div class="inv-title">INVOICE</div>
            <div class="inv-number">{{ $invoice->invoice_number ?? ('INV-'.str_pad($invoice->id,4,'0',STR_PAD_LEFT)) }}</div>
            <div class="inv-date">Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</div>
            @if($invoice->status=='Paid')
                <span class="status-badge s-paid">✓ PAID</span>
            @elseif($invoice->status=='Partial')
                <span class="status-badge s-partial">PARTIAL</span>
            @elseif($isOverdue)
                <span class="status-badge s-overdue">OVERDUE</span>
            @else
                <span class="status-badge s-pending">PENDING</span>
            @endif
        </div>
    </div>

    <div class="divider"></div>

    <div class="parties">
        <div class="party-box">
            <div class="party-label">Bill To</div>
            <div class="party-name">{{ $invoice->customer_name }}</div>
            <div class="party-detail">
                @if($invoice->customer_address){{ $invoice->customer_address }}<br>@endif
                @if($invoice->customer_phone)📞 {{ $invoice->customer_phone }}<br>@endif
                @if($invoice->customer_email)✉️ {{ $invoice->customer_email }}<br>@endif
                @if($invoice->customer_gstin)GSTIN: {{ $invoice->customer_gstin }}@endif
            </div>
        </div>
        <div class="party-box">
            <div class="party-label">Invoice Details</div>
            <div class="party-detail">
                <strong>Invoice #:</strong> {{ $invoice->invoice_number ?? ('INV-'.str_pad($invoice->id,4,'0',STR_PAD_LEFT)) }}<br>
                <strong>Issue Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}<br>
                @if($invoice->due_date)<strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}<br>@endif
                @if($invoice->payment_terms)<strong>Terms:</strong> {{ $invoice->payment_terms }}<br>@endif
                <strong>GST Type:</strong> {{ $invoice->gst_type=='inter'?'Inter-State (IGST)':'Intra-State (CGST+SGST)' }}
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th class="num">Qty</th>
                <th class="num">Unit Price</th>
                <th class="num">Discount</th>
                <th class="num">Amount (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td style="color:#9ca3af;">{{ $idx+1 }}</td>
                <td class="desc">{{ $item->description }}</td>
                <td class="num">{{ $item->quantity }}</td>
                <td class="num">₹{{ number_format($item->unit_price,2) }}</td>
                <td class="num">{{ $item->discount ?? 0 }}%</td>
                <td class="num">₹{{ number_format($item->amount,2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-wrap">
        <div class="totals-table">
            <table>
                <tr><td class="label-col">Subtotal</td><td class="val-col">₹{{ number_format($invoice->total_amount,2) }}</td></tr>
                @if($invoice->cgst)<tr class="tax-row"><td class="label-col">CGST ({{ $invoice->gst_rate/2 }}%)</td><td class="val-col">₹{{ number_format($invoice->cgst,2) }}</td></tr>@endif
                @if($invoice->sgst)<tr class="tax-row"><td class="label-col">SGST ({{ $invoice->gst_rate/2 }}%)</td><td class="val-col">₹{{ number_format($invoice->sgst,2) }}</td></tr>@endif
                @if($invoice->igst)<tr class="tax-row"><td class="label-col">IGST ({{ $invoice->gst_rate }}%)</td><td class="val-col">₹{{ number_format($invoice->igst,2) }}</td></tr>@endif
                <tr class="grand-row"><td class="label-col">Total</td><td class="val-col">₹{{ number_format($invoice->final_amount,2) }}</td></tr>
                @if($invoice->paid_amount > 0)<tr class="paid-row"><td class="label-col">Amount Paid</td><td class="val-col">₹{{ number_format($invoice->paid_amount,2) }}</td></tr>@endif
                @if($invoice->balance > 0)<tr class="bal-row"><td class="label-col"><strong>Balance Due</strong></td><td class="val-col"><strong>₹{{ number_format($invoice->balance,2) }}</strong></td></tr>@endif
            </table>
        </div>
    </div>

    @if($invoice->tax > 0)
    <div class="gst-box">
        <div class="gst-box-title">GST Summary</div>
        <div class="gst-grid">
            <div class="gst-item"><label>Taxable Amount</label><p>₹{{ number_format($invoice->total_amount,2) }}</p></div>
            @if($invoice->cgst)<div class="gst-item"><label>CGST</label><p>₹{{ number_format($invoice->cgst,2) }}</p></div>@endif
            @if($invoice->sgst)<div class="gst-item"><label>SGST</label><p>₹{{ number_format($invoice->sgst,2) }}</p></div>@endif
            @if($invoice->igst)<div class="gst-item"><label>IGST</label><p>₹{{ number_format($invoice->igst,2) }}</p></div>@endif
            <div class="gst-item"><label>Total GST</label><p>₹{{ number_format($invoice->tax,2) }}</p></div>
            <div class="gst-item"><label>GST Rate</label><p>{{ $invoice->gst_rate }}%</p></div>
        </div>
    </div>
    @endif

    @if($invoice->notes)
    <div class="notes-section">
        <div class="notes-title">Notes</div>
        <div class="notes-content">{{ $invoice->notes }}</div>
    </div>
    @endif
    @if($invoice->terms)
    <div class="notes-section">
        <div class="notes-title">Terms & Conditions</div>
        <div class="notes-content">{{ $invoice->terms }}</div>
    </div>
    @endif

    <div class="inv-footer">
        <div class="footer-thank">Thank you for your business! 🙏</div>
        <div class="footer-page">Generated on {{ now()->format('d M Y') }}</div>
    </div>
</div>

<script>
@if(request('print'))
window.onload = function() { setTimeout(function(){ window.print(); }, 400); }
@endif
</script>
</body>
</html>