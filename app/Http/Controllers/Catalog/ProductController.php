<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalog\ProductRequest;
use App\Models\Category;
use App\Models\GiftPerson;
use App\Models\Occasion;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->with('vendor')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'ilike', "%{$q}%")
                        ->orWhere('id', 'ilike', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.products.index', compact('products', 'q'));
    }

    public function create(): View
    {
        return $this->form(new Product);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        Product::query()->create($this->payload($request, $request->validated('id')));

        return redirect()->route('products.index')->with('noted', 'Product saved.');
    }

    public function edit(Product $product): View
    {
        return $this->form($product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request, $product->id));

        return redirect()->route('products.index')->with('noted', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('noted', 'Product deleted.');
    }

    private function form(Product $product): View
    {
        return view('catalog.products.form', [
            'product' => $product,
            'vendors' => Vendor::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'people' => GiftPerson::query()->orderBy('sort_order')->get(),
            'occasions' => Occasion::query()->orderBy('sort_order')->get(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ProductRequest $request, string $id): array
    {
        $specs = [];
        if ($raw = trim((string) $request->input('specs'))) {
            $decoded = json_decode($raw, true);
            $specs = is_array($decoded) ? $decoded : [];
        }

        return [
            'id' => $id,
            'name' => $request->validated('name'),
            'short_desc' => $request->input('short_desc'),
            'description' => $request->input('description'),
            'price' => (int) $request->validated('price'),
            'original_price' => (int) $request->validated('original_price'),
            'badge' => $request->input('badge'),
            'image' => $request->input('image'),
            'vendor_id' => $request->input('vendor_id') ?: null,
            'gallery' => $request->input('gallery'),
            'tags' => $request->input('tags'),
            'features' => $request->input('features'),
            'perfect_for' => $request->input('perfect_for'),
            'categories' => $request->input('categories', []),
            'for_who' => $request->input('for_who', []),
            'occasions' => $request->input('occasions', []),
            'specs' => $specs,
            'created_at' => $request->route('product')?->created_at ?? now()->toDateString(),
        ];
    }
}
