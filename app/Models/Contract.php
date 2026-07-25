<?php

namespace App\Models;

use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'contract_number',
        'title',
        'total_amount',
        'down_payment',
        'paid_amount',
        'start_date',
        'end_date',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'down_payment' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => ContractStatus::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class)->orderBy('installment_number');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }

    public function recalculatePaidAmount(): void
    {
        $total = $this->payments()->sum('amount') + (float) $this->down_payment;
        $this->update(['paid_amount' => $total]);

        if ($this->remaining_balance <= 0) {
            $this->update(['status' => ContractStatus::Completed]);
        } elseif ($this->status === ContractStatus::Completed) {
            $this->update(['status' => ContractStatus::Active]);
        }
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('contract_number', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhereHas('customer', fn ($c) => $c->search($term));
        });
    }

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $last = static::withTrashed()
            ->where('contract_number', 'like', "CNT-{$year}-%")
            ->orderByDesc('id')
            ->value('contract_number');

        $sequence = $last ? ((int) substr($last, -4)) + 1 : 1;

        return sprintf('CNT-%s-%04d', $year, $sequence);
    }
}
