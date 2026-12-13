<?php

namespace App\Http\Controllers;

use App\Http\Requests\Content\StaticPageRequest;
use App\Models\StaticPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StaticPageController extends Controller
{
    public function index(): View
    {
        return view('pages.index', [
            'pages' => StaticPage::query()->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.form', ['static_page' => new StaticPage]);
    }

    public function store(StaticPageRequest $request): RedirectResponse
    {
        StaticPage::query()->create($this->payload($request));

        return redirect()->route('static-pages.index')->with('noted', 'Page saved.');
    }

    public function edit(StaticPage $static_page): View
    {
        return view('pages.form', compact('static_page'));
    }

    public function update(StaticPageRequest $request, StaticPage $static_page): RedirectResponse
    {
        $static_page->update($this->payload($request));

        return redirect()->route('static-pages.index')->with('noted', 'Page updated.');
    }

    public function destroy(StaticPage $static_page): RedirectResponse
    {
        $static_page->delete();

        return redirect()->route('static-pages.index')->with('noted', 'Page deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StaticPageRequest $request): array
    {
        return [
            'slug' => $request->validated('slug'),
            'title' => $request->validated('title'),
            'kicker' => $request->input('kicker'),
            'body' => $request->validated('body'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];
    }
}
