<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = Setting::first();
        return view('backends.settings.index', compact('settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Check if settings already exist
        $settingsExist = Setting::exists();
        
        if ($settingsExist) {
            return redirect()->route('admin.settings.index')
                ->with('info', 'Settings already exist. You can update them instead of creating new ones.');
        }
        
        return view('backends.settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if settings already exist
        $settingsExist = Setting::exists();
        
        if ($settingsExist) {
            return redirect()->route('admin.settings.index')
                ->with('info', 'Settings already exist. You can update them instead of creating new ones.');
        }
        
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'site_description' => 'required|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'maintenance_mode' => 'nullable|boolean',
            'analytics_code' => 'nullable|string',
        ]);

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $logoPath = $request->file('site_logo')->store('settings', 'public');
            $validated['site_logo'] = $logoPath;
        }

        // Set default values for optional fields
        $validated['maintenance_mode'] = $request->has('maintenance_mode') ? true : false;

        $setting = Setting::create($validated);

        if ($setting) {
            // Clear settings cache
            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.index')->with('success', 'Settings created successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create settings. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        return view('backends.settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'site_description' => 'required|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'maintenance_mode' => 'nullable|boolean',
            'analytics_code' => 'nullable|string',
            'remove_logo' => 'nullable|boolean',
        ]);

        // Handle logo removal
        if (isset($validated['remove_logo']) && $validated['remove_logo'] && $setting->site_logo) {
            Storage::disk('public')->delete($setting->site_logo);
            $setting->site_logo = null;
        }

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            // Delete old logo if exists
            if ($setting->site_logo) {
                Storage::disk('public')->delete($setting->site_logo);
            }
            $logoPath = $request->file('site_logo')->store('settings', 'public');
            $validated['site_logo'] = $logoPath;
        }

        // Set default values for optional fields
        $validated['maintenance_mode'] = $request->has('maintenance_mode') ? true : false;

        // Remove non-fillable fields
        unset($validated['remove_logo']);

        if ($setting->update($validated)) {
            // Clear settings cache
            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update settings. Please try again.');
        }
    }

    public function show(Setting $setting)
    {
        return view('backends.settings.show', compact('setting'));
    }

    public function destroy(Setting $setting)
    {
        if ($setting->site_logo) {
            Storage::disk('public')->delete($setting->site_logo);
        }
        
        if ($setting->delete()) {
            return redirect()->route('admin.settings.index')->with('success', 'Setting deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to Delete Setting');
        }
    }
}
