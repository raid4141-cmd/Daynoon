<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Support\ListQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Installment::with(['contract.customer'])->search($request->q);

        if ($request->status === 'overdue') {
            $query->overdue();
        } elseif ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->filled('due_from')) {
            $query->whereDate('due_date', '>=', $request->due_from);
        }

        if ($request->filled('due_to')) {
            $query->whereDate('due_date', '<=', $request->due_to);
        }

        $installments = ListQuery::sort($query, $request, ['due_date', 'amount', 'installment_number', 'paid_amount'], 'due_date', 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('installments.index', compact('installments'));
    }

    public function show(Installment $installment): View
    {
        $installment->load(['contract.customer', 'payments']);

        return view('installments.show', compact('installment'));
    }
}
