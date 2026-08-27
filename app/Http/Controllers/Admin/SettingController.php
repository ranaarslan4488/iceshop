<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getAll();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'brand_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'brand_favicon' => 'nullable|image|mimes:png,ico,svg|max:1024',
        ]);

        $fields = [
            'brand_name', 'brand_tagline', 'brand_description',
            'contact_phone', 'contact_email', 'contact_address',
            'hours_weekday', 'hours_weekend', 'hours_sunday',
            'social_facebook', 'social_instagram', 'social_whatsapp', 'social_tiktok',
            'social_twitter', 'social_linkedin', 'social_youtube', 'social_pinterest',
            'hero_title', 'hero_subtitle', 'hero_description',
            'about_title', 'about_description',
            'currency_symbol',
        ];

        foreach ($fields as $field) {
            Setting::set($field, $request->input($field, ''));
        }

        if ($request->hasFile('brand_logo')) {
            $oldLogo = Setting::get('brand_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('brand_logo')->store('branding', 'public');
            Setting::set('brand_logo', $path);
        }

        if ($request->hasFile('brand_favicon')) {
            $oldFavicon = Setting::get('brand_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $path = $request->file('brand_favicon')->store('branding', 'public');
            Setting::set('brand_favicon', $path);
        }

        if ($request->boolean('remove_logo')) {
            $oldLogo = Setting::get('brand_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            Setting::set('brand_logo', '');
        }

        if ($request->boolean('remove_favicon')) {
            $oldFavicon = Setting::get('brand_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            Setting::set('brand_favicon', '');
        }

        Setting::clearCache();

        return back()->with('success', 'Settings updated successfully!');
    }
}
