<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    use HasFactory;

    protected $fillable = [
        'mutation_date',
        'product_id',
        'type',
        'qty_ball',
        'stock_before',
        'stock_after',
        'note',
        'user_id',
    ];

    protected function casts():array
    {
        return [
            'mutation_date' => 'date',
            'qty_ball' => 'decimal:4',
            'stock_before' => 'decimal:4',
            'stock_after' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return$this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return$this->belongsTo(User::class);
    }
}
