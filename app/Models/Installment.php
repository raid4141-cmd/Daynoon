<?php

namespace App\Models;

use App\Enums\InstallmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Installment extends Model
{
    protected $fillable = [
        'contract_id',
        'installment_number',
        'amount',
        'due_date',
        'paid_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_date' => 'date',
            'status' => InstallmentStatus::class,
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) $this->amount - (float) $this->paid_amount);
    }

    public function updateStatus(): void
    {
        if ($this->paid_amount >= $this->amount) {
            $this->update(['status' => InstallmentStatus::Paid]);
        } elseif ($this->paid_amount > 0) {
            $this->update(['status' => InstallmentStatus::Partial]);
        } elseif ($this->due_date->isPast()) {
            $this->update(['status' => InstallmentStatus::Overdue]);
        } else {
            $this->update(['status' => InstallmentStatus::Pending]);
        }
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
            ->whereNotIn('status', [InstallmentStatus::Paid->value]);
    }

    public function scopeDueSoon($query, int $days = 7)
    {
        return $query->whereBetween('due_date', [now()->toDateString(), now()->addDays($days)->toDateString()])
            ->whereNotIn('status', [InstallmentStatus::Paid->value]);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->whereHas('contract', fn ($c) => $c->search($term));
    }

    public static function markOverdue(): void
    {
        static::where('due_date', '<', now()->toDateString())
            ->whereNotIn('status', [InstallmentStatus::Paid->value, InstallmentStatus::Overdue->value])
            ->update(['status' => InstallmentStatus::Overdue]);
    }
}
