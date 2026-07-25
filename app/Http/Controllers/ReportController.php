<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\ReportExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReportExporter $exporter) {}

    public function index(Request $request): View
    {
        $data = $this->exporter->queryForRequest($request);
        $payments = $data['payments'];
        $summary = $this->exporter->summary($payments);

        $chartData = $payments->groupBy(fn ($p) => $p->payment_date->format('Y/m/d'))
            ->map(fn ($group) => (float) $group->sum('amount'))
            ->sortKeys();

        $period = $data['period'];
        $year = $data['year'];
        $month = $data['month'];
        $day = $data['day'];

        return view('reports.index', compact('payments', 'summary', 'period', 'year', 'month', 'day', 'chartData'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $payments = $this->exporter->queryForRequest($request)['payments'];

        return $this->exporter->streamCsv($payments, brand_export_filename('report').'.csv');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->exporter->queryForRequest($request);
        $payments = $data['payments'];
        $summary = $this->exporter->summary($payments);

        $pdf = Pdf::loadView('exports.report-pdf', [
            'payments' => $payments,
            'summary' => $summary,
            'period' => $data['period'],
            'year' => $data['year'],
            'month' => $data['month'],
            'day' => $data['day'],
            'subtitle' => $this->periodLabel($data),
        ])->setPaper('a4', 'portrait');

        return $pdf->download(brand_export_filename('report').'.pdf');
    }

    private function periodLabel(array $data): string
    {
        return match ($data['period']) {
            'day' => "{$data['year']}/{$data['month']}/{$data['day']}",
            'year' => (string) $data['year'],
            default => "{$data['year']}/{$data['month']}",
        };
    }
}
