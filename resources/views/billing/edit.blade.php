@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px 28px 48px; min-height: 100vh;
    background: #f4f5f7; color: #1a1d23;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
}

/* TOPBAR */
.topbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 28px; animation: fadeDown 0.5s ease both;
    max-width: 700px; margin-left: auto; margin-right: auto;
}
.page-title {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700;
    color: #1a1d23; display: flex; align-items: center; gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    border-radius: 10px; display: flex; align-items: center;
    justify-content: center; font-size: 16px;
    box-shadow: 0 4px 12px rgba(99,102,241,0.30);
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 10px; text-decoration: none; transition: all 0.18s;
}
.btn-back:hover { background: #f9fafb; color: #374151; text-decoration: none; }

/* INVOICE PREVIEW CARD */
.invoice-preview {
    display: flex; align-items: center; gap: 14px;
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 14px; padding: 16px 20px;
    margin-bottom: 20px; max-width: 700px;
    margin-left: auto; margin-right: auto;
    animation: fadeUp 0.5s ease 0.05s both;
}
.inv-icon {
    width: 46px; height: 46px; border-radius: 12px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: #4f46e5; font-size: 22px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; border: 1.5px solid #c7d2fe;
}
.inv-id {
    font-family: 'Syne', sans-serif; font-size: 15px;
    font-weight: 700; color: #1a1d23;
}
.inv-meta { font-size: 12.5px; color: #7c8394; margin-top: 2px; }
.inv-status { margin-left: auto; }
.status-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 13px; border-radius: 20px;
    font-size: 12px; font-weight: 700; border: 1px solid transparent;
}
.status-pill::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; flex-shrink: 0;
}
.s-paid    { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.s-paid::before { background: #22c55e; box-shadow: 0 0 4px rgba(34,197,94,0.6); }
.s-pending { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
.s-pending::before { background: #f43f5e; box-shadow: 0 0 4px rgba(244,63,94,0.6); }
.s-partial { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
.s-partial::before { background: #f97316; }

/* FORM CARD */
.form-card {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; overflow: hidden;
    max-width: 700px; margin: 0 auto;
    animation: fadeUp 0.55s ease 0.1s both;
}
.form-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 24px; border-bottom: 1px solid #f0f2f5;
}
.fh-dot { width: 8px; height: 8px; border-radius: 50%; }
.fh-title {
    font-family: 'Syne', sans-serif; font-size: 14px;
    font-weight: 600; color: #1a1d23;
}
.form-card-body { padding: 28px 24px; }

/* FIELDS */
.field-group { display: flex; flex-direction: column; margin-bottom: 22px; }
.field-label {
    display: flex; align-items: center; gap: 7px;
    font-size: 12.5px; font-weight: 600; color: #374151; margin-bottom: 7px;
}
.lbl-icon {
    width: 20px; height: 20px; border-radius: 5px;
    display: flex; align-items: center; justify-content: center; font-size: 11px;
}
.field-required { font-size: 11px; color: #ef4444; margin-left: 2px; }
.field-hint { font-size: 11.5px; color: #9ca3af; margin-top: 5px; }

.field-input {
    width: 100%; padding: 11px 14px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px;
    color: #1a1d23; background: #f9fafb;
    border: 1.5px solid #e5e7eb; border-radius: 10px;
    outline: none; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.field-input:focus {
    border-color: #6366f1; background: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
}
.field-input::placeholder { color: #c4cad4; }

/* Amount fields with ₹ prefix */
.amount-wrap { position: relative; }
.amount-prefix {
    position: absolute; left: 13px; top: 50%;
    transform: translateY(-50%);
    font-size: 14px; font-weight: 600; color: #9ca3af;
    pointer-events: none;
}
.amount-wrap .field-input { padding-left: 28px; }
.amount-wrap .field-input:focus { border-color: #6366f1; }

/* Live summary box */
.summary-box {
    background: #f9fafb; border: 1px solid #e9ebef;
    border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;
}
.summary-box-title {
    font-size: 11px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 14px;
}
.summary-row {
    display: flex; justify-content: space-between;
    align-items: center; padding: 6px 0; font-size: 13px;
}
.summary-label { color: #7c8394; }
.summary-value { font-weight: 600; color: #374151; }
.summary-divider { height: 1px; background: #e9ebef; margin: 8px 0; }
.summary-row.grand .summary-label { font-weight: 700; color: #1a1d23; font-size: 14px; }
.summary-row.grand .summary-value {
    font-family: 'Syne', sans-serif; font-size: 18px;
    font-weight: 800; color: #6366f1;
}
.summary-paid { color: #15803d !important; }
.summary-bal  { color: #be123c !important; font-size: 15px !important; }

.form-divider { height: 1px; background: #f0f2f5; margin: 24px 0; }

/* ACTIONS */
.form-actions { display: flex; align-items: center; gap: 10px; justify-content: flex-end; }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 11px 24px; font-family: 'DM Sans', sans-serif;
    font-size: 13.5px; font-weight: 600; color: #fff;
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    border: none; border-radius: 10px; cursor: pointer;
    box-shadow: 0 4px 14px rgba(99,102,241,0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); }
.btn-cancel {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 11px 18px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 10px; text-decoration: none; transition: all 0.18s;
}
.btn-cancel:hover { background: #f9fafb; color: #374151; text-decoration: none; }

@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div>
            <div class="page-title">
                <div class="title-icon">✏️</div>
                Edit Invoice
            </div>
            <div class="page-sub">Update invoice details for this customer</div>
        </div>
        <a href="{{ url('billing') }}" class="btn-back">← Back</a>
    </div>

    {{-- INVOICE PREVIEW --}}
    <div class="invoice-preview">
        <div class="inv-icon">🧾</div>
        <div>
            <div class="inv-id">INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</div>
            <div class="inv-meta">{{ $invoice->customer_name }} · ₹{{ number_format($invoice->final_amount ?? $invoice->total_amount, 2) }}</div>
        </div>
        <div class="inv-status">
            @if($invoice->status == 'Paid')
                <span class="status-pill s-paid">✓ Paid</span>
            @elseif($invoice->status == 'Partial')
                <span class="status-pill s-partial">Partial</span>
            @else
                <span class="status-pill s-pending">Pending</span>
            @endif
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-card">
        <div class="form-card-head">
            <span class="fh-dot" style="background:#6366f1;"></span>
            <span class="fh-title">Invoice Information</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('billing.update', $invoice->id) }}">
                @csrf
                @method('PUT')

                {{-- Customer Name --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#eef2ff;color:#4f46e5;">👤</span>
                        Customer Name <span class="field-required">*</span>
                    </div>
                    <input type="text"
                           name="customer_name"
                           class="field-input"
                           value="{{ old('customer_name', $invoice->customer_name) }}"
                           placeholder="Customer full name"
                           required>
                </div>

                {{-- Total Amount --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#ecfdf5;color:#059669;">💰</span>
                        Total Amount <span class="field-required">*</span>
                    </div>
                    <div class="amount-wrap">
                        <span class="amount-prefix">₹</span>
                        <input type="number"
                               name="total_amount"
                               id="totalAmt"
                               class="field-input"
                               value="{{ old('total_amount', $invoice->total_amount) }}"
                               placeholder="0.00"
                               min="0" step="0.01"
                               oninput="updateSummary()"
                               required>
                    </div>
                    <div class="field-hint">Base amount before tax</div>
                </div>

                <input type="hidden" 
       name="tax" 
       id="taxInput"
       value="{{ $invoice->tax }}">

<input type="hidden" 
       name="final_amount" 
       id="finalInput"
       value="{{ $invoice->final_amount }}">
                {{-- Paid Amount --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#fff7ed;color:#d97706;">✅</span>
                        Amount Paid
                    </div>
                    <div class="amount-wrap">
                        <span class="amount-prefix">₹</span>
                        <input type="number"
                               name="paid_amount"
                               id="paidAmt"
                               class="field-input"
                               value="{{ old('paid_amount', $invoice->paid_amount) }}"
                               placeholder="0.00"
                               min="0" step="0.01"
                               oninput="updateSummary()">
                    </div>
                    <div class="field-hint">Amount already collected from the customer</div>
                </div>

                {{-- Live Summary --}}
                <div class="summary-box">
                    <div class="summary-box-title">💡 Live Summary</div>
                    <div class="summary-row">
                        <span class="summary-label">Total Amount</span>
                        <span class="summary-value" id="s-total">{{ number_format($invoice->final_amount, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Amount Paid</span>
                        <span class="summary-value summary-paid" id="s-paid">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row grand">
                        <span class="summary-label">Balance Due</span>
                        <span class="summary-value summary-bal" id="s-balance">₹{{ number_format($invoice->final_amount - $invoice->paid_amount, 2) }}</span>
                    </div>
                </div>

                <div class="form-divider"></div>

                <div class="form-actions">
                    <a href="{{ url('billing') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">✔ Update Invoice</button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
function updateSummary() {
    var total   = parseFloat(document.getElementById('totalAmt').value) || 0;
    var paid    = parseFloat(document.getElementById('paidAmt').value)  || 0;
    var tax = total * 0.18;
    var final = total + tax;
    var balance = Math.max(0, final - paid);

    document.getElementById('taxInput').value = tax.toFixed(2);
    document.getElementById('finalInput').value = final.toFixed(2);
    
    document.getElementById('s-total').textContent   = '₹' + final.toFixed(2);
    document.getElementById('s-paid').textContent    = '₹' + paid.toFixed(2);
    document.getElementById('s-balance').textContent = '₹' + balance.toFixed(2);
    document.getElementById('s-balance').style.color = balance === 0 ? '#15803d' : '#be123c';
    
}
</script>

@endsection