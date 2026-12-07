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

.topbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 28px; animation: fadeDown 0.5s ease both;
    max-width: 580px; margin-left: auto; margin-right: auto;
}
.page-title {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700;
    color: #1a1d23; display: flex; align-items: center; gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: linear-gradient(140deg, #f59e0b, #d97706);
    border-radius: 10px; display: flex; align-items: center;
    justify-content: center; font-size: 16px;
    box-shadow: 0 4px 12px rgba(245,158,11,0.30);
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

/* Invoice summary card */
.inv-card {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; padding: 20px 22px;
    max-width: 580px; margin: 0 auto 18px;
    display: flex; align-items: center; gap: 14px;
    animation: fadeUp 0.5s ease 0.05s both;
}
.inv-avatar {
    width: 48px; height: 48px; border-radius: 13px;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #d97706; font-size: 22px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; border: 1.5px solid #fcd34d;
}
.inv-id {
    font-family: 'Syne', sans-serif; font-size: 15px;
    font-weight: 700; color: #1a1d23;
}
.inv-meta { font-size: 12.5px; color: #7c8394; margin-top: 2px; }
.inv-amount {
    margin-left: auto;
    font-family: 'Syne', sans-serif; font-size: 18px;
    font-weight: 800; color: #1a1d23;
}
.inv-amount span { font-size: 12px; color: #9ca3af; font-weight: 400; }

/* Main share card */
.share-card {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; overflow: hidden;
    max-width: 580px; margin: 0 auto;
    animation: fadeUp 0.55s ease 0.1s both;
}
.share-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 24px; border-bottom: 1px solid #f0f2f5;
}
.fh-dot { width: 8px; height: 8px; border-radius: 50%; }
.fh-title {
    font-family: 'Syne', sans-serif; font-size: 14px;
    font-weight: 600; color: #1a1d23;
}
.share-card-body { padding: 28px 24px; }

/* Link copy box */
.link-label {
    font-size: 12px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.07em;
    margin-bottom: 8px;
}
.link-wrap {
    display: flex; align-items: center; gap: 0;
    background: #f9fafb; border: 1.5px solid #e5e7eb;
    border-radius: 11px; overflow: hidden;
    transition: border-color 0.2s, box-shadow 0.2s;
    margin-bottom: 24px;
}
.link-wrap:focus-within {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.10);
}
.link-icon {
    padding: 0 12px; font-size: 15px; color: #9ca3af;
    flex-shrink: 0;
}
.link-input {
    flex: 1; padding: 11px 0; font-family: 'DM Sans', sans-serif;
    font-size: 13px; color: #374151; background: transparent;
    border: none; outline: none; cursor: text;
}
.btn-copy {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 18px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 700;
    color: #fff; background: linear-gradient(140deg, #f59e0b, #d97706);
    border: none; cursor: pointer; flex-shrink: 0;
    transition: all 0.18s; white-space: nowrap;
}
.btn-copy:hover { background: linear-gradient(140deg, #fbbf24, #f59e0b); }
.btn-copy.copied {
    background: linear-gradient(140deg, #10b981, #059669);
}

/* Share via options */
.share-section-label {
    font-size: 12px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.07em;
    margin-bottom: 12px;
}
.share-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 10px; margin-bottom: 24px;
}
.share-btn {
    display: flex; flex-direction: column; align-items: center;
    gap: 7px; padding: 16px 10px;
    background: #f9fafb; border: 1.5px solid #e5e7eb;
    border-radius: 12px; cursor: pointer; text-decoration: none;
    transition: all 0.18s ease; color: #374151;
}
.share-btn:hover { transform: translateY(-2px); text-decoration: none; }
.share-btn .sb-icon { font-size: 24px; }
.share-btn .sb-label { font-size: 12px; font-weight: 600; color: #374151; }

.sb-whatsapp { border-color: #c8f7e4; }
.sb-whatsapp:hover { background: #ecfdf5; border-color: #6ee7b7; }
.sb-email    { border-color: #bfdbfe; }
.sb-email:hover    { background: #eff6ff; border-color: #60a5fa; }
.sb-sms      { border-color: #e9d5ff; }
.sb-sms:hover      { background: #faf5ff; border-color: #c084fc; }

/* Divider */
.or-divider {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 20px; color: #d1d5db; font-size: 12px;
}
.or-divider::before, .or-divider::after {
    content: ''; flex: 1; height: 1px; background: #f0f2f5;
}

/* QR-like hint */
.info-strip {
    display: flex; align-items: center; gap: 10px;
    background: #fffbeb; border: 1px solid #fde68a;
    border-radius: 10px; padding: 12px 14px;
    font-size: 12.5px; color: #92400e;
}
.info-strip-icon { font-size: 18px; flex-shrink: 0; }

@keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeDown { from { opacity:0; transform:translateY(-12px); } to { opacity:1; transform:translateY(0); } }
</style>

<div class="page-wrap">

    <div class="topbar">
        <div>
            <div class="page-title">
                <div class="title-icon">📤</div>
                Share Invoice
            </div>
            <div class="page-sub">Send or share this invoice with your customer</div>
        </div>
        <a href="{{ url('billing/'.$invoice->id) }}" class="btn-back">← Back</a>
    </div>

    <div class="inv-card">
        <div class="inv-avatar">🧾</div>
        <div>
            <div class="inv-id">INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</div>
            <div class="inv-meta">{{ $invoice->customer_name }}</div>
        </div>
        <div class="inv-amount">
            <span>₹</span>{{ number_format($invoice->final_amount ?? $invoice->total_amount, 2) }}
        </div>
    </div>

    <div class="share-card">
        <div class="share-card-head">
            <span class="fh-dot" style="background:#f59e0b;"></span>
            <span class="fh-title">Share Options</span>
        </div>
        <div class="share-card-body">

            <div class="share-section-label">Share via</div>
            <div class="share-grid">
                <a class="share-btn sb-whatsapp"
                   href="https://wa.me/?text={{ urlencode('Hi '.$invoice->customer_name.', please find your invoice here: '.url('/billing/show/'.$invoice->id)) }}"
                   target="_blank">
                    <span class="sb-icon">💬</span>
                    <span class="sb-label">WhatsApp</span>
                </a>
                <a class="share-btn sb-email"
                   href="mailto:?subject={{ urlencode('Invoice INV-'.str_pad($invoice->id,4,'0',STR_PAD_LEFT)) }}&body={{ urlencode('Hi '.$invoice->customer_name.','."\n\n".'Please find your invoice here: '.url('/billing/show/'.$invoice->id)) }}">
                    <span class="sb-icon">📧</span>
                    <span class="sb-label">Email</span>
                </a>
                <a class="share-btn sb-sms"
                   href="sms:?body={{ urlencode('Invoice from us: '.url('/billing/show/'.$invoice->id)) }}">
                    <span class="sb-icon">💬</span>
                    <span class="sb-label">SMS</span>
                </a>
            </div>

            <div class="or-divider">or copy the link</div>

            <div class="link-label">Invoice Link</div>
            <div class="link-wrap">
                <span class="link-icon">🔗</span>
                <input type="text"
                       class="link-input"
                       id="invoiceLink"
                       value="{{ url('/billing/show/'.$invoice->id) }}"
                       readonly>
                <button class="btn-copy" id="copyBtn" onclick="copyLink()">
                    📋 Copy
                </button>
            </div>

            <div class="info-strip">
                <span class="info-strip-icon">💡</span>
                <span>Anyone with this link can view the invoice. Share it only with your customer.</span>
            </div>

        </div>
    </div>

</div>

<script>
function copyLink() {
    const input = document.getElementById('invoiceLink');
    const btn   = document.getElementById('copyBtn');

    input.select();
    input.setSelectionRange(0, 99999);

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(function() {
            showCopied(btn);
        });
    } else {
        document.execCommand('copy');
        showCopied(btn);
    }
}

function showCopied(btn) {
    btn.innerHTML  = '✅ Copied!';
    btn.classList.add('copied');
    setTimeout(function() {
        btn.innerHTML  = '📋 Copy';
        btn.classList.remove('copied');
    }, 2500);
}
</script>

@endsection