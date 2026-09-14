<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateGeneralSettingsRequest;
use App\Http\Requests\Admin\UpdateNotificationSettingsRequest;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{

    public function general(): View
    {
        $settings = StoreSetting::firstOrNew();

        return view('admin.settings.general', compact('settings'));
    }

    public function updateGeneral(UpdateGeneralSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        StoreSetting::updateOrCreate(['id' => 1], $validated);

        return back()->with('success', 'Settings updated successfully.');
    }

    public function notifications(): View
    {
        $settings = StoreSetting::firstOrNew();

        return view('admin.settings.notifications', compact('settings'));
    }

    public function updateNotifications(UpdateNotificationSettingsRequest $request): RedirectResponse
    {
        StoreSetting::updateOrCreate(['id' => 1], $request->validated());

        return back()->with('success', 'Notification preferences updated successfully.');
    }
}
