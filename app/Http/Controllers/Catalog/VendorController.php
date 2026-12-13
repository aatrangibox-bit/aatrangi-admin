<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalog\VendorRequest;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): View
    {
        return view('catalog.vendors.index', [
            'vendors' => Vendor::query()->withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('catalog.vendors.form', ['vendor' => new Vendor]);
    }

    public function store(VendorRequest $request): RedirectResponse
    {
        Vendor::query()->create($this->payload($request, $request->validated('id')));

        return redirect()->route('vendors.index')->with('noted', 'Vendor saved.');
    }

    public function edit(Vendor $vendor): View
    {
        return view('catalog.vendors.form', compact('vendor'));
    }

    public function update(VendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($this->payload($request, $vendor->id));

        return redirect()->route('vendors.index')->with('noted', 'Vendor updated.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $vendor->delete();

        return redirect()->route('vendors.index')->with('noted', 'Vendor deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(VendorRequest $request, string $id): array
    {
        return [
            'id' => $id,
            'name' => $request->validated('name'),
            'tagline' => $request->input('tagline'),
            'city' => $request->input('city'),
            'story' => $request->input('story'),
            'since' => $request->input('since'),
            'image' => $request->input('image'),
            'specialties' => $request->input('specialties'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];
    }
}
