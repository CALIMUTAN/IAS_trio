<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        $logs = ActivityLog::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('staff.audit-logs', compact('logs'));
    }
}