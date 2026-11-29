<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogger
{
    public function record(Request $request, string $action, string $description, ?User $user = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $user?->getKey(),
            'action' => $action,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
