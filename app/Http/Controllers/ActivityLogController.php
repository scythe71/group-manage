<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', ActivityLog::class);

        $logs = ActivityLog::latest()->paginate(10);

        return view('activity_logs.index', compact('logs'));
    }

    public function show(ActivityLog $activityLog)
    {
        $this->authorize('view', $activityLog);

        return view('activity_logs.show', compact('activityLog'));
    }
}
