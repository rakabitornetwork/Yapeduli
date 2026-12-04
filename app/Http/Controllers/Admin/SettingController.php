<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesImageUploads;

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::allValues(),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        Setting::putMany([
            ...$request->safe()->only(UpdateSettingsRequest::TEXT_KEYS),
            'logo' => $this->syncImage($request, 'logo', 'branding', Setting::valueOf('logo')),
            'favicon' => $this->syncImage($request, 'favicon', 'branding', Setting::valueOf('favicon')),
        ]);

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan umum berhasil disimpan.');
    }
}
