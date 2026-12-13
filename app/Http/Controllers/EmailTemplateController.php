<?php

namespace App\Http\Controllers;

use App\Http\Requests\Content\EmailTemplateRequest;
use App\Models\EmailTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    public function index(): View
    {
        return view('emails.index', [
            'templates' => EmailTemplate::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('emails.form', ['email_template' => new EmailTemplate]);
    }

    public function store(EmailTemplateRequest $request): RedirectResponse
    {
        EmailTemplate::query()->create($this->payload($request));

        return redirect()->route('email-templates.index')->with('noted', 'Template saved.');
    }

    public function edit(EmailTemplate $email_template): View
    {
        return view('emails.form', compact('email_template'));
    }

    public function update(EmailTemplateRequest $request, EmailTemplate $email_template): RedirectResponse
    {
        $email_template->update($this->payload($request));

        return redirect()->route('email-templates.index')->with('noted', 'Template updated.');
    }

    public function destroy(EmailTemplate $email_template): RedirectResponse
    {
        $email_template->delete();

        return redirect()->route('email-templates.index')->with('noted', 'Template deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(EmailTemplateRequest $request): array
    {
        return [
            'slug' => $request->validated('slug'),
            'name' => $request->validated('name'),
            'subject' => $request->validated('subject'),
            'body' => $request->validated('body'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
