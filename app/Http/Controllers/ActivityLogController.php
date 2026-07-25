<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::search($request->q)
            ->with('user')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('activity-logs.index', compact('logs'));
    }
}
