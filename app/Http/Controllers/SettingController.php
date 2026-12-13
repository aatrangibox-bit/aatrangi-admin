<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\SettingRequest;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'meta' => StoreSetting::meta(),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        StoreSetting::query()->updateOrCreate(
            ['key' => 'meta'],
            ['value' => [
                'announcement' => $request->validated('announcement'),
                'tagline' => $request->validated('tagline'),
                'freeShippingAt' => (int) $request->validated('freeShippingAt'),
                'shippingFee' => (int) $request->validated('shippingFee'),
                'inrPerSgd' => (int) $request->validated('inrPerSgd'),
            ]]
        );

        return redirect()->route('settings.edit')->with('noted', 'Settings saved.');
    }
}
