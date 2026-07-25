<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Support\ListQuery;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::search($request->q)->withCount('contracts');

        if ($request->filled('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        $customers = ListQuery::sort($query, $request, ['name', 'created_at', 'phone', 'contracts_count'])
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());

        ActivityLogger::log('customer.created', "إضافة عميل جديد: {$customer->name}", $customer);

        Cache::forget('dashboard.stats');

        return redirect()->route('customers.show', $customer)
            ->with('success', 'تم إضافة العميل بنجاح');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['contracts.installments', 'payments' => fn ($q) => $q->latest()->limit(10)]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        ActivityLogger::log('customer.updated', "تحديث بيانات العميل: {$customer->name}", $customer);

        Cache::forget('dashboard.stats');

        return redirect()->route('customers.show', $customer)
            ->with('success', 'تم تحديث بيانات العميل');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        ActivityLogger::log('customer.deleted', "حذف العميل: {$customer->name}", $customer);
        $customer->delete();

        Cache::forget('dashboard.stats');

        return redirect()->route('customers.index')
            ->with('success', 'تم حذف العميل');
    }
}
