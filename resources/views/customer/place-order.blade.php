@extends('layouts.app')
@section('content')

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body, .container, .container-fluid, main, #app { overflow-x: hidden !important; }

.page-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 30px 30px 60px;
    min-height: 100vh;
    background: #e8eaf0;
    color: #0f1117;
    margin-left: -15px; margin-right: -15px;
    margin-top: -20px; width: calc(100% + 30px);
    position: relative; overflow: hidden;
}
.page-wrap::before {
    content: ''; position: absolute; top: -100px; right: -60px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(99,102,241,0.09) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.page-wrap > * { position: relative; z-index: 1; }

.topbar {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 28px;
    animation: slideDown 0.6s cubic-bezier(0.16,1,0.3,1) both;
    flex-wrap: wrap; gap: 12px;
}
.topbar-left .eyebrow {
    font-size: 11px; font-weight: 600; letter-spacing: 0.15em;
    text-transform: uppercase; color: #6366f1; margin-bottom: 5px;
}
.topbar-left h1 {
    font-family: 'Instrument Serif', Georgia, serif;
    font-size: 30px; font-weight: 400; color: #1e2235;
    line-height: 1.1; letter-spacing: -0.4px;
}
.topbar-left h1 em { font-style: italic; color: #6366f1; }
.topbar-right { display: flex; align-items: center; gap: 10px; }
.topbar-badge {
    display: flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    border-radius: 40px; padding: 7px 16px;
    font-size: 12px; font-weight: 600; color: #6b7280;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
}
.topbar-badge .dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; box-shadow: 0 0 6px rgba(16,185,129,0.5);
    animation: pulse 2s ease infinite;
}
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid rgba(0,0,0,0.08);
    border-radius: 10px; text-decoration: none;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04); transition: all 0.18s;
}
.btn-back:hover { background: #f4f5f7; color: #374151; text-decoration: none; }

.flow-steps {
    display: flex; align-items: center;
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px; padding: 16px 22px;
    margin-bottom: 24px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.06s both;
    max-width: 740px; margin-left: auto; margin-right: auto;
    overflow-x: auto; gap: 0;
}
.flow-step {
    display: flex; flex-direction: column; align-items: center;
    gap: 5px; flex: 1; position: relative; min-width: 72px;
}
.flow-step:not(:last-child)::after {
    content: ''; position: absolute; top: 13px; left: 60%;
    width: 80%; height: 2px; background: #e9ebef; z-index: 0;
}
.flow-step.step-done:not(:last-child)::after {
    background: linear-gradient(90deg, #10b981, #e9ebef);
}
.flow-step.step-active:not(:last-child)::after {
    background: linear-gradient(90deg, #6366f1, #e9ebef);
}
.fs-dot {
    width: 26px; height: 26px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; z-index: 1;
    border: 2px solid #e9ebef; background: #fff; color: #b0b5c4; flex-shrink: 0;
}
.fs-dot.active { background: #6366f1; border-color: #6366f1; color: #fff; box-shadow: 0 0 0 4px rgba(99,102,241,0.15); }
.fs-dot.done   { background: #10b981; border-color: #10b981; color: #fff; }
.fs-label { font-size: 10px; font-weight: 600; color: #b0b5c4; text-align: center; line-height: 1.3; }
.fs-label.active { color: #6366f1; }
.fs-label.done   { color: #10b981; }

.alert-success {
    display: flex; align-items: center; gap: 10px;
    background: #f0fdf4; border: 1px solid #bbf7d0;
    border-radius: 12px; padding: 14px 18px;
    margin-bottom: 20px; font-size: 13px; color: #15803d;
    max-width: 740px; margin-left: auto; margin-right: auto;
    animation: fadeUp 0.4s ease both;
}

.form-card {
    background: #fff; border: 1px solid rgba(0,0,0,0.06);
    border-radius: 18px; overflow: hidden;
    max-width: 740px; margin: 0 auto;
    box-shadow: 0 2px 14px rgba(0,0,0,0.05);
    animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.10s both;
}
.form-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 18px 24px; border-bottom: 1px solid rgba(0,0,0,0.05);
}
.fch-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.fch-title { font-family: 'Instrument Serif', Georgia, serif; font-size: 16px; color: #1e2235; }
.fch-sub { font-size: 12px; color: #9ca3af; margin-left: auto; }
.form-card-body { padding: 28px 24px; }

.field-group { display: flex; flex-direction: column; margin-bottom: 20px; }
.field-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px; }
.field-label {
    display: flex; align-items: center; gap: 6px;
    font-size: 11.5px; font-weight: 700; letter-spacing: 0.08em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 7px;
}
.field-req { color: #ef4444; font-size: 11px; margin-left: 2px; }
.field-hint { font-size: 11.5px; color: #b0b5c4; margin-top: 5px; }

.field-input, .field-select, .field-textarea, .field-date {
    width: 100%; padding: 11px 14px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px;
    color: #1e2235; background: #f8f9fc;
    border: 1.5px solid rgba(0,0,0,0.08);
    border-radius: 10px; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.field-input:focus, .field-select:focus,
.field-textarea:focus, .field-date:focus {
    border-color: #6366f1; background: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
}
.field-input::placeholder, .field-textarea::placeholder { color: #c4cad4; }
.field-select { cursor: pointer; }
.field-textarea { resize: vertical; min-height: 90px; }
.field-date { cursor: pointer; }

.amount-wrap { position: relative; }
.amount-prefix {
    position: absolute; left: 13px; top: 50%;
    transform: translateY(-50%);
    font-size: 14px; font-weight: 600; color: #9ca3af; pointer-events: none;
}
.amount-wrap .field-input { padding-left: 28px; }

.info-notice {
    display: flex; align-items: flex-start; gap: 10px;
    background: #eff6ff; border: 1px solid #bfdbfe;
    border-radius: 10px; padding: 12px 14px;
    margin-bottom: 22px; font-size: 12.5px; color: #1d4ed8; line-height: 1.5;
}
.info-notice-icon { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

.file-upload-box {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 8px; padding: 24px;
    background: #f8f9fc; border: 2px dashed rgba(0,0,0,0.10);
    border-radius: 10px; cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
}
.file-upload-box:hover { border-color: #6366f1; background: #f5f3ff; }
.file-upload-icon { font-size: 28px; opacity: 0.4; }
.file-upload-label { font-size: 13px; color: #9ca3af; text-align: center; }
.file-upload-label span { color: #6366f1; font-weight: 600; }
.file-input-hidden { display: none; }
#fileName { font-size: 12px; color: #6366f1; margin-top: 6px; }

.service-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 8px; margin-bottom: 4px;
}
.service-option { position: relative; }
.service-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.service-card {
    display: flex; flex-direction: column; align-items: center;
    gap: 5px; padding: 12px 8px;
    background: #f8f9fc; border: 1.5px solid rgba(0,0,0,0.08);
    border-radius: 10px; cursor: pointer; text-align: center;
    transition: all 0.18s ease;
}
.service-card:hover { background: #f0f2ff; border-color: #a5b4fc; }
.service-option input:checked + .service-card {
    background: #eef2ff; border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}
.service-card .svc-icon { font-size: 20px; }
.service-card .svc-name { font-size: 11.5px; font-weight: 600; color: #374151; line-height: 1.3; }
.service-option input:checked + .service-card .svc-name { color: #4f46e5; }
.other-input-wrap { margin-top: 10px; display: none; }
.other-input-wrap.visible { display: block; }

.form-divider { height: 1px; background: #f0f2f5; margin: 24px 0; }

.btn-submit {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px 24px;
    font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 700;
    color: #fff;
    background: linear-gradient(140deg, #6366f1, #4f46e5);
    border: none; border-radius: 12px; cursor: pointer;
    box-shadow: 0 4px 16px rgba(99,102,241,0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,0.45); }

@keyframes slideDown { from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse     { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.6;transform:scale(1.3);} }

@media (max-width: 640px) {
    .service-grid { grid-template-columns: repeat(2, 1fr); }
    .field-row-2  { grid-template-columns: 1fr; }
    .flow-steps   { padding: 12px 10px; }
}
</style>

<div class="page-wrap">

    <div class="topbar" style="margin-top:1%;">
        <div class="topbar-left">
            <div class="eyebrow">Customer Portal</div>
            <h1>Place <em>New Order</em></h1>
        </div>
        <div class="topbar-right">
            <a href="/customer/dashboard" class="btn-back">← Dashboard</a>
            <div class="topbar-badge">
                <span class="dot"></span>
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success">
        ✅ {{ session('success') }}
    </div>
    @endif

    <div class="flow-steps">
        <div class="flow-step step-active">
            <div class="fs-dot active">1</div>
            <div class="fs-label active">Place Order</div>
        </div>
        <div class="flow-step">
            <div class="fs-dot">2</div>
            <div class="fs-label">Sales Review</div>
        </div>
        <div class="flow-step">
            <div class="fs-dot">3</div>
            <div class="fs-label">Design</div>
        </div>
        <div class="flow-step">
            <div class="fs-dot">4</div>
            <div class="fs-label">Your Approval</div>
        </div>
        <div class="flow-step">
            <div class="fs-dot">5</div>
            <div class="fs-label">Production</div>
        </div>
        <div class="flow-step">
            <div class="fs-dot">6</div>
            <div class="fs-label">Billing</div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head">
            <span class="fch-dot" style="background:#6366f1;"></span>
            <span class="fch-title">Order Details</span>
            <span class="fch-sub">Sales team will confirm pricing &amp; schedule</span>
        </div>
        <div class="form-card-body">

            <div class="info-notice">
                <span class="info-notice-icon">ℹ️</span>
                <span>Your order will go directly to our <strong>Sales Team</strong> who will review it and get back to you with pricing confirmation. Track progress from your <strong>Job Status</strong> page.</span>
            </div>

            <form method="POST" action="/customer/place-order" enctype="multipart/form-data">
                @csrf

                <div class="field-group">
                    <div class="field-label">👤 Your Name <span class="field-req">*</span></div>
                    <input type="text" name="customer_name" class="field-input"
                           placeholder="Enter your full name"
                           value="{{ session('user') ?? old('customer_name') }}"
                           required>
                </div>

                <div class="field-group">
                    <div class="field-label">🖨 Select Service <span class="field-req">*</span></div>
                    <div class="service-grid">
                        <label class="service-option">
                            <input type="radio" name="service" value="Flex Printing">
                            <div class="service-card"><span class="svc-icon">🖼</span><span class="svc-name">Flex Printing</span></div>
                        </label>
                        <label class="service-option">
                            <input type="radio" name="service" value="Banner Printing">
                            <div class="service-card"><span class="svc-icon">📢</span><span class="svc-name">Banner Printing</span></div>
                        </label>
                        <label class="service-option">
                            <input type="radio" name="service" value="Visiting Cards">
                            <div class="service-card"><span class="svc-icon">💼</span><span class="svc-name">Visiting Cards</span></div>
                        </label>
                        <label class="service-option">
                            <input type="radio" name="service" value="Brochure / Flyer">
                            <div class="service-card"><span class="svc-icon">📄</span><span class="svc-name">Brochure / Flyer</span></div>
                        </label>
                        <label class="service-option">
                            <input type="radio" name="service" value="Sticker Printing">
                            <div class="service-card"><span class="svc-icon">🏷</span><span class="svc-name">Sticker Printing</span></div>
                        </label>
                        <label class="service-option" id="otherOption">
                            <input type="radio" name="service" value="other" id="otherRadio">
                            <div class="service-card"><span class="svc-icon">➕</span><span class="svc-name">Other</span></div>
                        </label>
                    </div>
                    <div class="other-input-wrap" id="otherInputWrap">
                        <input type="text" name="service_other" id="serviceOther" class="field-input"
                               placeholder="Please describe your service...">
                    </div>
                    <div class="field-hint">Can't find your service? Select "Other" and describe it.</div>
                </div>

                <div class="field-row-2">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label">🔢 Quantity <span class="field-req">*</span></div>
                        <input type="number" name="quantity" class="field-input"
                               placeholder="e.g. 500" min="1" required>
                        <div class="field-hint">Number of pieces / copies</div>
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label">💰 Budget / Est. Price (₹) <span class="field-req">*</span></div>
                        <div class="amount-wrap">
                            <span class="amount-prefix">₹</span>
                            <input type="number" name="total_price" class="field-input"
                                   placeholder="0.00" min="0" step="0.01" required>
                        </div>
                        <div class="field-hint">Your budget — sales will confirm final price</div>
                    </div>
                </div>

                <div class="field-row-2" style="margin-top:20px;">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label">📐 Size / Dimensions</div>
                        <input type="text" name="size" class="field-input"
                               placeholder="e.g. A4, 3×4 ft, 9×4 cm">
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label">📅 Expected Delivery</div>
                        <input type="date" name="delivery_date" class="field-date"
                               min="{{ now()->addDays(3)->format('Y-m-d') }}">
                        <div class="field-hint">Minimum 3 working days</div>
                    </div>
                </div>

                {{-- Special Notes --}}
                <div class="field-group" style="margin-top:20px;">
                    <div class="field-label">📝 Special Notes / Requirements</div>
                    <textarea name="notes" class="field-textarea"
                              placeholder="Describe any specific colours, design preferences, finishing, reference ideas..."></textarea>
                </div>

                <div class="field-group" style="margin-bottom:0;">
                    <div class="field-label">📎 Attach Reference File
                        <span style="font-size:10px;color:#b0b5c4;font-weight:400;text-transform:none;letter-spacing:0;">(Optional)</span>
                    </div>
                    <div class="file-upload-box" onclick="document.getElementById('reqFile').click();">
                        <div class="file-upload-icon">📁</div>
                        <div class="file-upload-label">
                            Click to upload or drag file here<br>
                            <span>JPG, PNG, PDF, AI, PSD — up to 10 MB</span>
                        </div>
                        <input type="file" id="reqFile" name="requirement_file"
                               class="file-input-hidden"
                               accept=".jpg,.jpeg,.png,.pdf,.ai,.psd">
                    </div>
                    <div id="fileName"></div>
                </div>

                <div class="form-divider"></div>

                <button type="submit" class="btn-submit">
                    🚀 Submit Order to Sales Team
                </button>

            </form>
        </div>
    </div>

</div>

<script>
document.getElementById('reqFile').addEventListener('change', function() {
    var fn = document.getElementById('fileName');
    fn.textContent = this.files[0] ? '📎 ' + this.files[0].name : '';
});

document.getElementById('otherRadio').addEventListener('change', function() {
    document.getElementById('otherInputWrap').classList.toggle('visible', this.checked);
    if (this.checked) document.getElementById('serviceOther').focus();
});

document.querySelectorAll('input[name="service"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        if (this.value !== 'other') {
            document.getElementById('otherInputWrap').classList.remove('visible');
        }
    });
});

document.querySelector('form').addEventListener('submit', function(e) {
    var otherRadio = document.getElementById('otherRadio');
    if (otherRadio.checked) {
        var otherText = document.getElementById('serviceOther').value.trim();
        if (otherText) {
            otherRadio.value = otherText;
        }
    }
});
</script>

@endsection