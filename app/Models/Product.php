<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'handle',
        'title',
        'vendor',
        'type',
        'tags',
        'price',
        'compare_at',
        'available',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'price' => 'float',
            'compare_at' => 'float',
            'available' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class)->withPivot('position');
    }

    public function coverUrl(): ?string
    {
        return $this->images->first()?->url;
    }

    public function pixPrice(): float
    {
        return Money::pix((float) $this->price);
    }

    public function installment(): float
    {
        return Money::installment((float) $this->price);
    }

    public function discountPercent(): ?int
    {
        return Money::discountPercent($this->price, $this->compare_at);
    }

    public function isReadyToShip(): bool
    {
        $haystack = mb_strtolower($this->title.' '.implode(' ', $this->tags ?? []));

        return str_contains($haystack, 'pronta entrega');
    }

    public function isNew(): bool
    {
        return $this->created_at?->greaterThan(now()->subDays(21)) ?? false;
    }
}
