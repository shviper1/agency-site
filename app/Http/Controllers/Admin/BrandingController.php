<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class BrandingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.branding.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:512',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('branding', 'public');
            SiteSetting::updateOrCreate(
                ['key' => 'logo'],
                ['value' => $logoPath, 'type' => 'image']
            );
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('branding', 'public');
            SiteSetting::updateOrCreate(
                ['key' => 'favicon'],
                ['value' => $faviconPath, 'type' => 'image']
            );
        }

        // Handle text settings
        $textSettings = ['agency_name', 'tagline', 'primary_color', 'secondary_color'];
        foreach ($textSettings as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'type' => 'text']
                );
            }
        }

        Cache::forget('site_settings');

        return redirect()->back()->with('success', 'Branding updated successfully.');
    }
}
