<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HppComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'component_name',
        'cost_per_unit',
        'category',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'cost_per_unit' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
