<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Printing ERP</title>

    <link rel="stylesheet" href="{{ asset('bootstrap-3.4.1-dist/css/bootstrap.min.css') }}">

    <style>

    
    *, *::before, *::after { box-sizing: border-box; }
    html, body {
        height: 100%;
        margin: 0;
        padding: 0 !important;   
        overflow-x: hidden;
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    .sidebar-logo{
    padding: 14px 10px;
    text-align: center;
    border-bottom: 1px solid #374151;
    margin: 0;
    background: transparent;
}

.sidebar-logo img{
    width: 160px;
    max-width: 100%;
    height: auto;
    object-fit: contain;
    transition: 0.3s ease;
}

.sidebar-logo img:hover{
    transform: scale(1.03);
}
    :root {
        --sidebar-w:     230px;
        --hdr-h:         54px;     
        --hdr-bg:        #ffffff;
        --hdr-border:    #e5e7eb;
        --hdr-shadow:    0 1px 3px rgba(0,0,0,0.07), 0 1px 0 rgba(0,0,0,0.04);

        --ink:           #18181b;
        --ink2:          #52525b;
        --ink3:          #a1a1aa;
        --surface:       #ffffff;
        --surface2:      #f4f5f7;
        --surface3:      #f9fafb;
        --border:        #e5e7eb;

        --indigo:        #4f46e5;
        --indigo-lt:     #eef2ff;
        --green:         #059669;
        --red:           #dc2626;
        --red-lt:        #fef2f2;
        --notif-dot:     #ef4444;

        --radius-sm:     8px;
        --radius-md:     12px;
        --radius-lg:     16px;
        --ease:          0.18s cubic-bezier(0.4,0,0.2,1);
    }

    [data-theme="dark"] {
        --hdr-bg:        #1c1c1e;
        --hdr-border:    rgba(255,255,255,0.08);
        --hdr-shadow:    0 1px 0 rgba(255,255,255,0.04), 0 2px 12px rgba(0,0,0,0.4);

        --ink:           #f4f4f5;
        --ink2:          #a1a1aa;
        --ink3:          #52525b;
        --surface:       #2c2c2e;
        --surface2:      #1c1c1e;
        --surface3:      #3a3a3c;
        --border:        rgba(255,255,255,0.10);
    }

    
    .sidebar {
        width: var(--sidebar-w);
        height: 100vh;
        position: fixed;
        top: 0; left: 0;
        background: linear-gradient(180deg, #1f2937, #111827);
        color: white;
        overflow-y: auto;
        z-index: 1040;
    }
    .sidebar h3 {
        padding: 18px; text-align: center;
        border-bottom: 1px solid #374151;
        font-weight: bold; margin: 0;
    }
    .sidebar h4 {
        padding: 15px 18px; border-bottom: 1px solid #374151;
        font-weight: bold; margin: 0;
    }
    .sidebar a {
        display: block; padding: 12px 18px;
        color: #d1d5db; text-decoration: none; transition: 0.25s;
    }
    .sidebar a:hover { background: #2563eb; color: white; padding-left: 25px; }
    .sidebar a:focus, .sidebar a:active { outline: none; background: none !important; color: #d1d5db !important; }
    .section-title { padding: 10px 18px; font-size: 11px; color: #9ca3af; text-transform: uppercase; }
    .sidebar ul { list-style: none; padding: 0; margin: 0; }
    .sidebar li { margin: 0; }

    
    .erp-topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-w);                          
        width: calc(100% - var(--sidebar-w));            
        height: var(--hdr-h);
        z-index: 1045;

        background: var(--hdr-bg);
        border-bottom: 1px solid var(--hdr-border);
        box-shadow: var(--hdr-shadow);

        display: flex;
        align-items: center;
        padding: 0 18px 0 20px;
        gap: 10px;

        transition: background var(--ease), border-color var(--ease);
    }

    .tb-breadcrumb {
        display: flex; align-items: center; gap: 6px;
        flex: 1; min-width: 0;
    }
    .bc-home {
        display: flex; align-items: center; gap: 5px;
        font-size: 13px; font-weight: 600; color: var(--ink2);
        text-decoration: none;
        padding: 4px 10px; border-radius: var(--radius-sm);
        transition: background var(--ease), color var(--ease);
        white-space: nowrap;
    }
    .bc-home:hover { background: var(--indigo-lt); color: var(--indigo); text-decoration: none; }
    .bc-home svg { width: 14px; height: 14px; flex-shrink: 0; }
    .bc-sep { font-size: 12px; color: var(--ink3); }
    .bc-current {
        font-size: 13px; font-weight: 700; color: var(--ink);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    .tb-actions {
        display: flex; align-items: center; gap: 5px;
        flex-shrink: 0;
    }
    .tb-divider {
        width: 1px; height: 20px;
        background: var(--border); margin: 0 3px; flex-shrink: 0;
    }

    .tb-welcome {
        display: flex; align-items: center; gap: 6px;
        padding: 4px 12px 4px 8px;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 40px;
        font-size: 12.5px; font-weight: 600; color: var(--ink2);
        white-space: nowrap;
        transition: background var(--ease), border-color var(--ease);
    }
    .wc-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: var(--green);
        box-shadow: 0 0 0 2px rgba(5,150,105,0.22);
        animation: blink 2.5s ease infinite;
        flex-shrink: 0;
    }

    .tb-icon-btn {
        position: relative;
        width: 34px; height: 34px;
        border-radius: var(--radius-sm);
        border: none; background: transparent; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: var(--ink2);
        transition: background var(--ease), color var(--ease), transform 0.12s;
        outline: none; flex-shrink: 0;
    }
    .tb-icon-btn:hover { background: var(--surface2); color: var(--ink); transform: translateY(-1px); }
    .tb-icon-btn:active { transform: scale(0.94); }
    .tb-icon-btn svg { width: 17px; height: 17px; }

    .notif-count {
        position: absolute; top: 2px; right: 1px;
        min-width: 15px; height: 15px; border-radius: 20px;
        background: var(--notif-dot); color: #fff;
        font-size: 8.5px; font-weight: 700; line-height: 15px;
        padding: 0 3px; text-align: center;
        border: 1.5px solid var(--hdr-bg);
        transition: border-color var(--ease);
    }

    .icon-moon { display: none; }
    [data-theme="dark"] .icon-sun  { display: none; }
    [data-theme="dark"] .icon-moon { display: flex; }

    .tb-profile-wrap { position: relative; }
    .tb-profile-btn {
        display: flex; align-items: center; gap: 7px;
        padding: 3px 9px 3px 3px;
        background: transparent;
        border: 1.5px solid var(--border);
        border-radius: 40px;
        cursor: pointer; outline: none;
        transition: border-color var(--ease), background var(--ease), transform 0.12s;
    }
    .tb-profile-btn:hover { border-color: var(--indigo); background: var(--indigo-lt); transform: translateY(-1px); }
    .tb-profile-btn:active { transform: scale(0.97); }

    .tb-avatar {
        width: 26px; height: 26px; border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5, #818cf8);
        color: #fff; font-size: 11px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(79,70,229,0.28);
    }
    .tb-profile-name {
        font-size: 12.5px; font-weight: 700; color: var(--ink);
        max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .tb-chevron {
        width: 13px; height: 13px; color: var(--ink3);
        transition: transform var(--ease); flex-shrink: 0;
    }
    .tb-profile-btn.open .tb-chevron { transform: rotate(180deg); }

    
    .tb-dropdown {
        position: absolute; top: calc(100% + 7px); right: 0;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: 0 8px 30px rgba(0,0,0,0.11), 0 2px 8px rgba(0,0,0,0.06);
        overflow: hidden;
        opacity: 0; pointer-events: none;
        transform: translateY(-6px) scale(0.97);
        transition: opacity var(--ease), transform var(--ease);
        z-index: 9999;
    }
    .tb-dropdown.open {
        opacity: 1; pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    .tb-notif-panel { width: 310px; }
    .tb-notif-wrap  { position: relative; }

    .np-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 13px 15px 11px; border-bottom: 1px solid var(--border);
    }
    .np-title { font-size: 13px; font-weight: 700; color: var(--ink); }
    .np-mark-all {
        font-size: 11px; font-weight: 600; color: var(--indigo);
        background: none; border: none; cursor: pointer; padding: 0;
    }
    .np-mark-all:hover { opacity: 0.7; }

    .np-list { max-height: 300px; overflow-y: auto; }
    .np-list::-webkit-scrollbar { width: 3px; }
    .np-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

    .np-item {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 11px 15px; border-bottom: 1px solid var(--border);
        cursor: pointer; transition: background var(--ease);
    }
    .np-item:last-child { border-bottom: none; }
    .np-item:hover      { background: var(--surface2); }
    .np-item.unread     { background: var(--indigo-lt); }
    .np-item.unread:hover { background: #e0e7ff; }

    .np-icon { width: 32px; height: 32px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
    .np-body { flex: 1; min-width: 0; }
    .np-msg  { font-size: 12px; font-weight: 500; color: var(--ink); line-height: 1.4; }
    .np-msg strong { font-weight: 700; }
    .np-time { font-size: 10.5px; color: var(--ink3); margin-top: 2px; }
    .np-dot  { width: 6px; height: 6px; border-radius: 50%; background: var(--indigo); flex-shrink: 0; margin-top: 5px; }

    .np-footer { padding: 9px 15px; border-top: 1px solid var(--border); text-align: center; }
    .np-view-all { font-size: 12px; font-weight: 700; color: var(--indigo); text-decoration: none; }
    .np-view-all:hover { opacity: 0.75; text-decoration: none; }

    .tb-profile-dropdown { width: 230px; }

    .pd-head {
        display: flex; align-items: center; gap: 11px;
        padding: 14px 14px 12px;
        border-bottom: 1px solid var(--border);
        background: var(--surface3);
    }
    .pd-avatar-lg {
        width: 40px; height: 40px; border-radius: 11px;
        background: linear-gradient(135deg, #4f46e5, #818cf8);
        color: #fff; font-size: 16px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; box-shadow: 0 4px 10px rgba(79,70,229,0.28);
    }
    .pd-name  { font-size: 13px; font-weight: 700; color: var(--ink); }
    .pd-email { font-size: 11px; color: var(--ink3); margin-top: 1px; }
    .pd-role  {
        display: inline-flex; align-items: center; gap: 3px;
        margin-top: 4px; padding: 2px 7px;
        background: var(--indigo-lt); color: var(--indigo);
        border-radius: 20px; font-size: 10px; font-weight: 700;
        border: 1px solid rgba(79,70,229,0.14);
    }
    .pd-menu { padding: 5px 0; }
    .pd-item {
        display: flex; align-items: center; gap: 9px;
        padding: 8px 14px;
        font-size: 12.5px; font-weight: 500; color: var(--ink2);
        text-decoration: none; cursor: pointer;
        transition: background var(--ease), color var(--ease), padding-left var(--ease);
        border: none; background: none; width: 100%; text-align: left;
    }
    .pd-item svg { width: 14px; height: 14px; color: var(--ink3); flex-shrink: 0; transition: color var(--ease); }
    .pd-item:hover { background: var(--surface2); color: var(--indigo); padding-left: 18px; text-decoration: none; }
    .pd-item:hover svg { color: var(--indigo); }
    .pd-divider { height: 1px; background: var(--border); margin: 3px 0; }
    .pd-logout {
        display: flex; align-items: center; gap: 9px;
        padding: 8px 14px;
        font-size: 12.5px; font-weight: 600; color: var(--red);
        text-decoration: none; cursor: pointer;
        transition: background var(--ease), padding-left var(--ease);
        border: none; background: none; width: 100%; text-align: left;
    }
    .pd-logout svg { width: 14px; height: 14px; flex-shrink: 0; }
    .pd-logout:hover { background: var(--red-lt); padding-left: 18px; text-decoration: none; }

   
    .content {
        margin-left: var(--sidebar-w);
        padding-top: var(--hdr-h);          
        min-height: 100vh;
        background: white;
        overflow-y: auto;
    }

   
    [data-theme="dark"] .content {
        background: #111113 !important;
        color: var(--ink);
    }
    [data-theme="dark"] .dash-wrap,
    [data-theme="dark"] .so-wrap,
    [data-theme="dark"] .page-wrap,
    [data-theme="dark"] .exp-wrap,
    [data-theme="dark"] .recon-wrap,
    [data-theme="dark"] .cust-wrap,
    [data-theme="dark"] .po-wrap {
        background: transparent !important;
        color: var(--ink) !important;
    }
    [data-theme="dark"] .panel,
    [data-theme="dark"] .so-card,
    [data-theme="dark"] .main-panel,
    [data-theme="dark"] .chart-card,
    [data-theme="dark"] .filter-panel {
        background: var(--surface) !important;
        border-color: var(--border) !important;
        color: var(--ink) !important;
    }
    [data-theme="dark"] .stat-card { border-color: var(--border) !important; }
    [data-theme="dark"] .orders-table td,
    [data-theme="dark"] .design-table td,
    [data-theme="dark"] .stock-table td { color: var(--ink2) !important; background: transparent !important; }
    [data-theme="dark"] .orders-table th,
    [data-theme="dark"] .design-table th,
    [data-theme="dark"] .stock-table th { background: var(--surface3) !important; }

   
    @keyframes blink {
        0%,100%{ opacity:1; transform:scale(1); }
        50%     { opacity:0.55; transform:scale(1.18); }
    }

    
    @media(max-width:700px) {
        .tb-welcome       { display: none; }
        .tb-profile-name  { display: none; }
        .tb-profile-btn   { padding: 3px; }
        .tb-notif-panel   { width: 280px; right: -30px; }
        .tb-profile-dropdown { right: -8px; width: 210px; }
    }

    /* Footer */
.erp-footer{
    width: 100%;
    background: var(--hdr-bg);
    border-top: 1px solid var(--border);
    padding: 14px 24px;
    margin-top: 20px;
}

.footer-content{
    font-size: 14px;
    text-align: center;
    font-weight: 500;
    color: var(--ink2);
}

[data-theme="dark"] .erp-footer{
    background: #1c1c1e;
    border-top: 1px solid rgba(255,255,255,0.08);
}
    </style>
</head>

<body>

@php
$notifications = auth()->check()
    ? auth()->user()->notifications
    : collect();

@endphp

<div class="sidebar">
    <h3>PrintCore ERP</h3>

    @if(session('role') == 'admin')
    <h4>Admin Panel</h4>
    <li><a href="/admin/dashboard"><span class="glyphicon glyphicon-dashboard"></span> Dashboard</a></li>
    <li><a href="/admin/users"><span class="glyphicon glyphicon-user"></span> Users</a></li>
    <li><a href="/admin/services"><span class="glyphicon glyphicon-briefcase"></span> Services</a></li>
    <li><a href="/admin/materials"><span class="glyphicon glyphicon-folder-open"></span> Materials</a></li>
    <li><a href="/admin/tax"><span class="glyphicon glyphicon-usd"></span> Tax Settings</a></li>
    <li><a href="/admin/audit"><span class="glyphicon glyphicon-list-alt"></span> Audit Logs</a></li>
    <li><a href="/admin/reports"><span class="glyphicon glyphicon-stats"></span> Reports</a></li>
    @endif

    <hr>

    @if(session('role') == 'admin' || session('role') == 'sales')
    <a href="#salesMenu" data-toggle="collapse">
        <span class="glyphicon glyphicon-shopping-cart"></span> Sales Orders
    </a>
    <div class="collapse" id="salesMenu" style="padding-left:15px;">
        <a href="/sales/dashboard"><span class="glyphicon glyphicon-dashboard"></span> Dashboard</a>
        <a href="/sales/orders"><span class="glyphicon glyphicon-shopping-cart"></span> Sales Order</a>
    </div>
    @endif

    @if(session('role') == 'admin' || session('role') == 'designer')
    <a href="#designMenu" data-toggle="collapse">
        <span class="glyphicon glyphicon-pencil"></span> Design Orders
    </a>
    <div class="collapse" id="designMenu" style="padding-left:15px;">
        <a href="/design/dashboard"><span class="glyphicon glyphicon-dashboard"></span> Dashboard</a>
        <a href="/design/index"><span class="glyphicon glyphicon-pencil"></span> Design Order</a>
    </div>
    @endif

    @if(session('role') == 'admin' || session('role') == 'production')
    <a href="#productionMenu" data-toggle="collapse">
        <span class="glyphicon glyphicon-print"></span> Production Jobs
    </a>
    <div class="collapse" id="productionMenu" style="padding-left:15px;">
        <a href="/production/dashboard"><span class="glyphicon glyphicon-dashboard"></span> Dashboard</a>
        <a href="/production/index"><span class="glyphicon glyphicon-print"></span> Production Jobs</a>
        <a href="/production/job-status"><span class="glyphicon glyphicon-tasks"></span> Job Status</a>

    </div>
    @endif

    @if(session('role') == 'admin' || session('role') == 'production')
    <a href="#inventoryMenu" data-toggle="collapse">
        <span class="glyphicon glyphicon-th-list"></span> Inventory Module
    </a>
    @endif

    <div class="collapse" id="inventoryMenu">
        <a href="/inventory/items"            style="padding-left:30px;"><span class="glyphicon glyphicon-list-alt"></span> Inventory Items</a>
        <a href="/inventory/create"           style="padding-left:30px;"><span class="glyphicon glyphicon-plus"></span> Add Inventory</a>
        <a href="/inventory/purchase/create"  style="padding-left:30px;"><span class="glyphicon glyphicon-download-alt"></span> Purchase (Stock IN)</a>
        <a href="/inventory/stockout"         style="padding-left:30px;"><span class="glyphicon glyphicon-upload"></span> Stock OUT</a>
        <a href="/vendors/index"              style="padding-left:30px;"><span class="glyphicon glyphicon-user"></span> Vendors</a>
        <a href="/inventory/payments"         style="padding-left:30px;"><span class="glyphicon glyphicon-credit-card"></span> Vendor Payments</a>
        <a href="/inventory/reports"          style="padding-left:30px;"><span class="glyphicon glyphicon-stats"></span> Reports</a>
    </div>

    <a href="#billingMenu" data-toggle="collapse">
        <span class="glyphicon glyphicon-credit-card"></span> Billing
    </a>
    <div class="collapse" id="billingMenu" style="padding-left:15px;">
        <a href="/billing"><span class="glyphicon glyphicon-file"></span> All Invoices</a>
        <a href="/billing/create"><span class="glyphicon glyphicon-file"></span> New Invoice</a>
    </div>

    <li>
        <a href="#accountantMenu" data-toggle="collapse">
            <span class="glyphicon glyphicon-education"></span> Accountant <span class="caret"></span>
        </a>
        <ul id="accountantMenu" class="collapse">
            <li><a href="/accountant/dashboard"><span class="glyphicon glyphicon-dashboard"></span> Dashboard</a></li>
            <li><a href="/accountant/reconciliation"><span class="glyphicon glyphicon-transfer"></span> Reconciliation</a></li>
            <li><a href="/accountant/expenses"><span class="glyphicon glyphicon-usd"></span> Expenses</a></li>
            <li><a href="/accountant/reports"><span class="glyphicon glyphicon-stats"></span> Reports</a></li>
        </ul>
    </li>

    @if(session('role') == 'admin' || session('role') == 'customer')
    <li>
        <a href="#customerMenu" data-toggle="collapse">
            <span class="glyphicon glyphicon-education"></span> Customer <span class="caret"></span>
        </a>
        <ul id="customerMenu" class="collapse">
            <li><a href="/customer/dashboard"><span class="glyphicon glyphicon-home"></span> Dashboard</a></li>
            <li><a href="/customer/place-order"><span class="glyphicon glyphicon-plus"></span> Place Order</a></li>
            <li><a href="/customer/job-status"><span class="glyphicon glyphicon-tasks"></span> Job Status</a></li>
            <li><a href="/customer/payment-history"><span class="glyphicon glyphicon-credit-card"></span> Payment History</a></li>
            <li><a href="/customer/design-approval"><span class="glyphicon glyphicon-ok-circle"></span> Design Approval</a></li>
            <li><a href="/customer/invoice/1"><span class="glyphicon glyphicon-download-alt"></span> Download Invoice</a></li>
        </ul>
    </li>
    @endif

    <hr>
    <li><a href="/logout"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
</div>


<header class="erp-topbar" id="erpTopbar">

    <div class="tb-breadcrumb">
        <a href="/admin/dashboard" class="bc-home">
            <svg viewBox="0 0 20 20" fill="currentColor"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h3a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h3a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
            Dashboard
        </a>
        <span class="bc-sep">/</span>
        <span class="bc-current" id="bcCurrent">Overview</span>
    </div>

    <div class="tb-actions">

        <div class="tb-welcome">
            <span class="wc-dot"></span>
            Welcome,&nbsp;<strong style="color:var(--ink);">{{ session('user') ?? 'Admin' }}</strong>
        </div>

        <div class="tb-divider"></div>

        <button class="tb-icon-btn" id="darkModeToggle" title="Toggle dark mode">
            
            
        </button>

@php

use Illuminate\Support\Facades\DB;

$notifications = DB::table('notifications')
    ->latest()
    ->take(10)
    ->get();

$unreadCount = DB::table('notifications')
    ->whereNull('read_at')
    ->count();

@endphp

<div class="tb-notif-wrap">

    <button class="tb-icon-btn" id="notifToggle" title="Notifications">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">

            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>

        </svg>

        @if($unreadCount > 0)
            <span class="notif-count" id="notifBadge">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif

    </button>

<div class="tb-dropdown tb-notif-panel" id="notifPanel">

    <div class="np-header">

        <span class="np-title">Notifications</span>

        <button class="np-mark-all" onclick="markAllRead()">
            Mark all read
        </button>

    </div>

    <div class="np-list">

        @if(isset($notifications) && $notifications->count() > 0)

            @foreach($notifications->take(8) as $notif)

                @php

                    $data = json_decode($notif->data, true);

                    $type = $data['type'] ?? 'general';

                    $icons = [

                        'order'      => '📦',
                        'confirmed'  => '✅',
                        'design'     => '🎨',
                        'approved'   => '👍',
                        'production' => '🏭',
                        'completed'  => '✔️',
                        'warning'    => '⚠️',
                        'payment'    => '💰',

                    ];

                    $bgColors = [

                        'order'      => '#dbeafe',
                        'confirmed'  => '#dcfce7',
                        'design'     => '#ede9fe',
                        'approved'   => '#f0fdf4',
                        'production' => '#fff7ed',
                        'completed'  => '#ecfccb',
                        'warning'    => '#fef2f2',
                        'payment'    => '#fefce8',

                    ];

                @endphp

                <div class="np-item {{ !$notif->read_at ? 'unread' : '' }}">

                    <div class="np-icon"
                         style="background: {{ $bgColors[$type] ?? '#f3f4f6' }};">

                        {{ $icons[$type] ?? '🔔' }}

                    </div>

                    <div class="np-body">

                        <div class="np-msg">

                            <strong>
                                {{ $data['title'] ?? 'Notification' }}
                            </strong>

                            <br>

                            {{ $data['message'] ?? 'New notification' }}

                        </div>

                        <div class="np-time">

                            {{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}

                        </div>

                    </div>

                    @if(!$notif->read_at)
                        <div class="np-dot"></div>
                    @endif

                </div>

            @endforeach

        @else

            <div class="np-item">

                <div class="np-body">

                    <div class="np-msg">
                        No notifications yet
                    </div>

                </div>

            </div>

        @endif

    </div>

        <div class="np-footer">
            <a href="/admin/notifications" class="np-view-all">
                View all notifications →
            </a>
        </div>

    </div>

</div>

        <div class="tb-divider"></div>

        
<div class="tb-profile-wrap">
    <button class="tb-profile-btn" id="profileToggle">

        <div class="tb-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? session('name') ?? session('user') ?? 'A', 0, 1)) }}
        </div>

        <span class="tb-profile-name">
            {{ Auth::user()->name ?? session('name') ?? session('user') ?? 'Admin' }}
        </span>

        <svg class="tb-chevron" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
        </svg>

    </button>

    <div class="tb-dropdown tb-profile-dropdown" id="profileDropdown">

        <div class="pd-head">

            <div class="pd-avatar-lg">
                {{ strtoupper(substr(Auth::user()->name ?? session('name') ?? session('user') ?? 'A', 0, 1)) }}
            </div>

            <div>

                <div class="pd-name">
                    {{ Auth::user()->name ?? session('name') ?? session('user') ?? 'Admin' }}
                </div>

                <div class="pd-email">
                    {{ Auth::user()->email ?? session('email') ?? 'admin@gmail.com' }}
                </div>

                <div class="pd-role">
                    <svg style="width:8px;height:8px;" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>

                    {{ ucfirst(Auth::user()->role ?? session('role') ?? 'Admin') }}

                </div>

            </div>

            </div>
                <div class="pd-menu">
                    <a href="/profile" class="pd-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        My Profile
                    </a>
                    <a href="/settings" class="pd-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        Settings
                    </a>
                    <a href="/admin/audit" class="pd-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        Audit Logs
                    </a>
                </div>
                <div class="pd-divider"></div>
                <a href="/logout" class="pd-logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Sign Out
                </a>
            </div>
        </div>

    </div>
</header>


<div class="content">
    <div class="container-fluid" style="padding:24px;">
        @yield('content')
    </div>

    <footer class="erp-footer">
        <div class="footer-content">
            Printing ERP © 2026
        </div>
    </footer>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('bootstrap-3.4.1-dist/js/bootstrap.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
(function(){
    'use strict';
    const get = id => document.getElementById(id);

    const KEY  = 'printcore_dark';
    const html = document.documentElement;

    function applyTheme(dark){
        html.setAttribute('data-theme', dark ? 'dark' : 'light');
        localStorage.setItem(KEY, dark ? '1' : '0');
    }
    if(localStorage.getItem(KEY) === '1') applyTheme(true);

    get('darkModeToggle').addEventListener('click', () => {
        applyTheme(html.getAttribute('data-theme') !== 'dark');
    });

    const notifPanel      = get('notifPanel');
    const notifToggle     = get('notifToggle');
    const profileDropdown = get('profileDropdown');
    const profileToggle   = get('profileToggle');

    notifToggle.addEventListener('click', e => {
        e.stopPropagation();
        const open = notifPanel.classList.contains('open');
        closeAll();
        if(!open) notifPanel.classList.add('open');
    });

    profileToggle.addEventListener('click', e => {
        e.stopPropagation();
        const open = profileDropdown.classList.contains('open');
        closeAll();
        if(!open){
            profileDropdown.classList.add('open');
            profileToggle.classList.add('open');
        }
    });

    function closeAll(){
        notifPanel.classList.remove('open');
        profileDropdown.classList.remove('open');
        profileToggle.classList.remove('open');
    }

    document.addEventListener('click', closeAll);
    [notifPanel, profileDropdown].forEach(el =>
        el.addEventListener('click', e => e.stopPropagation())
    );

    window.markAllRead = function(){
        document.querySelectorAll('.np-item.unread').forEach(el => el.classList.remove('unread'));
        document.querySelectorAll('.np-dot').forEach(el => el.remove());
        const badge = get('notifBadge');
        if(badge) badge.style.display = 'none';
    };

    const bc = get('bcCurrent');
    if(bc){
        const seg  = window.location.pathname.split('/').filter(Boolean).pop() || 'dashboard';
        bc.textContent = seg.replace(/-/g,' ').replace(/\b\w/g, c => c.toUpperCase());
    }
})();
</script>


</body>
</html>