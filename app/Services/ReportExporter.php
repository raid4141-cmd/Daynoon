<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExporter
{
    public function queryForRequest(Request $request)
    {
        $period = $request->get('period', 'month');
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);
        $day = (int) $request->get('day', now()->day);

        return [
            'period' => $period,
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'payments' => Payment::forPeriod($period, $year, $month, $day)
                ->with(['customer:id,name', 'contract:id,contract_number'])
                ->orderByDesc('payment_date')
                ->get(['id', 'customer_id', 'contract_id', 'amount', 'payment_date', 'payment_method']),
        ];
    }

    public function summary(Collection $payments): array
    {
        return [
            'count' => $payments->count(),
            'total' => (float) $payments->sum('amount'),
            'by_method' => $payments->groupBy(fn ($p) => $p->payment_method->label())
                ->map(fn ($group) => (float) $group->sum('amount')),
        ];
    }

    public function streamCsv(Collection $payments, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['التاريخ', 'العميل', 'العقد', 'المبلغ', 'طريقة الدفع']);

            foreach ($payments as $payment) {
                fputcsv($out, [
                    $payment->payment_date->format('Y/m/d'),
                    $payment->customer->name,
                    $payment->contract->contract_number,
                    number_format((float) $payment->amount, 2, '.', ''),
                    $payment->payment_method->label(),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
