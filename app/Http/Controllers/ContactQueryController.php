<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactQueryController extends Controller
{
    public function index(): View
    {
        return view('contacts.index', [
            'letters' => ContactMessage::query()->latest('created_at')->paginate(15),
        ]);
    }

    public function show(ContactMessage $contact): View
    {
        return view('contacts.show', compact('contact'));
    }

    public function destroy(ContactMessage $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('contacts.index')->with('noted', 'Query deleted.');
    }
}
