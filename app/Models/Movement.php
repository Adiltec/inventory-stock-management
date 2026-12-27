<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One line of stock history. Rows are only ever added, never edited. */
class Movement extends Model
{
    public const TYPES = ['purchase', 'sale', 'adjustment'];

    protected $fillable = ['type', 'quantity', 'unit_price', 'stock_after', 'note', 'user_id'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
