<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function index()
    {
        $settings = session('tcmg_system_settings', [
            'language' => 'ar',
            'date_format' => 'DD/MM/YY',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
        ]);

        return view('system.index', [
            'settings' => $settings,
            'languages' => [
                'ar' => 'العربية',
                'en' => 'English',
                'fr' => 'Français',
            ],
            'dateFormats' => [
                'DD/MM/YY',
                'DD/MM/YYYY',
                'MM/DD/YYYY',
                'YYYY-MM-DD',
            ],
            'currencies' => [
                'EGP' => 'جنيه مصري (EGP)',
                'SAR' => 'ريال سعودي (SAR)',
                'AED' => 'درهم إماراتي (AED)',
                'USD' => 'دولار أمريكي ($)',
            ],
            'timezones' => [
                'Africa/Cairo' => 'القاهرة (GMT+2)',
                'Asia/Riyadh' => 'الرياض (GMT+3)',
                'Asia/Dubai' => 'دبي (GMT+4)',
                'Europe/Berlin' => 'برلين (GMT+1)',
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'section' => ['required', 'string', 'max:50'],
            'language' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'date_format' => ['nullable', 'string', 'max:30'],
            'currency' => ['nullable', 'string', 'max:20'],
            'timezone' => ['nullable', 'string', 'max:100'],
        ]);

        $current = session('tcmg_system_settings', [
            'language' => 'ar',
            'date_format' => 'DD/MM/YY',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
        ]);

        foreach (['language', 'date_format', 'currency', 'timezone'] as $field) {
            if ($request->filled($field)) {
                $current[$field] = $validated[$field];
            }
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $current['avatar_url'] = asset('storage/' . $path);
        }

        session(['tcmg_system_settings' => $current]);

        return redirect()
            ->route('system.index')
            ->with('status', 'تم حفظ إعدادات النظام بنجاح.');
    }
}