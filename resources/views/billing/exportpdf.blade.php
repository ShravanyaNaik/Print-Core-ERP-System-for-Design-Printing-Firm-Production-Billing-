<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice #{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</title>
<style>

/* ============================================================
   PRINT-SAFE CSS — only table layout, no flex, no grid
   ============================================================ */
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    color: #1a1d23;
    background: #f0f2f5;
}

/* ── SCREEN WRAPPER (removed on print) ── */
.screen-wrap {
    padding: 24px 16px 40px;
}

/* ── PRINT BUTTON BAR ── */
.print-bar {
    width: 760px;
    margin: 0 auto 14px;
}
.btn-back-link {
    padding: 8px 16px;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 12px;
    color: #374151;
    text-decoration: none;
    cursor: pointer;
}
.btn-print {
    padding: 9px 20px;
    background: #1d4ed8;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    float: right;
}

/* ── INVOICE CARD ── */
.invoice-card {
    width: 760px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #d1d5db;
}

/* ── PAID BANNER ── */
.paid-banner {
    background: #dcfce7;
    border-bottom: 2px solid #86efac;
    text-align: center;
    padding: 6px;
    font-size: 11px;
    font-weight: 800;
    color: #15803d;
    letter-spacing: 0.2em;
    text-transform: uppercase;
}

/* ── HEADER ── */
.inv-header {
    background: #1e3a8a;
    padding: 22px 26px;
}
.inv-header table { width: 100%; border-collapse: collapse; }
.inv-header td { border: none; padding: 0; vertical-align: top; }

