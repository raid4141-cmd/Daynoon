<?php

namespace App\Http\Controllers;

use App\Enums\ContractStatus;
use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Contract;
use App\Models\Customer;
use App\Services\ActivityLogger;
use App\Services\InstallmentGenerator;
use App\Support\ListQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function index(Request $request): View
    {
        $query = Contract::search($request->q)->with('customer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $contracts = ListQuery::sort($query, $request, ['contract_number', 'total_amount', 'created_at', 'remaining', 'paid_amount'])
            ->paginate(15)
            ->withQueryString();

        return view('contracts.index', compact('contracts'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->orderBy('name')->get(['id', 'name']);
        $selectedCustomer = $request->customer_id
            ? Customer::query()->find($request->customer_id, ['id', 'name'])
            : null;

        return view('contracts.create', compact('customers', 'selectedCustomer'));
    }

    public function store(StoreContractRequest $request, InstallmentGenerator $generator): RedirectResponse
    {
        $data = $request->validated();
        $installmentCount = $data['installment_count'] ?? null;
        $frequency = $data['installment_frequency'] ?? 'monthly';
        $firstDueDate = $data['first_due_date'] ?? null;
        unset($data['installment_count'], $data['installment_frequency'], $data['first_due_date']);

        $contract = Contract::create([
            ...$data,
            'contract_number' => Contract::generateNumber(),
            'down_payment' => $data['down_payment'] ?? 0,
            'paid_amount' => $data['down_payment'] ?? 0,
            'status' => ContractStatus::Active,
            'created_by' => auth()->id(),
        ]);

        if ($installmentCount) {
            $generator->generate($contract, $installmentCount, $firstDueDate, $frequency);
        }

        ActivityLogger::log('contract.created', "إنشاء عقد جديد: {$contract->contract_number}", $contract);

        Cache::forget('dashboard.stats');

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'تم إنشاء العقد بنجاح');
    }

    public function show(Contract $contract): View
    {
        $contract->load(['customer', 'installments', 'payments' => fn ($q) => $q->latest()]);

        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract): View
    {
        $customers = Customer::active()->orderBy('name')->get(['id', 'name']);

        return view('contracts.edit', compact('contract', 'customers'));
    }

    public function update(UpdateContractRequest $request, Contract $contract): RedirectResponse
    {
        $contract->update($request->validated());
        $contract->recalculatePaidAmount();

        ActivityLogger::log('contract.updated', "تحديث العقد: {$contract->contract_number}", $contract);

        Cache::forget('dashboard.stats');

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'تم تحديث العقد');
    }

    public function destroy(Contract $contract): RedirectResponse
    {
        ActivityLogger::log('contract.deleted', "حذف العقد: {$contract->contract_number}", $contract);
        $contract->delete();

        Cache::forget('dashboard.stats');

        return redirect()->route('contracts.index')
            ->with('success', 'تم حذف العقد');
    }
}
