@extends('layouts.app')
@section('content')


<style>

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:"DM Sans",sans-serif;padding:24px 24px 60px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:"Syne",sans-serif;font-size:20px;font-weight:700;display:flex;align-items:center;gap:10px;}

.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#8b5cf6,#7c3aed);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;}
.back-link{display:inline-flex;align-items:center;gap:6px;color:#6366f1;text-decoration:none;font-size:13px;font-weight:600;padding:7px 14px;border:1px solid #c7d2fe;border-radius:8px;background:#eef2ff;}

.form-wrap{max-width:560px;margin:0 auto;animation:fadeUp 0.5s ease 0.05s both;}
.card{background:#fff;border:1px solid #e9ebef;border-radius:16px;padding:24px;margin-bottom:18px;}
.card-title{font-family:"Syne",sans-serif;font-size:14px;font-weight:700;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid #f0f2f5;}

.inv-summary{background:#f9fafb;border:1px solid #f0f2f5;border-radius:12px;padding:16px;margin-bottom:20px;}
.inv-summary-row{display:flex;justify-content:space-between;font-size:13px;padding:5px 0;}
.is-label{color:#7c8394;}
.is-val{font-weight:600;color:#1a1d23;}

.is-final{font-size:16px;font-weight:700;color:#4f46e5;}
.is-balance{font-size:15px;font-weight:700;color:#be123c;}
.is-paid{color:#15803d;font-weight:600;}

.form-group{margin-bottom:16px;}
.form-label{font-size:11.5px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:6px;}
.req{color:#ef4444;}

.form-control{font-family:"DM Sans",sans-serif;font-size:13.5px;border:1px solid #e9ebef;border-radius:9px;padding:10px 14px;color:#1a1d23;background:#f9fafb;outline:none;transition:border 0.15s,background 0.15s;width:100%;}
.form-control:focus{border-color:#6366f1;background:#fff;box-shadow:0 0 0 3px rgba(99,102,241,0.08);}
.amount-input{font-size:18px;font-weight:700;}
.field-error{font-size:11px;color:#ef4444;margin-top:3px;}

.method-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:4px;}
.method-btn{border:1px solid #e9ebef;border-radius:9px;padding:10px 8px;text-align:center;cursor:pointer;font-size:12px;font-weight:600;color:#374151;background:#f9fafb;transition:all 0.15s;}
.method-btn input{display:none;}

.method-btn:has(input:checked),.method-btn.selected{background:#eef2ff;border-color:#6366f1;color:#4f46e5;}
.method-btn .mb-icon{font-size:18px;display:block;margin-bottom:4px;}

.btn-primary{display:flex;align-items:center;justify-content:center;gap:8px;padding:13px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(139,92,246,0.30);transition:all 0.15s;width:100%;}
.btn-primary:hover{transform:translateY(-1px);}

.balance-hint{background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:10px 13px;font-size:12.5px;color:#c2410c;margin-top:8px;}
.max-link{color:#6366f1;cursor:pointer;text-decoration:underline;font-weight:600;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div class="page-title"><div class="title-icon">💳</div>Record Payment</div>
        <a href="{{ route('billing.show', $invoice->id) }}">← Back to Invoice</a>
    </div>

    <div class="form-wrap">
        <div class="card">
            <div class="card-title">📋 Invoice Summary</div>
            <div class="inv-summary">
                <div class="inv-summary-row"><span class="is-label">Customer</span><span class="is-val">{{ $invoice->customer_name }}</span></div>
                <div class="inv-summary-row"><span class="is-label">Invoice #</span><span class="is-val">{{ $invoice->invoice_number ?? 'INV-'.str_pad($invoice->id,4,'0',STR_PAD_LEFT) }}</span></div>
                <div class="inv-summary-row"><span class="is-label">Grand Total</span><span class="is-final">₹{{ number_format($invoice->final_amount,2) }}</span></div>
                <div class="inv-summary-row" style="border-top:1px solid #f0f2f5;margin-top:6px;padding-top:10px;"><span class="is-label">Already Paid</span><span class="is-paid">₹{{ number_format($invoice->paid_amount,2) }}</span></div>
                <div class="inv-summary-row"><span class="is-label" style="font-weight:700;">Balance Due</span><span class="is-balance">₹{{ number_format(max(0, $invoice->final_amount - $invoice->paid_amount), 2) }}</span></div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">💰 Payment Details</div>
            <form method="POST" action="{{ route('billing.storePayment', $invoice->id) }}">
                @csrf

                @if($invoice->balance > 0)

<div class="form-group">
    <label class="form-label">
        Amount Received (₹)
        <span class="req">*</span>
    </label>

    <input class="form-control amount-input"
           type="number"
           name="amount"
           id="amountField"
           value="{{ old('amount', $invoice->balance) }}"
           min="0.01"
           max="{{ $invoice->balance }}"
           step="0.01"
           placeholder="0.00"
           required>

    @error('amount')
        <div class="field-error">{{ $message }}</div>
    @enderror

    <div class="balance-hint">
        Outstanding:
        <strong>₹{{ number_format($invoice->balance,2) }}</strong>

        &nbsp;|&nbsp;

        <span class="max-link"
              onclick="document.getElementById('amountField').value='{{ $invoice->balance }}'">
              Pay full amount
        </span>
    </div>
</div>

@else

<div class="alert alert-success">
    ✅ Invoice already fully paid.
</div>

@endif

                <div class="form-group">
                    <label class="form-label">Payment Method <span class="req">*</span></label>
                    <div class="method-grid">
                        @foreach(['Cash'=>'💵','UPI'=>'📱','Bank Transfer'=>'🏦','Cheque'=>'📄','Card'=>'💳','Other'=>'🔄'] as $method => $icon)
                        <label class="method-btn">
                            <input type="radio" name="payment_method" value="{{ $method }}" {{ old('payment_method','Cash')==$method?'checked':'' }}
                                onchange="document.querySelectorAll('.method-btn').forEach(b=>b.classList.remove('selected'));this.parentElement.classList.add('selected')">
                            <span class="mb-icon">{{ $icon }}</span>{{ $method }}
                        </label>
                        @endforeach
                    </div>
                    @error('payment_method')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Payment Date <span class="req">*</span></label>
                    <input class="form-control" type="date" name="payment_date" value="{{ old('payment_date',date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Reference / Transaction ID</label>
                    <input class="form-control" type="text" name="reference" value="{{ old('reference') }}" placeholder="UTR, cheque no., transaction ID…">
                </div>

                <div class="form-group">
                    <label class="form-label">Note</label>
                    <textarea class="form-control" name="note" rows="2" placeholder="Optional note about this payment…">{{ old('note') }}</textarea>
                </div>

                <button type="submit" class="btn-primary">✅ Save Payment</button>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.method-btn input').forEach(inp => {
    if(inp.checked) inp.parentElement.classList.add('selected');
});
</script>
@endsection