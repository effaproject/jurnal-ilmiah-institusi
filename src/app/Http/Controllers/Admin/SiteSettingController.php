<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->all();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
