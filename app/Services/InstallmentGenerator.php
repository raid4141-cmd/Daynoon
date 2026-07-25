<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Installment;
use Illuminate\Support\Facades\DB;

class InstallmentGenerator
{
    public function generate(Contract $contract, int $count, ?string $firstDueDate = null, string $frequency = 'monthly'): void
    {
        DB::transaction(function () use ($contract, $count, $firstDueDate, $frequency) {
            $remaining = (float) $contract->total_amount - (float) $contract->down_payment;
            $amount = round($remaining / $count, 2);
            $dueDate = $firstDueDate ? \Carbon\Carbon::parse($firstDueDate) : $contract->start_date->copy();

            for ($i = 1; $i <= $count; $i++) {
                $installmentAmount = $i === $count
                    ? $remaining - ($amount * ($count - 1))
                    : $amount;

                Installment::create([
                    'contract_id' => $contract->id,
                    'installment_number' => $i,
                    'amount' => $installmentAmount,
                    'due_date' => $dueDate->copy(),
                ]);

                $dueDate = match ($frequency) {
                    'weekly' => $dueDate->addWeek(),
                    'monthly' => $dueDate->addMonth(),
                    'quarterly' => $dueDate->addMonths(3),
                    default => $dueDate->addMonth(),
                };
            }
        });
    }
}
