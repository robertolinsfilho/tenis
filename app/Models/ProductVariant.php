<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'external_id',
        'title',
        'price',
        'compare_at',
        'available',
        'option1',
        'option2',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'compare_at' => 'float',
            'available' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function sizeLabel(): string
    {
        return $this->option1 ?: $this->title;
    }
}
