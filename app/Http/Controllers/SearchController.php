<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Customer;
use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $term = $request->get('q', '');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $results = collect();

        Customer::search($term)
            ->limit(5)
            ->get(['id', 'name', 'phone'])
            ->each(function ($item) use ($results) {
                $results->push([
                    'type' => 'customer',
                    'label' => $item->name,
                    'subtitle' => $item->phone,
                    'url' => route('customers.show', $item),
                ]);
            });

        Contract::search($term)
            ->with('customer:id,name')
            ->limit(5)
            ->get(['id', 'title', 'contract_number', 'customer_id'])
            ->each(function ($item) use ($results) {
                $results->push([
                    'type' => 'contract',
                    'label' => $item->title,
                    'subtitle' => $item->contract_number.' — '.$item->customer->name,
                    'url' => route('contracts.show', $item),
                ]);
            });

        Payment::search($term)
            ->with('customer:id,name')
            ->limit(5)
            ->get(['id', 'amount', 'customer_id'])
            ->each(function ($item) use ($results) {
                $results->push([
                    'type' => 'payment',
                    'label' => 'دفعة: '.number_format($item->amount, 2),
                    'subtitle' => $item->customer->name,
                    'url' => route('payments.show', $item),
                ]);
            });

        Installment::search($term)
            ->with(['contract:id,customer_id,contract_number', 'contract.customer:id,name'])
            ->limit(5)
            ->get(['id', 'installment_number', 'contract_id'])
            ->each(function ($item) use ($results) {
                $results->push([
                    'type' => 'installment',
                    'label' => 'قسط #'.$item->installment_number,
                    'subtitle' => $item->contract->customer->name,
                    'url' => route('installments.show', $item),
                ]);
            });

        return response()->json($results->take(15)->values());
    }
}
