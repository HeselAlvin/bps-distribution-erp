<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Marketing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'default_commision_percent',
        'is_active',
    ];

    protected function casts(): array{
        return[
            'default_commision_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function customers(): HasMany{
        return $this->hasMany(Customer::class);
    }

    public function invoices(): HasMany{
        return $this->hasMany(Invoice::class);
    }
}