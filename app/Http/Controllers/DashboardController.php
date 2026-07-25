<?php

namespace App\Http\Controllers;

use App\Enums\ContractStatus;
use App\Enums\InstallmentStatus;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Installment::markOverdue();

        $stats = Cache::remember('dashboard.stats', now()->addMinutes(2), function () {
            $overdue = Installment::overdue()
                ->selectRaw('COUNT(*) as overdue_count, COALESCE(SUM(amount - paid_amount), 0) as overdue_amount')
                ->first();

            $activeContracts = Contract::query()
                ->where('status', ContractStatus::Active);

            return [
                'customers_count' => Customer::active()->count(),
                'contracts_count' => (clone $activeContracts)->count(),
                'total_debt' => (clone $activeContracts)->sum('total_amount'),
                'total_collected' => Payment::query()
                    ->whereMonth('payment_date', now()->month)
                    ->whereYear('payment_date', now()->year)
                    ->sum('amount'),
                'overdue_count' => (int) ($overdue->overdue_count ?? 0),
                'overdue_amount' => (float) ($overdue->overdue_amount ?? 0),
                'pending_installments' => Installment::where('status', InstallmentStatus::Pending)->count(),
            ];
        });

        $recentPayments = Payment::query()
            ->with(['customer:id,name', 'contract:id,contract_number'])
            ->latest()
            ->limit(5)
            ->get(['id', 'customer_id', 'contract_id', 'amount', 'payment_date']);

        $overdueInstallments = Installment::query()
            ->with(['contract:id,customer_id,contract_number', 'contract.customer:id,name'])
            ->overdue()
            ->orderBy('due_date')
            ->limit(10)
            ->get(['id', 'contract_id', 'installment_number', 'amount', 'paid_amount', 'due_date', 'status']);

        $recentActivity = ActivityLog::query()
            ->with('user:id,name')
            ->latest()
            ->limit(8)
            ->get(['id', 'user_id', 'description', 'action', 'created_at']);

        return view('dashboard', compact('stats', 'recentPayments', 'overdueInstallments', 'recentActivity'));
    }
}
