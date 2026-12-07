@extends('layouts.app')
@section('content')


<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;animation:fadeDown 0.5s ease both;max-width:660px;margin-left:auto;margin-right:auto;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#0891b2,#0e7490);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(8,145,178,0.3);}
.page-sub{font-size:13px;color:#7c8394;margin-top:4px;margin-left:46px;}

.btn-back{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#6b7280;background:#fff;border:1px solid #e5e7eb;border-radius:10px;text-decoration:none;transition:all 0.18s;}
.btn-back:hover{background:#f9fafb;color:#374151;text-decoration:none;}

.form-card{background:#fff;border:1px solid #e9ebef;border-radius:16px;overflow:hidden;max-width:660px;margin:0 auto;animation:fadeUp 0.55s ease 0.1s both;}
.form-card-head{display:flex;align-items:center;gap:10px;padding:16px 24px;border-bottom:1px solid #f0f2f5;}
.fh-dot{width:8px;height:8px;border-radius:50%;}
.fh-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:600;color:#1a1d23;}
.form-card-body{padding:28px 24px;}

.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px;}
.field-group{display:flex;flex-direction:column;margin-bottom:20px;}
.field-label{display:flex;align-items:center;gap:7px;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:7px;}
.lbl-icon{width:20px;height:20px;border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:11px;}
.req{color:#ef4444;font-size:11px;margin-left:2px;}

.field-input,.field-select,.field-textarea{width:100%;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:13.5px;color:#1a1d23;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:10px;outline:none;transition:border-color 0.2s,box-shadow 0.2s,background 0.2s;}
.field-input:focus,.field-select:focus,.field-textarea:focus{border-color:#0891b2;background:#fff;box-shadow:0 0 0 3px rgba(8,145,178,0.1);}
.field-input::placeholder,.field-textarea::placeholder{color:#c4cad4;}
.field-select{cursor:pointer;}
.field-textarea{resize:vertical;min-height:80px;}
.field-hint{font-size:11.5px;color:#9ca3af;margin-top:5px;}

/* Payment method cards */
.method-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;}
.method-option{position:relative;}
.method-option input[type=radio]{position:absolute;opacity:0;width:0;height:0;}
.method-card{display:flex;flex-direction:column;align-items:center;gap:4px;padding:11px 6px;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:10px;cursor:pointer;text-align:center;transition:all 0.18s;}
.method-card:hover{background:#ecfeff;border-color:#67e8f9;}
.method-option input:checked + .method-card{background:#ecfeff;border-color:#0891b2;box-shadow:0 0 0 3px rgba(8,145,178,0.12);}
.method-card .mi{font-size:18px;}
.method-card .ml{font-size:11px;font-weight:600;color:#374151;}
.method-option input:checked + .method-card .ml{color:#0e7490;}

/* Status toggle */
.status-row{display:flex;gap:10px;}
.status-opt{position:relative;flex:1;}
.status-opt input[type=radio]{position:absolute;opacity:0;width:0;height:0;}
.status-card{display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:10px;cursor:pointer;font-size:13px;font-weight:600;color:#374151;transition:all 0.18s;}
.status-opt input:checked + .status-card.paid{background:#f0fdf4;border-color:#22c55e;color:#15803d;box-shadow:0 0 0 3px rgba(34,197,94,0.12);}
.status-opt input:checked + .status-card.pending{background:#fff7ed;border-color:#f97316;color:#c2410c;box-shadow:0 0 0 3px rgba(249,115,22,0.12);}

.form-divider{height:1px;background:#f0f2f5;margin:24px 0;}
.form-actions{display:flex;align-items:center;gap:10px;justify-content:flex-end;}
.btn-submit{display:inline-flex;align-items:center;gap:7px;padding:11px 22px;font-family:'DM Sans',sans-serif;font-size:13.5px;font-weight:600;color:#fff;background:linear-gradient(140deg,#0891b2,#0e7490);border:none;border-radius:10px;cursor:pointer;box-shadow:0 4px 14px rgba(8,145,178,0.35);transition:transform 0.2s,box-shadow 0.2s;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(8,145,178,0.45);}
.btn-cancel{display:inline-flex;align-items:center;gap:6px;padding:11px 18px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#6b7280;background:#fff;border:1px solid #e5e7eb;border-radius:10px;text-decoration:none;transition:all 0.18s;}
.btn-cancel:hover{background:#f9fafb;color:#374151;text-decoration:none;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">💳</div>Add Vendor Payment</div>
            <div class="page-sub">Record a payment made to a vendor</div>
        </div>
        <a href="/inventory/payments" class="btn-back">← Back</a>
    </div>
    <div class="form-card">
        <div class="form-card-head">
            <span class="fh-dot" style="background:#0891b2;"></span>
            <span class="fh-title">Payment Information</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="/inventory/payments/store">
                @csrf
                <div class="grid-2">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#f5f3ff;color:#7c3aed;">🏭</span>Vendor <span class="req">*</span></div>
                        <select name="vendor_id" class="field-select" required>
                            <option value="">Select Vendor</option>
                            @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#ecfdf5;color:#059669;">💰</span>Amount <span class="req">*</span></div>
                        <input type="number" name="amount" class="field-input" placeholder="0.00" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="field-group">
                    <div class="field-label"><span class="lbl-icon" style="background:#eff6ff;color:#2563eb;">💳</span>Payment Method <span class="req">*</span></div>
                    <div class="method-grid">
                        <label class="method-option"><input type="radio" name="payment_method" value="Cash" checked><div class="method-card"><span class="mi">💵</span><span class="ml">Cash</span></div></label>
                        <label class="method-option"><input type="radio" name="payment_method" value="Bank Transfer"><div class="method-card"><span class="mi">🏦</span><span class="ml">Bank Transfer</span></div></label>
                        <label class="method-option"><input type="radio" name="payment_method" value="Cheque"><div class="method-card"><span class="mi">📝</span><span class="ml">Cheque</span></div></label>
                        <label class="method-option"><input type="radio" name="payment_method" value="UPI"><div class="method-card"><span class="mi">📱</span><span class="ml">UPI</span></div></label>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#fff7ed;color:#d97706;">📅</span>Payment Date <span class="req">*</span></div>
                        <input type="date" name="payment_date" class="field-input" required>
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#f0fdf4;color:#15803d;">✅</span>Status</div>
                        <div class="status-row">
                            <label class="status-opt"><input type="radio" name="status" value="Paid" checked><div class="status-card paid">✅ Paid</div></label>
                            <label class="status-opt"><input type="radio" name="status" value="Pending"><div class="status-card pending">⏳ Pending</div></label>
                        </div>
                    </div>
                </div>
                <div class="field-group" style="margin-top:20px;">
                    <div class="field-label"><span class="lbl-icon" style="background:#fafafa;color:#6b7280;">📋</span>Notes</div>
                    <textarea name="notes" class="field-textarea" placeholder="Optional payment notes..."></textarea>
                </div>
                <div class="form-divider"></div>
                <div class="form-actions">
                    <a href="/inventory/payments" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">💾 Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection