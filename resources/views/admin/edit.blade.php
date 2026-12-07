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
    max-width: 780px; margin-left: auto; margin-right: auto;
}
.page-title {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700;
    color: #1a1d23; letter-spacing: -0.3px;
    display: flex; align-items: center; gap: 10px;
}
.title-icon {
    width: 36px; height: 36px;
    background: linear-gradient(140deg, #2563eb, #1d4ed8);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; box-shadow: 0 4px 12px rgba(37,99,235,0.30);
}
.page-sub { font-size: 13px; color: #7c8394; margin-top: 4px; margin-left: 46px; }

.content-center {
    max-width: 780px;
    margin: 0 auto;
}

.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 16px; font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 600; color: #6b7280;
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 10px; text-decoration: none; transition: all 0.18s;
}
.btn-back:hover { background: #f9fafb; color: #374151; text-decoration: none; }

/* USER PREVIEW CARD */
.user-preview {
    display: flex; align-items: center; gap: 14px;
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 14px; padding: 16px 20px;
    margin-bottom: 20px; max-width: 640px;
    margin-left: auto; margin-right: auto;
    animation: fadeUp 0.5s ease 0.05s both;
}
.preview-avatar {
    width: 48px; height: 48px; border-radius: 12px;
    background: linear-gradient(140deg, #dbeafe, #bfdbfe);
    color: #1d4ed8; font-family: 'Syne', sans-serif;
    font-size: 20px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.preview-name { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700; color: #1a1d23; }
.preview-email { font-size: 12.5px; color: #7c8394; margin-top: 2px; }
.preview-role {
    margin-left: auto;
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 20px;
    font-size: 12px; font-weight: 700;
    background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;
}

/* FORM CARD */
.form-card {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; overflow: hidden;
    max-width: 640px;
    margin: 0 auto;
    animation: fadeUp 0.55s ease 0.1s both;
}
.form-card-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 24px; border-bottom: 1px solid #f0f2f5;
}
.fh-dot { width: 8px; height: 8px; border-radius: 50%; }
.fh-title { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 600; color: #1a1d23; }
.form-card-body { padding: 28px 24px; }

.field-group { margin-bottom: 22px; }
.field-label {
    display: flex; align-items: center; gap: 7px;
    font-size: 12.5px; font-weight: 600; color: #374151;
    margin-bottom: 7px;
}
.lbl-icon {
    width: 20px; height: 20px; border-radius: 5px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
}
.field-required { font-size: 11px; color: #ef4444; margin-left: 2px; }
.field-input, .field-select {
    width: 100%; padding: 10px 14px;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px;
    color: #1a1d23; background: #f9fafb;
    border: 1.5px solid #e5e7eb; border-radius: 10px;
    outline: none; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.field-input:focus, .field-select:focus {
    border-color: #2563eb; background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
}
.field-input::placeholder { color: #c4cad4; }

.form-divider { height: 1px; background: #f0f2f5; margin: 24px 0; }

.form-actions { display: flex; align-items: center; gap: 10px; justify-content: flex-end; }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 11px 22px; font-family: 'DM Sans', sans-serif;
    font-size: 13.5px; font-weight: 600; color: #fff;
    background: linear-gradient(140deg, #2563eb, #1d4ed8);
    border: none; border-radius: 10px; cursor: pointer;
    box-shadow: 0 4px 14px rgba(37,99,235,0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37,99,235,0.45); }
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

    <div class="topbar" style="margin-top: 5%;">
        <div>
            <div class="page-title">
                <div class="title-icon">✏️</div>
                Edit User
            </div>
            <div class="page-sub">Update user information and role</div>
        </div>
        <a href="{{ url('/admin/users') }}" class="btn-back">← Back</a>
    </div>

    {{-- User preview --}}
    <div class="user-preview">
        <div class="preview-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <div class="preview-name">{{ $user->name }}</div>
            <div class="preview-email">{{ $user->email }}</div>
        </div>
        <div class="preview-role">💼 {{ $user->role }}</div>
    </div>

    <div class="form-card">
        <div class="form-card-head">
            <span class="fh-dot" style="background:#2563eb;"></span>
            <span class="fh-title">Update User Information</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf

                {{-- Name --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#ecfdf5;color:#059669;">👤</span>
                        Full Name <span class="field-required">*</span>
                    </div>
                    <input type="text" name="name" class="field-input"
                           value="{{ $user->name }}" required>
                </div>

                {{-- Email --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#eff6ff;color:#2563eb;">✉</span>
                        Email Address <span class="field-required">*</span>
                    </div>
                    <input type="email" name="email" class="field-input"
                           value="{{ $user->email }}" required>
                </div>

                {{-- Role --}}
                <div class="field-group">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#fff7ed;color:#d97706;">💼</span>
                        Role <span class="field-required">*</span>
                    </div>
                    <input type="text" name="role" class="field-input"
                           value="{{ $user->role }}" required>
                </div>

                <div class="form-divider"></div>

                <div class="form-actions">
                    <a href="{{ url('/admin/users') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">✔ Update User</button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection