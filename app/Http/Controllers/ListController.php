<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Add, edit and delete screens shared by categories and suppliers. */
class ListController extends Controller
{
    private const MODELS = ['categories' => Category::class, 'suppliers' => Supplier::class];

    public function index(string $type): View
    {
        return view('list', ['type' => $type, 'items' => self::MODELS[$type]::withCount('products')->orderBy('name')->paginate(25)]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        self::MODELS[$type]::create($this->validated($request, $type));

        return back()->with('ok', 'Added.');
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $item = self::MODELS[$type]::findOrFail($id);
        $item->update($this->validated($request, $type, $item));

        return back()->with('ok', 'Saved.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $item = self::MODELS[$type]::findOrFail($id);
        if ($item->products()->exists()) {
            return back()->withErrors("$item->name still has products, so it cannot be deleted.");
        }
        $item->delete();

        return back()->with('ok', 'Deleted.');
    }

    private function validated(Request $request, string $type, ?Model $item = null): array
    {
        $rules = ['name' => ['required', 'string', 'max:100', Rule::unique($type)->ignore($item)]];
        if ($type === 'suppliers') {
            $rules += ['phone' => 'nullable|string|max:30', 'email' => 'nullable|email|max:255'];
        }

        return $request->validate($rules);
    }
}
