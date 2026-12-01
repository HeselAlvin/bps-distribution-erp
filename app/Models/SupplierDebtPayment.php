<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierDebtPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_debt_id',
        'payment_date',
        'amount',
        'payment_method',
        'note',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function supplierDebt(): BelongsTo
    {
        return $this->belongsTo(SupplierDebt::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}