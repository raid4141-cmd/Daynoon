<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Installment;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __invoke(): JsonResponse
    {
        Installment::markOverdue();

        $overdueCount = Installment::overdue()->count();

        $items = [];

        if ($overdueCount > 0) {
            $items[] = [
                'type' => 'warning',
                'title' => "{$overdueCount} أقساط متأخرة",
                'body' => 'تحتاج إلى متابعة فورية',
                'url' => route('installments.index', ['status' => 'overdue']),
                'time' => now()->toIso8601String(),
            ];
        }

        ActivityLog::query()
            ->latest()
            ->limit(5)
            ->get(['id', 'description', 'created_at'])
            ->each(function ($log) use (&$items) {
                $items[] = [
                    'type' => 'info',
                    'title' => $log->description,
                    'body' => $log->created_at->diffForHumans(),
                    'url' => route('activity-logs.index'),
                    'time' => $log->created_at->toIso8601String(),
                ];
            });

        return response()->json([
            'unread' => $overdueCount > 0 ? $overdueCount : 0,
            'items' => $items,
        ]);
    }
}
