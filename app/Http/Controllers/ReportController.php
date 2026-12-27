<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use App\Support\Export;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->movements($request);
        $totals = (clone $query)->selectRaw('type, SUM(quantity) as units, SUM(quantity * unit_price) as amount')->groupBy('type')->get();

        return view('report', ['totals' => $totals, 'movements' => $query->with('product', 'user')->latest('id')->paginate(30)->withQueryString()]);
    }

    public function export(Request $request, string $report, string $format): Response
    {
        if ($report === 'stock') {
            $rows = Product::with('category', 'supplier')->orderBy('name')->get()->map(fn (Product $p) => [
                $p->sku, $p->name, $p->category->name, $p->supplier->name, $p->stock, $p->reorder_level,
                (float) $p->price, round($p->stock * $p->price, 2), $p->isLow() ? 'Low' : 'OK',
            ]);

            return Export::download($format, 'Stock report',
                ['SKU', 'Product', 'Category', 'Supplier', 'Stock', 'Reorder level', 'Price', 'Value', 'Status'], $rows);
        }

        $rows = $this->movements($request)->with('product', 'user')->oldest('id')->get()->map(fn (Movement $m) => [
            $m->created_at->format('Y-m-d H:i'), $m->product->sku, $m->product->name, $m->type, $m->quantity,
            (float) $m->unit_price, round($m->quantity * $m->unit_price, 2), $m->stock_after, $m->user?->name ?? '',
        ]);

        return Export::download($format, 'Stock movements',
            ['Date', 'SKU', 'Product', 'Type', 'Quantity', 'Unit price', 'Amount', 'Stock after', 'User'], $rows);
    }

    private function movements(Request $request): Builder
    {
        $request->validate([
            'from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from', 'type' => 'nullable|in:'.implode(',', Movement::TYPES),
        ]);

        return Movement::query()
            ->when($request->input('from'), fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($request->input('to'), fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->when($request->input('type'), fn ($q, $type) => $q->where('type', $type));
    }
}
