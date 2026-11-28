<?php

namespace App\Models;

use App\TransactionStatus;
use Database\Factories\LaundryTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'invoice_number',
    'customer_id',
    'laundry_service_id',
    'weight_kg',
    'price_per_kg',
    'total_amount',
    'status',
    'entered_at',
    'completed_at',
    'created_by',
    'notes',
])]
class LaundryTransaction extends Model
{
    /** @use HasFactory<LaundryTransactionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'price_per_kg' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'status' => TransactionStatus::class,
            'entered_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'invoice_number';
    }

    public function recalculateTotal(): float
    {
        $total = round((float) $this->weight_kg * (float) $this->price_per_kg, 2);
        $this->total_amount = $total;

        return $total;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(LaundryService::class, 'laundry_service_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class);
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if ($term === null || $term === '') {
            return;
        }

        $searchTerm = '%'.mb_strtolower($term).'%';

        $query->where(function (Builder $builder) use ($searchTerm): void {
            $builder->whereRaw('LOWER(invoice_number) LIKE ?', [$searchTerm])
                ->orWhereHas('customer', function (Builder $customerQuery) use ($searchTerm): void {
                    $customerQuery->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                });
        });
    }

    #[Scope]
    protected function withStatus(Builder $query, ?TransactionStatus $status): void
    {
        if ($status !== null) {
            $query->where('status', $status->value);
        }
    }

    #[Scope]
    protected function enteredBetween(Builder $query, ?string $from, ?string $to): void
    {
        if ($from !== null && $from !== '') {
            $query->whereDate('entered_at', '>=', $from);
        }

        if ($to !== null && $to !== '') {
            $query->whereDate('entered_at', '<=', $to);
        }
    }
}
