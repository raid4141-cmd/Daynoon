<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'contract_id',
        'installment_id',
        'customer_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'payment_method' => PaymentMethod::class,
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('reference_number', 'like', "%{$term}%")
                ->orWhereHas('customer', fn ($c) => $c->search($term))
                ->orWhereHas('contract', fn ($c) => $c->search($term));
        });
    }

    public function scopeForPeriod($query, string $period, ?int $year = null, ?int $month = null, ?int $day = null)
    {
        $year ??= now()->year;

        return match ($period) {
            'day' => $query->whereDate('payment_date', sprintf('%04d-%02d-%02d', $year, $month ?? now()->month, $day ?? now()->day)),
            'month' => $query->whereYear('payment_date', $year)->whereMonth('payment_date', $month ?? now()->month),
            'year' => $query->whereYear('payment_date', $year),
            default => $query,
        };
    }
}
