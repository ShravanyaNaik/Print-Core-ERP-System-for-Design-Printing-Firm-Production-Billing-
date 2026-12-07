@extends('layouts.app')
@section('content')

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.page-wrap{font-family:"DM Sans",sans-serif;padding:24px 24px 60px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;animation:fadeDown 0.5s ease both;}
.page-title{font-family:"Syne",sans-serif;font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#6366f1,#4f46e5);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(99,102,241,0.30);}
.back-link{display:inline-flex;align-items:center;gap:6px;color:#6366f1;text-decoration:none;font-size:13px;font-weight:600;padding:7px 14px;border:1px solid #c7d2fe;border-radius:8px;background:#eef2ff;transition:all 0.15s;}
.back-link:hover{background:#e0e7ff;}

.form-grid{display:grid;grid-template-columns:1fr 380px;gap:18px;animation:fadeUp 0.5s ease 0.05s both;}
@media(max-width:900px){.form-grid{grid-template-columns:1fr;}}

.card{background:#fff;border:1px solid #e9ebef;border-radius:16px;padding:20px;margin-bottom:18px;}
.card-title{font-family:"Syne",sans-serif;font-size:14px;font-weight:700;color:#1a1d23;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid #f0f2f5;display:flex;align-items:center;gap:8px;}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;}
.form-row-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:14px;}
.form-group{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.form-group:last-child{margin-bottom:0;}
.form-label{font-size:11.5px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:0.05em;}
.form-label .req{color:#ef4444;}

.form-control{font-family:"DM Sans",sans-serif;font-size:13px;border:1px solid #e9ebef;border-radius:9px;padding:9px 13px;color:#1a1d23;background:#f9fafb;outline:none;transition:border 0.15s,background 0.15s;width:100%;}
.form-control:focus{border-color:#6366f1;background:#fff;box-shadow:0 0 0 3px rgba(99,102,241,0.08);}
.form-control.error{border-color:#ef4444;}
.field-error{font-size:11px;color:#ef4444;margin-top:2px;}

/* Line Items */
.items-table{width:100%;border-collapse:collapse;margin-bottom:10px;}
.items-table th{font-size:10px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.07em;padding:7px 8px;text-align:left;background:#f9fafb;border-bottom:1px solid #f0f2f5;}
.items-table td{padding:6px 6px;border-bottom:1px solid #f9fafb;vertical-align:middle;}
.items-table tr:last-child td{border-bottom:none;}
.item-input{font-family:"DM Sans",sans-serif;font-size:12.5px;border:1px solid #e9ebef;border-radius:7px;padding:7px 9px;width:100%;outline:none;background:#f9fafb;color:#1a1d23;transition:border 0.15s;}
.item-input:focus{border-color:#6366f1;background:#fff;}

.item-amount{font-size:12.5px;font-weight:600;color:#374151;text-align:right;padding-right:6px;}
.remove-item{background:none;border:none;color:#f43f5e;font-size:16px;cursor:pointer;padding:2px 6px;border-radius:5px;line-height:1;}
.remove-item:hover{background:#fff1f2;}
.add-item-btn{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;color:#6366f1;background:#eef2ff;border:1px solid #c7d2fe;border-radius:8px;padding:7px 14px;cursor:pointer;transition:all 0.15s;margin-top:4px;}
.add-item-btn:hover{background:#e0e7ff;}

.totals-card{background:#fff;border:1px solid #e9ebef;border-radius:16px;padding:20px;position:sticky;top:20px;}
.totals-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f4f5f7;font-size:13px;}
.totals-row:last-child{border-bottom:none;}
.totals-label{color:#7c8394;font-weight:500;}
.totals-value{font-weight:600;color:#1a1d23;}
.totals-final{font-size:16px;font-weight:700;color:#1a1d23;}
.totals-final-val{font-size:18px;font-weight:700;color:#6366f1;}

.gst-toggle{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#374151;cursor:pointer;padding:10px 0;}
.toggle-switch{position:relative;width:36px;height:20px;flex-shrink:0;}
.toggle-switch input{opacity:0;width:0;height:0;}
.toggle-slider{position:absolute;inset:0;background:#d1d5db;border-radius:20px;cursor:pointer;transition:background 0.2s;}
.toggle-slider::before{content:"";position:absolute;width:14px;height:14px;left:3px;top:3px;background:#fff;border-radius:50%;transition:transform 0.2s;}
.toggle-switch input:checked+.toggle-slider{background:#6366f1;}
.toggle-switch input:checked+.toggle-slider::before{transform:translateX(16px);}

.gst-type-row{display:flex;gap:8px;margin-bottom:12px;}
.gst-type-btn{flex:1;padding:8px 4px;text-align:center;border:1px solid #e9ebef;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.15s;background:#f9fafb;color:#7c8394;}
.gst-type-btn.active{background:#eef2ff;border-color:#6366f1;color:#4f46e5;}

.tax-detail{font-size:11.5px;color:#9ca3af;line-height:1.8;}
.tax-detail span{font-weight:600;color:#7c3aed;}

.advance-section{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px;margin-top:12px;}
.advance-section .form-label{color:#15803d;}

.btn-primary{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;border-radius:10px;font-size:13.5px;font-weight:600;cursor:pointer;box-shadow:0 4px 12px rgba(99,102,241,0.30);transition:all 0.15s;width:100%;justify-content:center;margin-top:14px;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(99,102,241,0.40);}
.btn-secondary{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;background:#f4f5f7;color:#374151;border:1px solid #e9ebef;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;width:100%;justify-content:center;margin-top:8px;text-decoration:none;}

.notes-field{min-height:70px;resize:vertical;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-wrap">
    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title"><div class="title-icon">➕</div>{{ isset($invoice) ? 'Edit Invoice' : 'New Invoice' }}</div>
        </div>
        <a href="/billing" class="back-link">← Back to Invoices</a>
    </div>

   <form action="{{ isset($invoice) ? route('billing.update', $invoice->id) : route('billing.store') }}" method="POST">
    @csrf

    @if(isset($invoice))
        @method('PUT')
    @endif

    @if(isset($order))
        <input type="hidden" name="order_id" value="{{ $order->id }}">
    @endif
        <div class="form-grid">
            <div>
                <div class="card">
                    <div class="card-title">👤 Customer Details</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Customer Name <span class="req">*</span></label>
                            <input type="text" name="customer_name" value="{{ isset($order) ? $order->customer_name : old('customer_name') }}">                            @error('customer_name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input class="form-control" type="text" name="customer_phone" value="{{ old('customer_phone',$invoice->customer_phone??'') }}" placeholder="+91 98765 43210">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="customer_email" value="{{ old('customer_email',$invoice->customer_email??'') }}" placeholder="customer@email.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">GSTIN</label>
                            <input class="form-control" type="text" name="customer_gstin" value="{{ old('customer_gstin',$invoice->customer_gstin??'') }}" placeholder="22AAAAA0000A1Z5" maxlength="15">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Billing Address</label>
                        <textarea class="form-control notes-field" name="customer_address" placeholder="Street, City, State, PIN">{{ old('customer_address',$invoice->customer_address??'') }}</textarea>
                    </div>
                </div>

                <!-- Invoice Details -->
                <div class="card">
                    <div class="card-title">🧾 Invoice Details</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Invoice Date <span class="req">*</span></label>
                            <input class="form-control" type="date" name="invoice_date" value="{{ old('invoice_date',$invoice->invoice_date??date('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Due Date</label>
                            <input class="form-control" type="date" name="due_date" value="{{ old('due_date',$invoice->due_date??'') }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Invoice Number</label>
                            <input class="form-control" type="text" name="invoice_number" value="{{ old('invoice_number',$invoice->invoice_number??$nextInvoiceNo) }}" placeholder="INV-0001">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status">
                                <option value="Pending" {{ old('status',$invoice->status??'Pending')=='Pending'?'selected':'' }}>Pending</option>
                                <option value="Paid" {{ old('status',$invoice->status??'')=='Paid'?'selected':'' }}>Paid</option>
                                <option value="Partial" {{ old('status',$invoice->status??'')=='Partial'?'selected':'' }}>Partial</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Terms</label>
                        <input class="form-control" type="text" name="payment_terms" value="{{ old('payment_terms',$invoice->payment_terms??'') }}" placeholder="e.g. Net 30, Immediate, 50% advance">
                    </div>
                </div>

                <!-- Line Items -->
<div class="card">
    <div class="card-title">📦 Line Items</div>

    <table class="items-table" id="itemsTable">
        <thead>
            <tr>
                <th style="width:35%">Description</th>
                <th style="width:12%">Qty</th>
                <th style="width:18%">Unit Price (₹)</th>
                <th style="width:12%">Disc %</th>
                <th style="width:16%">Amount (₹)</th>
                <th style="width:7%"></th>
            </tr>
        </thead>

        <tbody>
        @if(isset($order))
            @php
                $unitPrice = $order->quantity > 0 ? $order->total_price / $order->quantity : 0;
            @endphp

            <tr>
                <!-- ✅ Description -->
                <td>
                    <input type="text" name="description[]" 
                           value="{{ $order->service }}" 
                           class="form-control">
                </td>

                <!-- ✅ Quantity -->
                <td>
                    <input type="number" name="quantity[]" 
                           value="{{ $order->quantity }}" 
                           class="form-control" oninput="calcRow(this)">
                </td>

                <!-- ✅ Price -->
                <td>
                    <input type="number" name="unit_price[]" 
                           value="{{ $unitPrice }}" 
                           class="form-control" oninput="calcRow(this)">
                </td>

                <!-- ✅ Discount -->
                <td>
                    <input type="number" name="discount[]" 
                           value="0" 
                           class="form-control" oninput="calcRow(this)">
                </td>

                <!-- ✅ Amount AUTO -->
                <td>
                    <input type="number" name="amount[]" 
                           value="{{ $order->total_price }}" 
                           class="form-control amount" readonly>
                </td>

                <td></td>
            </tr>

        @else
            <!-- ✅ Manual Entry -->
            <tr>
                <td>
                    <input type="text" name="description[]" class="form-control">
                </td>

                <td>
                    <input type="number" name="quantity[]" class="form-control" oninput="calcRow(this)">
                </td>

                <td>
                    <input type="number" name="unit_price[]" class="form-control" oninput="calcRow(this)">
                </td>

                <td>
                    <input type="number" name="discount[]" value="0" class="form-control" oninput="calcRow(this)">
                </td>

                <td>
                    <input type="number" name="amount[]" class="form-control amount" readonly>
                </td>

                <td></td>
            </tr>
        @endif
        </tbody>
    </table>

                    <button type="button" class="add-item-btn" onclick="addRow()">➕ Add Item</button>
                </div>

                <!-- Notes & Terms -->
                <div class="card">
                    <div class="card-title">📝 Notes & Terms</div>
                    <div class="form-group">
                        <label class="form-label">Notes (visible on invoice)</label>
                        <textarea class="form-control notes-field" name="notes" placeholder="Thank you for your business!">{{ old('notes',$invoice->notes??'') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Terms & Conditions</label>
                        <textarea class="form-control notes-field" name="terms" placeholder="Payment terms, return policy…">{{ old('terms',$invoice->terms??'') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Totals & Tax -->
            <div>
                <div class="totals-card">
                    <div class="card-title">💰 Invoice Summary</div>

                    <!-- GST Toggle -->
                    <label class="gst-toggle">
                        <span class="toggle-switch">
                            <input type="checkbox" id="gstToggle" name="apply_gst" value="1" {{ old('apply_gst',$invoice->apply_gst??true)?'checked':'' }} onchange="calcTotals()">
                            <span class="toggle-slider"></span>
                        </span>
                        Apply GST
                    </label>

                    <!-- GST Type -->
                    <div class="gst-type-row" id="gstTypeRow">
                        <div class="gst-type-btn active" onclick="setGSTType('intra',this)">Intra-State<br><small style="font-weight:400;font-size:10px;">CGST+SGST</small></div>
                        <div class="gst-type-btn" onclick="setGSTType('inter',this)">Inter-State<br><small style="font-weight:400;font-size:10px;">IGST</small></div>
                    </div>
                    <input type="hidden" name="gst_type" id="gstTypeInput" value="{{ old('gst_type',$invoice->gst_type??'intra') }}">

                    <!-- GST Rate -->
                    <div class="form-group">
                        <label class="form-label">GST Rate (%)</label>
                        <select class="form-control" name="gst_rate" id="gstRate" onchange="calcTotals()">
                            @foreach([0,5,12,18,28] as $rate)
                            <option value="{{ $rate }}" {{ old('gst_rate',$invoice->gst_rate??18)==$rate?'selected':'' }}>{{ $rate }}%</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Totals Display -->
                    <div class="totals-row">
                        <span class="totals-label">Subtotal</span>
                        <span class="totals-value" id="displaySubtotal">₹0.00</span>
                        <input type="hidden" name="total_amount" id="totalAmount">
                    </div>
                    <div class="totals-row" id="cgstRow">
                        <span class="totals-label">CGST (<span id="cgstPct">9</span>%)</span>
                        <span class="totals-value tax-cell" id="displayCGST">₹0.00</span>
                        <input type="hidden" name="cgst" id="cgstAmt">
                    </div>
                    <div class="totals-row" id="sgstRow">
                        <span class="totals-label">SGST (<span id="sgstPct">9</span>%)</span>
                        <span class="totals-value tax-cell" id="displaySGST">₹0.00</span>
                        <input type="hidden" name="sgst" id="sgstAmt">
                    </div>
                    <div class="totals-row" id="igstRow" style="display:none;">
                        <span class="totals-label">IGST (<span id="igstPct">18</span>%)</span>
                        <span class="totals-value tax-cell" id="displayIGST">₹0.00</span>
                        <input type="hidden" name="igst" id="igstAmt">
                    </div>
                    <div class="totals-row">
                        <span class="totals-label">Total Tax</span>
                        <span class="totals-value tax-cell" id="displayTax">₹0.00</span>
                        <input type="hidden" name="tax" id="taxAmt">
                    </div>
                    <div class="totals-row" style="border-top:2px solid #e9ebef;margin-top:4px;padding-top:12px;">
                        <span class="totals-label" style="font-weight:700;font-size:14px;color:#1a1d23;">Grand Total</span>
                        <span class="totals-final-val" id="displayFinal">₹0.00</span>
                        <input type="hidden" name="final_amount" id="finalAmount">
                    </div>

                    <!-- Advance Payment -->
                    <div class="advance-section">
                        <div class="form-group">
                            <label class="form-label" style="color:#15803d;">Advance Paid (₹)</label>
                            <input class="form-control" type="number" name="paid_amount" id="paidAmount" value="{{ old('paid_amount',$invoice->paid_amount??0) }}" min="0" step="0.01" placeholder="0.00" onchange="calcBalance()">
                        </div>
                        <div class="totals-row" style="border-top:1px solid #bbf7d0;margin-top:6px;padding-top:8px;">
                            <span class="totals-label" style="color:#15803d;">Balance Due</span>
                            <span class="totals-value amt-balance" id="displayBalance">₹0.00</span>
                            <input type="hidden" name="balance" id="balanceAmt">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        💾 {{ isset($invoice) ? 'Update Invoice' : 'Save Invoice' }}
                    </button>
                    <a href="/billing" class="btn-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let itemIndex = {{ count($items ?? []) }};
let gstType = '{{ old('gst_type',$invoice->gst_type??'intra') }}';

function setGSTType(type, el) {
    gstType = type;
    document.getElementById('gstTypeInput').value = type;
    document.querySelectorAll('.gst-type-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('igstRow').style.display = type==='inter' ? 'flex' : 'none';
    document.getElementById('cgstRow').style.display = type==='intra' ? 'flex' : 'none';
    document.getElementById('sgstRow').style.display = type==='intra' ? 'flex' : 'none';
    calcTotals();
}



function calcTotals() {
    let subtotal = 0;
    document.querySelectorAll('[name*="[amount]"]').forEach(inp => { subtotal += parseFloat(inp.value)||0; });
    const applyGst = document.getElementById('gstToggle').checked;
    const rate = parseFloat(document.getElementById('gstRate').value) || 0;
    let cgst=0, sgst=0, igst=0, tax=0;
    if(applyGst && rate > 0) {
        if(gstType==='intra') {
            cgst = subtotal * (rate/2) / 100;
            sgst = subtotal * (rate/2) / 100;
            tax = cgst + sgst;
            document.getElementById('cgstPct').textContent = rate/2;
            document.getElementById('sgstPct').textContent = rate/2;
        } else {
            igst = subtotal * rate / 100;
            tax = igst;
            document.getElementById('igstPct').textContent = rate;
        }
    }
    const final = subtotal + tax;
    document.getElementById('displaySubtotal').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('displayCGST').textContent = '₹' + cgst.toFixed(2);
    document.getElementById('displaySGST').textContent = '₹' + sgst.toFixed(2);
    document.getElementById('displayIGST').textContent = '₹' + igst.toFixed(2);
    document.getElementById('displayTax').textContent = '₹' + tax.toFixed(2);
    document.getElementById('displayFinal').textContent = '₹' + final.toFixed(2);
    document.getElementById('totalAmount').value = subtotal.toFixed(2);
    document.getElementById('cgstAmt').value = cgst.toFixed(2);
    document.getElementById('sgstAmt').value = sgst.toFixed(2);
    document.getElementById('igstAmt').value = igst.toFixed(2);
    document.getElementById('taxAmt').value = tax.toFixed(2);
    document.getElementById('finalAmount').value = final.toFixed(2);
    calcBalance();
}

function calcBalance() {
    const final = parseFloat(document.getElementById('finalAmount').value) || 0;
    const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
    const balance = Math.max(0, final - paid);
    document.getElementById('displayBalance').textContent = '₹' + balance.toFixed(2);
    document.getElementById('balanceAmt').value = balance.toFixed(2);
}

function addRow() {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = document.createElement('tr');

    row.innerHTML = `
        <td>
            <input type="text" name="description[]" class="form-control">
        </td>

        <td>
            <input type="number" name="quantity[]" class="form-control" oninput="calcRow(this)">
        </td>

        <td>
            <input type="number" name="unit_price[]" class="form-control" oninput="calcRow(this)">
        </td>

        <td>
            <input type="number" name="discount[]" value="0" class="form-control" oninput="calcRow(this)">
        </td>

        <td>
            <input type="number" name="amount[]" class="form-control amount" readonly>
        </td>

        <td>
            <button type="button" onclick="removeRow(this)">❌</button>
        </td>
    `;
      tbody.appendChild(row);
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.line-item-row');
    if(rows.length <= 1) { alert('At least one item is required.'); return; }
    btn.closest('tr').remove();
    calcTotals();
}

// Init on load
window.addEventListener('load', () => {
    // Init gst type UI
    if(gstType==='inter') {
        document.querySelector('.gst-type-btn').classList.remove('active');
        document.querySelectorAll('.gst-type-btn')[1].classList.add('active');
        document.getElementById('igstRow').style.display = 'flex';
        document.getElementById('cgstRow').style.display = 'none';
        document.getElementById('sgstRow').style.display = 'none';
    }
    calcTotals();
});



function calcRow(el) {

    let row = el.closest('tr');

    let qty =
        parseFloat(row.querySelector('input[name="quantity[]"]').value) || 0;

    let price =
        parseFloat(row.querySelector('input[name="unit_price[]"]').value) || 0;

    let discount =
        parseFloat(row.querySelector('input[name="discount[]"]').value) || 0;

    let amountField = row.querySelector('.amount');

    let total = qty * price;

    let discountAmount = total * discount / 100;

    let finalAmount = total - discountAmount;

    amountField.value = finalAmount.toFixed(2);

    calcTotals();
}


function calcTotals() {
    let amounts = document.querySelectorAll('[name="amount[]"]');

    let subtotal = 0;

    amounts.forEach(el => {
        subtotal += parseFloat(el.value) || 0;
    });

    // ✅ DISPLAY SUBTOTAL
    document.getElementById('displaySubtotal').innerText = '₹' + subtotal.toFixed(2);
    document.getElementById('totalAmount').value = subtotal;

    let applyGST = document.getElementById('gstToggle').checked;
    let gstRate = parseFloat(document.getElementById('gstRate').value) || 0;
    let gstType = document.getElementById('gstTypeInput').value;

    let tax = 0, cgst = 0, sgst = 0, igst = 0;

    if (applyGST) {
        tax = (subtotal * gstRate) / 100;

        if (gstType === 'intra') {
            cgst = tax / 2;
            sgst = tax / 2;

            document.getElementById('displayCGST').innerText = '₹' + cgst.toFixed(2);
            document.getElementById('displaySGST').innerText = '₹' + sgst.toFixed(2);
            document.getElementById('displayIGST').innerText = '₹0.00';

        } else {
            igst = tax;

            document.getElementById('displayIGST').innerText = '₹' + igst.toFixed(2);
            document.getElementById('displayCGST').innerText = '₹0.00';
            document.getElementById('displaySGST').innerText = '₹0.00';
        }
    } else {
        document.getElementById('displayCGST').innerText = '₹0.00';
        document.getElementById('displaySGST').innerText = '₹0.00';
        document.getElementById('displayIGST').innerText = '₹0.00';
    }

    // ✅ TOTAL TAX
    document.getElementById('displayTax').innerText = '₹' + tax.toFixed(2);
    document.getElementById('taxAmt').value = tax;

    // ✅ FINAL TOTAL
    let final = subtotal + tax;
    document.getElementById('displayFinal').innerText = '₹' + final.toFixed(2);
    document.getElementById('finalAmount').value = final;

    // ✅ SAVE VALUES
    document.getElementById('cgstAmt').value = cgst;
    document.getElementById('sgstAmt').value = sgst;
    document.getElementById('igstAmt').value = igst;

    calcBalance();
}


</script>
@endsection