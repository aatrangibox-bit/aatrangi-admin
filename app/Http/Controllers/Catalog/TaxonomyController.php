<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalog\TaxonomyRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

abstract class TaxonomyController extends Controller
{
    abstract protected function modelClass(): string;

    abstract protected function routePrefix(): string;

    abstract protected function heading(): string;

    abstract protected function kicker(): string;

    /**
     * @return list<array{name: string, label: string, type: string}>
     */
    abstract protected function extraFields(): array;

    public function index(): View
    {
        $class = $this->modelClass();

        return view('catalog.taxonomy.index', [
            'records' => $class::query()->orderBy('sort_order')->orderBy('label')->get(),
            'heading' => $this->heading(),
            'kicker' => $this->kicker(),
            'prefix' => $this->routePrefix(),
            'fields' => $this->extraFields(),
        ]);
    }

    public function create(): View
    {
        $class = $this->modelClass();

        return $this->form(new $class);
    }

    public function store(TaxonomyRequest $request): RedirectResponse
    {
        $class = $this->modelClass();
        $class::query()->create($this->payload($request, $request->validated('id')));

        return redirect()->route($this->routePrefix().'.index')->with('noted', 'Item saved.');
    }

    public function edit(string $id): View
    {
        return $this->form($this->find($id));
    }

    public function update(TaxonomyRequest $request, string $id): RedirectResponse
    {
        $this->find($id)->update($this->payload($request, $id));

        return redirect()->route($this->routePrefix().'.index')->with('noted', 'Item updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->find($id)->delete();

        return redirect()->route($this->routePrefix().'.index')->with('noted', 'Item deleted.');
    }

    private function form(Model $record): View
    {
        return view('catalog.taxonomy.form', [
            'record' => $record,
            'heading' => $this->heading(),
            'kicker' => $this->kicker(),
            'prefix' => $this->routePrefix(),
            'fields' => $this->extraFields(),
        ]);
    }

    private function find(string $id): Model
    {
        $class = $this->modelClass();

        return $class::query()->findOrFail($id);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(TaxonomyRequest $request, string $id): array
    {
        $payload = [
            'id' => $id,
            'label' => $request->validated('label'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];

        foreach ($this->extraFields() as $field) {
            $name = $field['name'];
            $payload[$name] = $field['type'] === 'checkbox'
                ? $request->boolean($name)
                : $request->input($name);
        }

        return $payload;
    }
}
