<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function register(array $data): Payment
    {
        $payment = DB::transaction(function () use ($data) {
            $payment = Payment::create([
                ...$data,
                'recorded_by' => auth()->id(),
            ]);

            if ($payment->installment_id) {
                $installment = Installment::findOrFail($payment->installment_id);
                $installment->increment('paid_amount', $payment->amount);
                $installment->updateStatus();
            }

            $payment->contract->recalculatePaidAmount();

            $payment->load('customer:id,name');

            ActivityLogger::log(
                'payment.created',
                "تسجيل دفعة بمبلغ {$payment->amount} للعميل {$payment->customer->name}",
                $payment,
                ['amount' => $payment->amount]
            );

            return $payment;
        });

        Cache::forget('dashboard.stats');

        return $payment;
    }

    public function delete(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $payment->load(['customer:id,name', 'installment', 'contract']);

            if ($payment->installment_id) {
                $installment = $payment->installment;
                $installment->decrement('paid_amount', $payment->amount);
                $installment->updateStatus();
            }

            $contract = $payment->contract;
            $amount = $payment->amount;
            $customerName = $payment->customer->name;

            ActivityLogger::log(
                'payment.deleted',
                "حذف دفعة بمبلغ {$amount} للعميل {$customerName}",
                $payment
            );

            $payment->delete();
            $contract->recalculatePaidAmount();
        });

        Cache::forget('dashboard.stats');
    }
}
