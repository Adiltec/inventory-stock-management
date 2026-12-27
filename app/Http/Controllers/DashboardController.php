<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $sales = Movement::where('type', 'sale')->where('created_at', '>=', now()->startOfMonth());

        return view('dashboard', [
            'products' => Product::count(),
            'value' => Product::sum(DB::raw('stock * price')),
            'salesTotal' => (clone $sales)->sum(DB::raw('quantity * unit_price')),
            'lowCount' => Product::lowStock()->count(),
            'low' => Product::lowStock()->with('supplier')->orderBy('stock')->take(10)->get(),
            'top' => (clone $sales)->select('product_id', DB::raw('SUM(quantity) as sold'))->groupBy('product_id')
                ->orderByDesc('sold')->with('product')->take(5)->get(),
            'recent' => Movement::with('product', 'user')->latest('id')->take(8)->get(),
        ]);
    }
}
