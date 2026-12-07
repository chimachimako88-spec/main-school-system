<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Enums\MailDriver;
use App\Enums\MailEncryption;
use App\Enums\Theme;
use App\Http\Requests\SettingRequest;
use App\Models\AcademicYear;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display the settings form.
     */
    public function edit(): View
    {
        $setting = Setting::current();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        return view('admin.settings.edit', [
            'setting' => $setting,
            'academicYears' => $academicYears,
            'currencies' => Currency::cases(),
            'mailDrivers' => MailDriver::cases(),
            'mailEncryptions' => MailEncryption::cases(),
            'themes' => Theme::cases(),
        ]);
    }

    /**
     * Update the school's settings.
     */
    public function update(
        SettingRequest $request
    ): RedirectResponse {
        $setting = Setting::current();

        $data = $request->validated();

        // Keep the existing encrypted password when the field is blank.
        if (blank($data['mail_password'] ?? null)) {
            unset($data['mail_password']);
        }

        $setting->fill($data);
        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Settings updated successfully.');
    }
}
