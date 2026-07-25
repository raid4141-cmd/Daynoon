<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->get('period', 'month');
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);
        $day = (int) $request->get('day', now()->day);

        $baseQuery = Payment::forPeriod($period, $year, $month, $day);

        $payments = (clone $baseQuery)
            ->with(['customer:id,name', 'contract:id,contract_number'])
            ->orderByDesc('payment_date')
            ->get(['id', 'customer_id', 'contract_id', 'amount', 'payment_date', 'payment_method']);

        $byMethod = (clone $baseQuery)
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $summary = [
            'count' => (clone $baseQuery)->count(),
            'total' => (float) (clone $baseQuery)->sum('amount'),
            'by_method' => $byMethod->mapWithKeys(function ($total, $method) {
                $label = \App\Enums\PaymentMethod::from($method)->label();

                return [$label => (float) $total];
            }),
        ];

        return view('reports.index', compact('payments', 'summary', 'period', 'year', 'month', 'day'));
    }
}
