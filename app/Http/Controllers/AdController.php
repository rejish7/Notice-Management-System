<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class AdController extends Controller
{
    public function index(): View
    {
        $ads = Ad::latest()->get();
        $settings = Setting::first();

        return view('backends.ads.index', compact('ads','settings'));
    }

    public function create(): View
    {
        return view('backends.ads.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|max:255',
            'position' => 'required|in:sidebar1,questionbank,syllabus,notes,entrances,sidebar2,sidebar3,notice,results',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg,bmp|max:2048',
            'url' => 'required|url',
            'is_active' => 'required|boolean',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'display_order' => 'required|integer',
        ], [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must not exceed 255 characters',
            'slug.max' => 'Slug must not exceed 255 characters',
            'position.required' => 'Position field is required',
            'position.in' => 'Selected position is invalid',
            'image.image' => 'Image must be an image file',
            'image.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif',
            'image.max' => 'Image must not be greater than 2MB',
            'url.required' => 'URL field is required',
            'url.url' => 'URL must be a valid URL',
            'is_active.required' => 'Active status field is required',
            'start_date.required' => 'Start date field is required',
            'start_date.date' => 'Start date must be a valid date',
            'end_date.date' => 'End date must be a valid date',
            'end_date.after_or_equal' => 'End date must be after or equal to start date',
            'display_order.required' => 'Display order field is required',
            'display_order.integer' => 'Display order must be an integer'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $validated['image'] = $file->storeAs('ads', $fileName, 'public');
        }

        Ad::create($validated);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement created successfully');
    }

    public function show(Ad $ad): View
    {
        return view('backends.ads.show', compact('ad'));
    }

    public function edit(Ad $ad): View
    {
        return view('backends.ads.edit', compact('ad'));
    }

    public function update(Request $request, Ad $ad): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|max:255',
            'position' => 'required|in:sidebar1,questionbank,syllabus,notes,entrances,sidebar2,sidebar3,results,notice',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'url' => 'required|url',
            'is_active' => 'required|boolean',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'display_order' => 'required|integer',
        ], [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must not exceed 255 characters',
            'slug.max' => 'Slug must not exceed 255 characters',
            'position.required' => 'Position field is required',
            'position.in' => 'Selected position is invalid',
            'image.image' => 'Image must be an image file',
            'image.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif',
            'image.max' => 'Image must not be greater than 2MB',
            'url.required' => 'URL field is required',
            'url.url' => 'URL must be a valid URL',
            'is_active.required' => 'Active status field is required',
            'start_date.required' => 'Start date field is required',
            'start_date.date' => 'Start date must be a valid date',
            'end_date.date' => 'End date must be a valid date',
            'end_date.after_or_equal' => 'End date must be after or equal to start date',
            'display_order.required' => 'Display order field is required',
            'display_order.integer' => 'Display order must be an integer'
        ]);

        if ($request->hasFile('image')) {
            if ($ad->image) {
                Storage::disk('public')->delete($ad->image);
            }
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $validated['image'] = $file->storeAs('ads', $fileName, 'public');
        }

        $ad->update($validated);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement updated successfully');
    }

    public function destroy(Ad $ad): RedirectResponse
    {
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image);
        }

        $ad->delete();

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement deleted successfully');
    }
}
