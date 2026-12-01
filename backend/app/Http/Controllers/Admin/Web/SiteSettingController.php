<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.site-settings.edit', [
            'site' => SiteSetting::current(),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (['hours', 'social'] as $key) {
            $value = $request->input($key);
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                $data[$key] = is_array($decoded) ? $decoded : [];
            }
        }

        $site = SiteSetting::current();
        $site->fill($data);
        $site->save();

        return redirect()->route('admin.site-settings.edit')
            ->with('status', 'Site information updated.');
    }
}
