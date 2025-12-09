<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Faculty;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\Result;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;


class NoticeController extends Controller
{
    public function index(): View
    {
        // For admin view - show all notices
        if (request()->is('admin*')) {
            $notices = Notice::latest()->get();
            return view('backends.notices.index', compact('notices'));
        }
        
        // For frontend view - show only published notices (status=1)
        // Get at least 10 published notices or as many as available
        $notices = Notice::where('status', 1)
            ->latest()
            ->take(10)
            ->get();
            
        // Add featured flag to notices
        foreach ($notices as $notice) {
            $notice->is_featured = $notice->type === 'important' || $notice->type === 'featured';
        }
            
        
        $ads = Ad::valid()->get();
        $settings = Setting::first();
        
        return view('frontend.notice.notice', compact('notices','settings','ads'));
    }

    public function create()
    {   
        $faculties = Faculty::all();
        return view('backends.notices.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => 'nullable|exists:faculties,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string',
            'notice_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:notice_date',
            'attachment' => 'nullable|string',
            'status' => 'boolean',
        ], [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must not exceed 255 characters',
            'content.required' => 'Content field is required',
            'type.required' => 'Type field is required',
            'notice_date.required' => 'Notice date field is required',
            'notice_date.date' => 'Notice date must be a valid date',
            'expiry_date.date' => 'Expiry date must be a valid date',
            'expiry_date.after_or_equal' => 'Expiry date must be after or equal to notice date'
        ]);

        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Notice::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        $notice = Notice::create($validated);
        if ($notice) {
            return redirect()->route('admin.notices.index')->with('success', 'Notice created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create Notice');
        }
    }

    public function show(Notice $notice)
    {
        return view('backends.notices.show', compact('notice'));
    }

    public function edit(Notice $notice)
    {
        $faculties = Faculty::all();
        return view('backends.notices.edit', compact('notice', 'faculties'));
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'faculty_id' => 'nullable|exists:faculties,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string',
            'notice_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:notice_date',
            'attachment' => 'nullable|string',
            'status' => 'boolean',
        ], [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must not exceed 255 characters',
            'content.required' => 'Content field is required',
            'type.required' => 'Type field is required',
            'notice_date.required' => 'Notice date field is required',
            'notice_date.date' => 'Notice date must be a valid date',
            'expiry_date.date' => 'Expiry date must be a valid date',
            'expiry_date.after_or_equal' => 'Expiry date must be after or equal to notice date'
        ]);

        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Notice::where('slug', $validated['slug'])->where('id', '!=', $notice->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        $notice->update($validated);
        if ($notice) {
            return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to Update Notice');
        }
    }

    public function destroy(Notice $notice)
    {
        try {
            // Delete attachment file if exists
            if ($notice->attachment) {
                Storage::disk('public')->delete($notice->attachment);
            }

            $notice->delete();
            return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete notice. Please try again.');
        }
    }

    public function details(Notice $notice)
    {
        // Only show published notices
        if (!$notice->status) {
            abort(404);
        }
        
        // Notice is now automatically retrieved by slug instead of ID
        // For example, /notices/important-announcement instead of /notices/1
        
        $notice->incrementViews(); // Track the view count
        
        $ads = Ad::valid()->get();
        $settings = Setting::first();

        return view('frontend.notice.details', compact('notice', 'ads','settings'));
    }

}
