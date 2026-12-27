<?php

namespace App\Support;

use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** The only place that changes a stock level, so stock and history always agree. */
class StockService
{
    /** @param int $quantity Positive for purchases and sales. An adjustment may be negative. */
    public static function move(Product $product, string $type, int $quantity, string $unitPrice, ?User $user = null, ?string $note = null): Movement
    {
        return DB::transaction(function () use ($product, $type, $quantity, $unitPrice, $user, $note) {
            // Lock the row so two sales at the same moment cannot both take the last item.
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            $change = $type === 'sale' ? -$quantity : $quantity;
            $after = $locked->stock + $change;

            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => "Not enough stock. Available: $locked->stock."]);
            }

            $locked->forceFill(['stock' => $after])->save();

            return $locked->movements()->create([
                'type' => $type, 'quantity' => $quantity, 'unit_price' => $unitPrice,
                'stock_after' => $after, 'user_id' => $user?->id, 'note' => $note,
            ]);
        });
    }
}
