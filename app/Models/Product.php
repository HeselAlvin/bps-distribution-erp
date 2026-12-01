<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'unit_ball',
        'unit_pack',
        'unit_pcs',
        'pack_per_ball',
        'pcs_per_pack',
        'stock_in_ball',
        'price_distributor',
        'price_agen',
        'price_retail',
        'price_lapak_pasar',
        'price_khusus',
        'is_active',
    ];

    protected function casts():array
    {
        return[
            'pack_per_ball' => 'integer',
            'pcs_per_pack' => 'integer',
            'stock_in_ball' => 'decimal:4',
            'price_distributor' => 'decimal:2',
            'price_agen' => 'decimal:2',
            'price_retail' => 'decimal:2',
            'price_lapak_pasar' => 'decimal:2',
            'price_khusus' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getPriceByTier(string $tier): string
    {
        return match ($tier) {
            'distributor' => $this->price_distributor,
            'agen' => $this->price_agen,
            'retail' => $this->price_retail,
            'lapak_pasar' => $this->price_lapak_pasar,
            'khusus' => $this->price_khusus,
            default => $this->price_retail,
        };
    }

    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function salesReturnItems(): HasMany
    {
        return $this->hasMany(SalesReturnItem::class);
    }
}
