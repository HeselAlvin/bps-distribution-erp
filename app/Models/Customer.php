<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Customer extends Model
{
    use HasFactory;

    public const PRICE_TIERS = [
        'distributor' => 'Distributor',
        'agen' => 'Agen',
        'retail' => 'Retail',
        'lapak_pasar' => 'Lapak Pasar',
        'khusus' => 'Khusus / Nego',
    ];

    protected $fillable = [
        'name',
        'address',
        'phone',
        'marketing_id',
        'price_tier',
        'is_active',
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function marketing(): BelongsTo
    {
        return $this->belongsTo(Marketing::class);
    }

    public function invoice(): HasMany
    {
        return $this->Invoice(Invoice::class);
    }
}
