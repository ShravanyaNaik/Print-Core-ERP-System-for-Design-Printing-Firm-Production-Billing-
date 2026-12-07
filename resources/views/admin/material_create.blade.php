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
    background: linear-gradient(140deg, #10b981, #059669);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; box-shadow: 0 4px 12px rgba(16,185,129,0.30);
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

/* FORM CARD */
.form-card {
    background: #fff; border: 1px solid #e9ebef;
    border-radius: 16px; overflow: hidden;
    max-width: 780px;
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

/* GRID ROWS */
.field-row { display: grid; gap: 18px; margin-bottom: 22px; }
.field-row-2 { grid-template-columns: 1fr 1fr; }
.field-row-3 { grid-template-columns: 1fr 1fr 1fr; }

.field-group { display: flex; flex-direction: column; }
.field-label {
    display: flex; align-items: center; gap: 7px;
    font-size: 12.5px; font-weight: 600; color: #374151;
    margin-bottom: 7px;
}
.lbl-icon {
    width: 20px; height: 20px; border-radius: 5px;
    display: flex; align-items: center; justify-content: center; font-size: 11px;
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
    border-color: #10b981; background: #fff;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.10);
}
.field-input::placeholder { color: #c4cad4; }
.field-select { cursor: pointer; }
.field-hint { font-size: 11.5px; color: #9ca3af; margin-top: 5px; }

/* Category cards */
.category-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
.cat-option { position: relative; }
.cat-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.cat-card {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 4px; padding: 12px 8px;
    background: #f9fafb; border: 1.5px solid #e5e7eb;
    border-radius: 10px; cursor: pointer; text-align: center;
    transition: all 0.18s ease;
}
.cat-card:hover { background: #f0fdf9; border-color: #6ee7b7; }
.cat-option input:checked + .cat-card {
    background: #ecfdf5; border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.12);
}
.cat-card .cat-icon { font-size: 20px; }
.cat-card .cat-label { font-size: 11.5px; font-weight: 600; color: #374151; }
.cat-option input:checked + .cat-card .cat-label { color: #059669; }

.form-divider { height: 1px; background: #f0f2f5; margin: 8px 0 24px; }

.form-actions { display: flex; align-items: center; gap: 10px; }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 11px 22px; font-family: 'DM Sans', sans-serif;
    font-size: 13.5px; font-weight: 600; color: #fff;
    background: linear-gradient(140deg, #10b981, #059669);
    border: none; border-radius: 10px; cursor: pointer;
    box-shadow: 0 4px 14px rgba(16,185,129,0.35);
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.45); }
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

    <div class="topbar" style="margin-top:5%;">
        <div>
            <div class="page-title">
                <div class="title-icon">➕</div>
                Add Material
            </div>
            <div class="page-sub">Register a new material to your stock inventory</div>
        </div>
        <a href="/admin/materials" class="btn-back">← Back</a>
    </div>

    <div class="form-card">
        <div class="form-card-head">
            <span class="fh-dot" style="background:#10b981;"></span>
            <span class="fh-title">New Material</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="/materials/store">
                @csrf

                {{-- Row 1: Name + Category --}}
                <div class="field-row field-row-2">
                    <div class="field-group">
                        <div class="field-label">
                            <span class="lbl-icon" style="background:#ecfdf5;color:#059669;">📦</span>
                            Material Name <span class="field-required">*</span>
                        </div>
                        <input type="text" name="name" class="field-input"
                               placeholder="e.g. A4 Paper" required>
                    </div>
                    <div class="field-group">
                        <div class="field-label">
                            <span class="lbl-icon" style="background:#fff7ed;color:#d97706;">🏷</span>
                            Unit <span class="field-required">*</span>
                        </div>
                        <input type="text" name="unit" class="field-input"
                               placeholder="e.g. kg / sheets / rolls" required>
                    </div>
                </div>

                {{-- Category cards --}}
                <div class="field-group" style="margin-bottom:22px;">
                    <div class="field-label">
                        <span class="lbl-icon" style="background:#eff6ff;color:#2563eb;">🗂</span>
                        Category <span class="field-required">*</span>
                    </div>
                    <div class="category-grid">
                        <label class="cat-option">
                            <input type="radio" name="category" value="Paper" required>
                            <div class="cat-card"><span class="cat-icon">📄</span><span class="cat-label">Paper</span></div>
                        </label>
                        <label class="cat-option">
                            <input type="radio" name="category" value="Ink">
                            <div class="cat-card"><span class="cat-icon">🖋</span><span class="cat-label">Ink</span></div>
                        </label>
                        <label class="cat-option">
                            <input type="radio" name="category" value="Plate">
                            <div class="cat-card"><span class="cat-icon">🔲</span><span class="cat-label">Plate</span></div>
                        </label>
                        <label class="cat-option">
                            <input type="radio" name="category" value="Flex">
                            <div class="cat-card"><span class="cat-icon">🧾</span><span class="cat-label">Flex</span></div>
                        </label>
                    </div>
                </div>

                {{-- Row 3: Stock fields --}}
                <div class="field-row field-row-2">
                    <div class="field-group">
                        <div class="field-label">
                            <span class="lbl-icon" style="background:#eff6ff;color:#2563eb;">📊</span>
                            Current Stock <span class="field-required">*</span>
                        </div>
                        <input type="number" name="current_stock" class="field-input"
                               placeholder="0" min="0" required>
                        <div class="field-hint">Current quantity in stock</div>
                    </div>
                    <div class="field-group">
                        <div class="field-label">
                            <span class="lbl-icon" style="background:#fff1f2;color:#be123c;">⚠</span>
                            Minimum Stock <span class="field-required">*</span>
                        </div>
                        <input type="number" name="minimum_stock" class="field-input"
                               placeholder="0" min="0" required>
                        <div class="field-hint">Alert triggers below this level</div>
                    </div>
                </div>

                <div class="form-divider"></div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">💾 Save Material</button>
                    <a href="/materials" class="btn-cancel">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection