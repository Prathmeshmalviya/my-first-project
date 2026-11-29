<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;

class ActivityLogController extends Controller
{
    public function __invoke(): View
    {
        $activityLogs = ActivityLog::query()
            ->with('user:id,name')
            ->latest()
            ->paginate(25);

        return view('admin.activity-logs.index', compact('activityLogs'));
    }
}