.company-name {
    font-size: 24px;
    font-weight: 900;
    color: #ffffff;
    margin-bottom: 3px;
}
.company-sub { font-size: 11px; color: rgba(255,255,255,0.65); }
.inv-label   { font-size: 20px; font-weight: 900; color: #ffffff; letter-spacing: 3px; text-align: right; }
.inv-ref     { text-align: right; font-size: 11px; color: rgba(255,255,255,0.80); line-height: 1.9; margin-top: 4px; }
.inv-ref strong { color: #ffffff; }

/* ── STATUS ROW ── */
.status-row {
    background: #f8fafc;
    border-bottom: 2px solid #e5e7eb;
    padding: 8px 26px;
}
.status-row table { width: 100%; border-collapse: collapse; }
.status-row td    { border: none; padding: 0; vertical-align: middle; }

.s-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.4px;
    border: 1.5px solid;
}
.s-paid    { background: #dcfce7; color: #15803d; border-color: #86efac; }
.s-partial { background: #dbeafe; color: #1d4ed8; border-color: #93c5fd; }
.s-unpaid  { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }
.status-info { text-align: right; font-size: 11px; color: #6b7280; }
.status-info strong { color: #1a1d23; }

/* ── BODY ── */
.inv-body { padding: 22px 26px; }

/* ── DETAILS TWO-COL (table layout) ── */
.details-table { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin-bottom: 20px; }
.details-table td { border: none; vertical-align: top; width: 50%; }

.dbox {
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    background: #f9fafb;
    padding: 13px 14px;
}
.dbox-title {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #6b7280;
    border-bottom: 2px solid #1d4ed8;
    padding-bottom: 5px;
    margin-bottom: 10px;
}
.dbox table { width: 100%; border-collapse: collapse; }
.dbox table td { border: none; padding: 4px 0; font-size: 11.5px; vertical-align: top; }
.dk { color: #9ca3af; font-weight: 500; width: 42%; }
.dv { color: #1a1d23; font-weight: 700; }
.dv-red { color: #dc2626; font-weight: 700; }

/* ── SECTION HEADER ── */
.sec-head {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #6b7280;
    border-bottom: 2px solid #1d4ed8;
    padding-bottom: 5px;
    margin-bottom: 10px;
}

/* ── ITEMS TABLE ── */
.items-tbl {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
}
.items-tbl thead tr { background: #1e3a8a; }
.items-tbl th {
    padding: 9px 11px;
    font-size: 9px;
    font-weight: 700;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    text-align: left;
    border: none;
}
.items-tbl td {
    padding: 11px 11px;
    font-size: 11.5px;
    color: #374151;
    border-bottom: 1px solid #f0f2f5;
    vertical-align: middle;
    border-left: none;
    border-right: none;
}
.items-tbl tr:last-child td { border-bottom: none; }
.items-tbl tbody tr:nth-child(even) td { background: #f9fafb; }
.items-tbl .tr { text-align: right; font-weight: 700; color: #1a1d23; }
.items-tbl .tc { text-align: center; }
.desc-main { font-weight: 600; color: #1a1d23; }
.desc-sub  { font-size: 10px; color: #9ca3af; margin-top: 2px; }
.num-b {
    display: inline-block;
    width: 20px; height: 20px;
    background: #dbeafe; color: #1d4ed8;
    border-radius: 50%;
    text-align: center; line-height: 20px;
    font-size: 10px; font-weight: 700;
}

/* ── TOTALS (right-aligned table) ── */
.totals-outer { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
.totals-outer td { border: none; padding: 0; }
.totals-spacer { width: 50%; }
.totals-inner-wrap { width: 50%; }

.totals-inner {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
}
.totals-inner td {
    padding: 9px 12px;
    font-size: 12px;
    border: none;
    border-bottom: 1px solid #f0f2f5;
    vertical-align: middle;
}
.totals-inner tr:last-child td { border-bottom: none; }

/* Row themes */
.tl { color: #6b7280; background: #f9fafb; }
.tv { text-align: right; font-weight: 700; color: #1a1d23; background: #f9fafb; }

/* Tax */
.tax-l { color: #b45309; font-weight: 600; background: #fffbeb; }
.tax-v { text-align: right; font-weight: 800; color: #b45309; background: #fffbeb; }

/* Grand Total row */
.gt-l {
    background: #1e3a8a;
    color: rgba(255,255,255,0.70);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}
.gt-v {
    background: #1e3a8a;
    text-align: right;
    font-size: 20px;
    font-weight: 900;
    color: #ffffff;
}

/* Paid */
.paid-l { color: #15803d; font-weight: 600; background: #f0fdf4; }
.paid-v { text-align: right; font-weight: 800; color: #15803d; background: #f0fdf4; }

/* Balance */
.bal-l { color: #be123c; font-weight: 600; background: #fff1f2; }
.bal-v { text-align: right; font-weight: 800; color: #be123c; background: #fff1f2; }

/* ── PAYMENT METHOD ── */
.pm-strip {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    padding: 10px 13px;
    margin-bottom: 14px;
    font-size: 11.5px;
}
.pm-label { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #6b7280; margin-bottom: 3px; }
.pm-val   { font-weight: 700; color: #15803d; font-size: 13px; }

/* ── TERMS ── */
.terms-box {
    background: #fefce8;
    border: 1px solid #fde68a;
    border-radius: 6px;
    padding: 11px 13px;
    font-size: 11px;
    color: #78350f;
    line-height: 1.6;
    margin-bottom: 0;
}

/* ── FOOTER ── */
.inv-footer {
    text-align: center;
    padding: 14px 26px 16px;
    border-top: 1px solid #e5e7eb;
    background: #f9fafb;
    font-size: 11.5px;
    color: #6b7280;
}
.inv-footer .brand { font-size: 10.5px; color: #b0b5c4; margin-top: 3px; }

/* ============================================================
   PRINT MEDIA — strip all screen chrome, force 1 page
   ============================================================ */
@media print {
    html, body {
        background: #fff !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }
    .screen-wrap { padding: 0 !important; }
    .print-bar   { display: none !important; }

    .invoice-card {
        width: 100% !important;
        border: none !important;
        margin: 0 !important;
        page-break-inside: avoid;
    }

    /* Force backgrounds to print */
    .inv-header,
    .items-tbl thead tr,
    .gt-l, .gt-v,
    .paid-banner,
    .pm-strip,
    .terms-box,
    .inv-footer {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    /* Force text colors that must print */
    .gt-v    { color: #ffffff !important; background: #1e3a8a !important; }
    .gt-l    { background: #1e3a8a !important; }
    .company-name, .inv-label, .inv-ref strong { color: #ffffff !important; }

    /* Prevent any element from causing a blank page */
    table, tr, td, th { page-break-inside: avoid !important; }
    .items-tbl        { page-break-inside: avoid !important; }
    .totals-inner     { page-break-inside: avoid !important; }
    .dbox             { page-break-inside: avoid !important; }
}

</style>
</head>
<body>

<div class="screen-wrap">


@php
    $isPaid    = $invoice->balance <= 0;
    $isPartial = !$isPaid && $invoice->paid_amount > 0;
    $sTxt   = $isPaid ? 'FULLY PAID' : ($isPartial ? 'PARTIALLY PAID' : 'UNPAID');
    $sCls   = $isPaid ? 's-paid'     : ($isPartial ? 's-partial'      : 's-unpaid');
@endphp

<br><br>
<div class="invoice-card">

    {{-- PAID BANNER --}}
    @if($isPaid)
    <div class="paid-banner"> &nbsp; This invoice has been fully paid &nbsp;</div>
    @endif

    {{-- HEADER --}}
    <div class="inv-header">
        <table>
            <tr>
                <td style="width:55%;">
                    <div class="company-name">PrintCore ERP</div>
                    <div class="company-sub">Professional Printing Solutions</div>
                </td>
                <td style="width:45%;">
                    <div class="inv-label">INVOICE</div>
                    <div class="inv-ref">
                        <strong>INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</strong><br>
                        Date: <strong>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</strong>
                        @if(isset($invoice->due_date) && $invoice->due_date)
                        <br>Due:&nbsp; <strong>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</strong>
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- STATUS ROW --}}
    <div class="status-row">
        <table>
            <tr>
                <td style="width:50%;"><span class="s-pill {{ $sCls }}">{{ $sTxt }}</span></td>
                <td class="status-info">Invoice for <strong>{{ $invoice->customer_name }}</strong> &nbsp;&middot;&nbsp; {{ now()->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    {{-- BODY --}}
    <div class="inv-body">

        {{-- DETAILS --}}
        <table class="details-table">
            <tr>
                <td>
                    <div class="dbox">
                        <div class="dbox-title">Bill To</div>
                        <table>
                            <tr><td class="dk">Customer</td><td class="dv">{{ $invoice->customer_name }}</td></tr>
                            @if(isset($invoice->customer_phone) && $invoice->customer_phone)
                            <tr><td class="dk">Phone</td><td class="dv">{{ $invoice->customer_phone }}</td></tr>
                            @endif
                            @if(isset($invoice->customer_email) && $invoice->customer_email)
                            <tr><td class="dk">Email</td><td class="dv">{{ $invoice->customer_email }}</td></tr>
                            @endif
                            @if(isset($invoice->customer_address) && $invoice->customer_address)
                            <tr><td class="dk">Address</td><td class="dv">{{ $invoice->customer_address }}</td></tr>
                            @endif
                        </table>
                    </div>
                </td>
                <td>
                    <div class="dbox">
                        <div class="dbox-title">Invoice Info</div>
                        <table>
                            <tr><td class="dk">Invoice No.</td><td class="dv">INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</td></tr>
                            <tr><td class="dk">Date</td><td class="dv">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td></tr>
                            @if(isset($invoice->due_date) && $invoice->due_date)
                            <tr><td class="dk">Due Date</td><td class="dv {{ $invoice->balance > 0 ? 'dv-red' : '' }}">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</td></tr>
                            @endif
                            <tr><td class="dk">Payment</td><td class="dv">{{ $invoice->paid_amount ?? '—' }}</td></tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        {{-- ITEMS --}}
        <div class="sec-head">Invoice Items</div>
        <table class="items-tbl">
            <thead>
                <tr>
                    <th style="width:32px;">#</th>
                    <th>Description</th>
                    <th class="tc" style="width:48px;">Qty</th>
                    <th class="tr" style="width:100px;">Unit Price</th>
                    <th class="tr" style="width:110px;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoice->items ?? [] as $i => $item)
                <tr>
                    <td><span class="num-b">{{ $i + 1 }}</span></td>
                    <td>
                        <div class="desc-main">{{ $item->description }}</div>
                        @if(isset($item->notes) && $item->notes)
                        <div class="desc-sub">{{ $item->notes }}</div>
                        @endif
                    </td>
                    <td class="tc">{{ $item->quantity }}</td>
                    <td class="tr">Rs.{{ number_format($item->unit_price, 2) }}</td>
                    <td class="tr">Rs.{{ number_format($item->amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td><span class="num-b">1</span></td>
                    <td>
                        <div class="desc-main">Printing Services</div>
                        <div class="desc-sub">As per order</div>
                    </td>
                    <td class="tc">1</td>
                    <td class="tr">Rs.{{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="tr">Rs.{{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- TOTALS --}}
        <table class="totals-outer">
            <tr>
                <td class="totals-spacer"></td>
                <td class="totals-inner-wrap">
                    <table class="totals-inner">
                        <tr>
                            <td class="tl">Subtotal</td>
                            <td class="tv">Rs.{{ number_format($invoice->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="tax-l">Tax (GST 18%)</td>
                            <td class="tax-v">Rs.{{ number_format($invoice->tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="gt-l">Grand Total</td>
                            <td class="gt-v">Rs.{{ number_format($invoice->final_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="paid-l">Amount Paid</td>
                            <td class="paid-v">Rs.{{ number_format($invoice->paid_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="bal-l">Balance Due</td>
                            <td class="bal-v">Rs.{{ number_format($invoice->balance, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- PAYMENT METHOD --}}
        @if(isset($invoice->payment_method) && $invoice->payment_method && strtolower($invoice->payment_method) !== 'n/a')
        <div class="pm-strip">
            <div class="pm-label">Payment Method</div>
            <div class="pm-val">{{ $invoice->payment_method }}</div>
        </div>
        @endif

        {{-- TERMS --}}
        <div class="terms-box">
            <strong>Terms &amp; Conditions:</strong>
            All payments are due within 15 days of the invoice date.
            Please reference invoice number <strong>INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</strong> in your payment.
            Thank you for your business!
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="inv-footer">
        <div>Thank you for choosing our services</div>
        <div class="brand">PrintCore ERP &middot; Professional Printing Solutions &middot; {{ now()->year }}</div>
    </div>

</div>

</div>

</body>
</html>