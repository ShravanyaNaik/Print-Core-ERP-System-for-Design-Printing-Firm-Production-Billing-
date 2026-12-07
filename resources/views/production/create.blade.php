@extends('layouts.app')

@section('content')

<style>
.so-wrap {
    font-family: 'DM Sans', sans-serif;
    padding: 28px;
    min-height: 100vh;
    background: #f4f5f7;
    margin-left: -15px;
    margin-right: -15px;
}

/* ── TOPBAR ── */
.so-topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 24px;
    margin-top: 5%;
}
.so-title {
    font-size: 22px;
    font-weight: 700;
}
.so-sub {
    font-size: 13px;
    color: #7c8394;
}

.so-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e9ebef;
    overflow: hidden;
}

.so-card-head {
    padding: 14px 18px;
    border-bottom: 1px solid #f0f2f5;
    font-weight: 600;
}

.so-form {
    padding: 18px;
}

.so-form-group {
    margin-bottom: 16px;
}

.so-form-group label {
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
}

.so-input {
    width: 100%;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 13px;
    outline: none;
}
.so-input:focus {
    border-color: #2563eb;
}

.so-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 10px;
}

.so-cancel {
    background: #f4f5f7;
    color: #374151;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 8px 14px;
    font-size: 13px;
    text-decoration: none;
}
.so-cancel:hover {
    background: #e9ebef;
    text-decoration: none;
}

.so-submit {
    background: linear-gradient(140deg, #10b981, #059669);
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 8px 16px;
    font-size: 13px;
    cursor: pointer;
    transition: 0.2s;
}
.so-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(16,185,129,0.3);
}
</style>

<div class="so-wrap">

    <div class="so-topbar" style="margin-top:1%;">
        <div>
            <div class="so-title">Create Production Job</div>
            <div class="so-sub">Add new production job details</div>
        </div>
    </div>

    <div class="so-card">

        <div class="so-card-head">
            Production Job Details
        </div>

        <form method="POST" action="/production/store" class="so-form">
            @csrf

            <div class="so-form-group">
                <label>Order ID</label>
                <input type="text" name="order_id"
                       class="so-input"
                       placeholder="Enter Order ID">
            </div>

            <div class="so-form-group">
                <label>Design ID</label>
                <input type="text" name="design_id"
                       class="so-input"
                       placeholder="Enter Design ID">
            </div>

            <div class="so-form-group">
                <label>Print Type</label>
                <select name="print_type" class="so-input">
                    <option value="">Select Print Type</option>
                    <option>Offset</option>
                    <option>Digital</option>
                    <option>Flex</option>
                </select>
            </div>

            <div class="so-actions">
                <a href="{{ url('/production') }}" class="so-cancel">
                    Cancel
                </a>

                <button class="so-submit">
                    Create Job
                </button>
            </div>

        </form>

    </div>

</div>

@endsection