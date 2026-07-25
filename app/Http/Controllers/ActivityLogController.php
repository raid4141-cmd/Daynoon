<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\ListQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::search($request->q)->with('user');

        if ($request->filled('action')) {
            $query->where('action', 'like', '%'.$request->action.'%');
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $logs = ListQuery::sort($query, $request, ['created_at', 'action'], 'created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('activity-logs.index', compact('logs'));
    }
}
