<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Settings\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(SiteSettings $settings): View
    {
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request, SiteSettings $settings): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'about_text' => ['nullable', 'string', 'max:20000'],
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'card_number' => ['nullable', 'string', 'max:30'],
            'card_holder' => ['nullable', 'string', 'max:100'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
            'default_permission_days' => ['required', 'integer', 'min:0', 'max:3650'],
            'default_max_downloads' => ['required', 'integer', 'min:0', 'max:9999'],
            'download_link_ttl_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'otp_expire_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'otp_resend_seconds' => ['required', 'integer', 'min:30', 'max:600'],
        ], [
            'site_name.required' => 'نام سایت الزامی است.',
            '*.required' => 'این فیلد الزامی است.',
        ]);

        $settings->fill($data)->save();

        return back()->with('status', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
