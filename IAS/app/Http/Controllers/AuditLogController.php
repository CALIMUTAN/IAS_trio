<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Staff: their own records only.
     */
    public function index(Request $request): View
    {
        [$tab, $logs] = $this->filtered($request, auth()->id());

        return view('staff.audit-logs', compact('tab', 'logs'));
    }

    /**
     * Admin + Super Admin: everyone's records.
     */
    public function all(Request $request): View
    {
        [$tab, $logs] = $this->filtered($request);

        return view('admin.activity', compact('tab', 'logs'));
    }

    /**
     * Builds the query for the selected tab, search text and date range.
     */
    private function filtered(Request $request, ?int $userId = null): array
    {
        $tab = $request->query('tab') === 'auth' ? 'auth' : 'activity';

        $query = ActivityLog::with('user')->latest();

        $tab === 'auth'
            ? $query->where('category', 'auth')
            : $query->where('category', '!=', 'auth');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($search) {
                $w->where('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return [$tab, $query->paginate(15)->withQueryString()];
    }
}