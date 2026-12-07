<?php
use App\Models\AuditLog;

function logActivity($action, $module, $description)
{
    AuditLog::create([
        'user' => auth()->user()->name ?? 'Guest',
        'action' => $action,
        'module' => $module,
        'description' => $description,
        'ip_address' => request()->ip()
    ]);
}