<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Installment::with(['contract.customer'])
            ->search($request->q);

        if ($request->status === 'overdue') {
            $query->overdue();
        } elseif ($request->status) {
            $query->where('status', $request->status);
        }

        $installments = $query->orderBy('due_date')->paginate(20)->withQueryString();

        return view('installments.index', compact('installments'));
    }

    public function show(Installment $installment): View
    {
        $installment->load(['contract.customer', 'payments']);

        return view('installments.show', compact('installment'));
    }
}
