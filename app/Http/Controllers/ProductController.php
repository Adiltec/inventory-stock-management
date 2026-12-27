<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Movement;
use App\Models\Product;
use App\Models\Supplier;
use App\Support\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Picqer\Barcode\BarcodeGeneratorSVG;

class ProductController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $q = $request->string('q')->trim()->value();

        // A barcode scanner types the code and presses Enter, so an exact match opens the product.
        if ($q && $exact = Product::where('barcode', $q)->orWhere('sku', $q)->first()) {
            return redirect("/products/$exact->id");
        }

        return view('products.index', [
            'q' => $q,
            'products' => Product::with('category')
                ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('sku', 'like', "%$q%")))
                ->when($request->integer('category'), fn ($query, $id) => $query->where('category_id', $id))
                ->when($request->boolean('low'), fn ($query) => $query->lowStock())
                ->orderBy('name')->paginate(20)->withQueryString(),
        ] + $this->lists());
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validated($request));

        return redirect("/products/$product->id")->with('ok', 'Product added.');
    }

    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product,
            'movements' => $product->movements()->with('user')->latest('id')->paginate(20),
        ] + $this->lists());
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));

        return back()->with('ok', 'Product saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->movements()->exists()) {
            return back()->withErrors('A product with stock history cannot be deleted.');
        }
        $product->delete();

        return redirect('/products')->with('ok', 'Product deleted.');
    }

    public function move(Request $request, Product $product): RedirectResponse
    {
        $adjusting = $request->input('type') === 'adjustment';
        $data = $request->validate([
            'type' => ['required', Rule::in(Movement::TYPES)],
            'quantity' => ['required', 'integer', 'not_in:0', $adjusting ? 'between:-1000000,1000000' : 'between:1,1000000'],
            'unit_price' => 'required|decimal:0,2|min:0|max:9999999',
            'note' => [$adjusting ? 'required' : 'nullable', 'string', 'max:255'],
        ]);
        abort_if($adjusting && ! $request->user()->hasRole('admin'), 403);

        StockService::move($product, $data['type'], (int) $data['quantity'], $data['unit_price'], $request->user(), $data['note'] ?? null);

        return back()->with('ok', 'Stock updated.');
    }

    /** Code 128 accepts any SKU, and SVG stays sharp when printed. */
    public function barcode(Product $product): Response
    {
        $svg = (new BarcodeGeneratorSVG)->getBarcode($product->barcodeValue(), BarcodeGeneratorSVG::TYPE_CODE_128, 2, 60);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }

    public function label(Product $product): View
    {
        return view('products.label', ['product' => $product]);
    }

    private function lists(): array
    {
        return ['categories' => Category::orderBy('name')->get(), 'suppliers' => Supplier::orderBy('name')->get()];
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            // Printable ASCII only, because that is what Code 128 can encode.
            'sku' => ['required', 'string', 'max:40', 'regex:/^[\x21-\x7E]+$/', Rule::unique('products')->ignore($product)],
            'barcode' => ['nullable', 'string', 'max:40', 'regex:/^[\x21-\x7E]+$/', Rule::unique('products')->ignore($product)],
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'price' => 'required|decimal:0,2|min:0|max:9999999',
            'reorder_level' => 'required|integer|between:0,1000000',
        ]);
    }
}
