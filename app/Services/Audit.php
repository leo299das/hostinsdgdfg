<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class Audit
{
    public static function log(string $action, ?string $target = null, ?string $details = null): void
    {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'target' => $target,
                'details' => $details,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable) {
            // Never block main flow on audit write
        }
    }
}
