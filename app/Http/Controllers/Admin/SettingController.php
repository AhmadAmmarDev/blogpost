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
        $settings = [
            'brand_logo' => Setting::get('brand_logo'),
            'main_color' => Setting::get('main_color', '#4f46e5'), // Default indigo-600
            'accent_color' => Setting::get('accent_color', '#0ea5e9'), // Default sky-500
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'brand_logo' => 'nullable|image|max:2048',
            'main_color' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'accent_color' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
        ]);

        if ($request->hasFile('brand_logo')) {
            // Delete old logo
            $oldLogo = Setting::get('brand_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('brand_logo')->store('brand', 'public');
            Setting::set('brand_logo', $path);
        }

        Setting::set('main_color', $request->main_color);
        Setting::set('accent_color', $request->accent_color);

        return redirect()->back()->with('success', __('Settings updated successfully.'));
    }
}
