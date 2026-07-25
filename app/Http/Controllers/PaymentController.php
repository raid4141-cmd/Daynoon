<?php

namespace App\Http\Controllers;

use App\Enums\ContractStatus;
use App\Enums\PaymentMethod;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Installment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index(Request $request): View
    {
        $payments = Payment::search($request->q)
            ->with(['customer:id,name', 'contract:id,contract_number', 'recorder:id,name'])
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()
            ->orderBy('name')
            ->get(['id', 'name']);

        $contracts = Contract::query()
            ->where('status', ContractStatus::Active)
            ->with('customer:id,name')
            ->latest()
            ->get(['id', 'customer_id', 'contract_number', 'title', 'total_amount', 'paid_amount']);

        $installments = collect();

        if ($request->contract_id) {
            $installments = Installment::query()
                ->where('contract_id', $request->contract_id)
                ->whereColumn('paid_amount', '<', 'amount')
                ->orderBy('installment_number')
                ->get(['id', 'contract_id', 'installment_number', 'amount', 'paid_amount']);
        }

        $paymentMethods = PaymentMethod::cases();

        return view('payments.create', compact('customers', 'contracts', 'installments', 'paymentMethods'));
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $payment = $this->paymentService->register($request->validated());

        return redirect()->route('payments.show', $payment)
            ->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function show(Payment $payment): View
    {
        $payment->load([
            'customer:id,name,phone',
            'contract:id,contract_number,title',
            'installment:id,installment_number',
            'recorder:id,name',
        ]);

        return view('payments.show', compact('payment'));
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $this->paymentService->delete($payment);

        return redirect()->route('payments.index')
            ->with('success', 'تم حذف الدفعة');
    }
}
