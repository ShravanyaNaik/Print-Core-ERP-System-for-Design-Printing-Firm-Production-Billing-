@extends('layouts.app')
@section('content')
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

.page-wrap{font-family:'DM Sans',sans-serif;padding:28px 28px 48px;min-height:100vh;background:#f4f5f7;color:#1a1d23;margin-left:-15px;margin-right:-15px;margin-top:-20px;width:calc(100% + 30px);}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;animation:fadeDown 0.5s ease both;max-width:660px;margin-left:auto;margin-right:auto;}
.page-title{font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:#1a1d23;display:flex;align-items:center;gap:10px;}
.title-icon{width:36px;height:36px;background:linear-gradient(140deg,#7c3aed,#6d28d9);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 4px 12px rgba(124,58,237,0.3);}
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

.field-input,.field-textarea{width:100%;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:13.5px;color:#1a1d23;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:10px;outline:none;transition:border-color 0.2s,box-shadow 0.2s,background 0.2s;}
.field-input:focus,.field-textarea:focus{border-color:#7c3aed;background:#fff;box-shadow:0 0 0 3px rgba(124,58,237,0.1);}
.field-input::placeholder,.field-textarea::placeholder{color:#c4cad4;}
.field-textarea{resize:vertical;min-height:90px;}

.form-divider{height:1px;background:#f0f2f5;margin:24px 0;}
.form-actions{display:flex;align-items:center;gap:10px;}

.btn-submit{display:inline-flex;align-items:center;gap:7px;padding:11px 22px;font-family:'DM Sans',sans-serif;font-size:13.5px;font-weight:600;color:#fff;background:linear-gradient(140deg,#7c3aed,#6d28d9);border:none;border-radius:10px;cursor:pointer;box-shadow:0 4px 14px rgba(124,58,237,0.35);transition:transform 0.2s,box-shadow 0.2s;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(124,58,237,0.45);}
.btn-cancel{display:inline-flex;align-items:center;gap:6px;padding:11px 18px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#6b7280;background:#fff;border:1px solid #e5e7eb;border-radius:10px;text-decoration:none;transition:all 0.18s;}
.btn-cancel:hover{background:#f9fafb;color:#374151;text-decoration:none;}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px);}to{opacity:1;transform:translateY(0);}}

</style>
<div class="page-wrap">
    <div class="topbar" style="margin-top: 5%;">
        <div>
            <div class="page-title"><div class="title-icon">🏭</div>Add Vendor</div>
            <div class="page-sub">Register a new vendor to your system</div>
        </div>
        <a href="/vendors/index" class="btn-back">← Back</a>
    </div>
    <div class="form-card">
        <div class="form-card-head">
            <span class="fh-dot" style="background:#7c3aed;"></span>
            <span class="fh-title">Vendor Information</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="/vendors/store">
                @csrf
                <div class="grid-2">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#f5f3ff;color:#7c3aed;">🏭</span>Vendor Name <span class="req">*</span></div>
                        <input type="text" name="name" class="field-input" placeholder="Company or vendor name" required>
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#ecfdf5;color:#059669;">👤</span>Contact Person <span class="req">*</span></div>
                        <input type="text" name="person_name" class="field-input" placeholder="Full name" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#eff6ff;color:#2563eb;">📞</span>Phone</div>
                        <input type="text" name="phone" class="field-input" placeholder="e.g. +91 98765 43210">
                    </div>
                    <div class="field-group" style="margin-bottom:0;">
                        <div class="field-label"><span class="lbl-icon" style="background:#fff7ed;color:#d97706;">✉</span>Email</div>
                        <input type="email" name="email" class="field-input" placeholder="vendor@example.com">
                    </div>
                </div>
                <div class="field-group">
                    <div class="field-label"><span class="lbl-icon" style="background:#f0fdf4;color:#15803d;">📍</span>Address</div>
                    <textarea name="address" class="field-textarea" placeholder="Full vendor address..."></textarea>
                </div>
                <div class="form-divider"></div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">💾 Save Vendor</button>
                    <a href="/vendors/index" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection