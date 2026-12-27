<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    // stock is not fillable: it changes only through StockService.
    protected $fillable = ['sku', 'barcode', 'name', 'category_id', 'supplier_id', 'price', 'reorder_level'];

    protected $attributes = ['stock' => 0];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    public function scopeLowStock(Builder $query): void
    {
        $query->whereColumn('stock', '<=', 'reorder_level');
    }

    public function isLow(): bool
    {
        return $this->stock <= $this->reorder_level;
    }

    /** The value printed as a barcode: the maker's code if there is one, otherwise the SKU. */
    public function barcodeValue(): string
    {
        return $this->barcode ?: $this->sku;
    }
}
