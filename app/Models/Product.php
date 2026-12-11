<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'sku',
        'stock',
        'min_stock_alert',
        'hpp_price',
        'selling_price',
        'marketplace_platform',
        'marketplace_fee_percent',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'stock' => 'integer',
        'min_stock_alert' => 'integer',
        'hpp_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'marketplace_fee_percent' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hppComponents(): HasMany
    {
        return $this->hasMany(HppComponent::class);
    }
}
