<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateNotificationSettingsRequest;
use App\Http\Requests\Admin\UpdateSecuritySettingsRequest;
use App\Http\Requests\Admin\UpdateStoreSettingsRequest;
use App\Services\Admin\StoreSettingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function __construct(
        protected StoreSettingService $settingService
    ) {}

    public function general(): View
    {
        $settings = $this->settingService->getGeneralSettings();

        return view('admin.settings.general', compact('settings'));
    }

    public function store(): View
    {
        $settings = $this->settingService->getStoreSettings();

        return view('admin.settings.store', compact('settings'));
    }

    public function delivery(): View
    {
        $settings = $this->settingService->getDeliverySettings();

        return view('admin.settings.delivery', compact('settings'));
    }

    public function tax(): View
    {
        $settings = $this->settingService->getTaxSettings();

        return view('admin.settings.tax', compact('settings'));
    }

    public function notifications(): View
    {
        $settings = $this->settingService->getNotificationSettings();

        return view('admin.settings.notifications', compact('settings'));
    }

    public function security(): View
    {
        $settings = $this->settingService->getSecuritySettings();

        return view('admin.settings.security', compact('settings'));
    }

    public function mfa(): View
    {
        $settings = $this->settingService->getMfaSettings();

        return view('admin.settings.mfa', compact('settings'));
    }

    public function email(): View
    {
        $settings = $this->settingService->getEmailSettings();

        return view('admin.settings.email', compact('settings'));
    }

    public function sms(): View
    {
        $settings = $this->settingService->getSmsSettings();

        return view('admin.settings.sms', compact('settings'));
    }

    public function updateStore(UpdateStoreSettingsRequest $request): RedirectResponse
    {
        $this->settingService->updateStoreSettings($request->validated());

        return back()->with('success', 'Store configuration updated successfully.');
    }

    public function updateSecurity(UpdateSecuritySettingsRequest $request): RedirectResponse
    {
        $this->settingService->updateSecuritySettings($request->validated());

        return back()->with('success', 'Security policies updated successfully.');
    }

    public function updateNotifications(UpdateNotificationSettingsRequest $request): RedirectResponse
    {
        $this->settingService->updateNotificationSettings($request->validated());

        return back()->with('success', 'Notification preferences updated successfully.');
    }
}
