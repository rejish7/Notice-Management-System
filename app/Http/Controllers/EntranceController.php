<?php

namespace App\Http\Controllers;

use App\Models\Entrance;
use App\Models\Faculty;
use App\Models\Result;
use App\Models\Subject;
use App\Models\Setting;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EntranceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entrances = Entrance::latest()->get();
        
        // For frontend view
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $settings = Setting::first();

            $faculties = Faculty::all();
            $subjects = Subject::all();
            $results = Result::all();
            return view('frontend.entrance.entrance', compact('entrances','settings', 'ads', 'faculties', 'subjects', 'results'));
        }
        
        // For admin view
        return view('backends.entrance.index', compact('entrances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::all();
        return view('backends.entrance.create', compact('faculties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|in:TU',
            'faculty_id' => 'nullable|exists:faculties,id',
            'exam_date' => 'required|date',
            'application_deadline' => 'required|date',
            'exam_fee' => 'nullable|numeric',
            'website' => 'nullable|url|max:255',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'status' => 'boolean',
        ]);
        
        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Entrance::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('entrances', 'public');
            $validated['attachment'] = $attachmentPath;
        }

        $entrance = Entrance::create($validated);

        if ($entrance) {
            return redirect()->route('admin.entrances.index')->with('success', 'Entrance exam information created successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create entrance exam information. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Entrance $entrance)
    {
        // Get related entrances (for same faculty or institution)
        $relatedEntrances = Entrance::where('id', '!=', $entrance->id)
            ->where(function($query) use ($entrance) {
                $query->where('faculty_id', $entrance->faculty_id)
                    ->orWhere('institution', 'like', '%' . $entrance->institution . '%');
            })
            ->latest()
            ->limit(5)
            ->get();

        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $faculties = Faculty::all();
            $subjects = Subject::all();
            $results = Result::all();
            return view('frontend.entrance.entrance', compact('entrance', 'relatedEntrances', 'ads', 'faculties', 'subjects', 'results'));
        }

        return view('backends.entrance.show', compact('entrance', 'relatedEntrances'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entrance $entrance)
    {
        $faculties = Faculty::all();
        return view('backends.entrance.edit', compact('entrance', 'faculties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entrance $entrance)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|in:TU',
            'faculty_id' => 'nullable|exists:faculties,id',
            'exam_date' => 'required|date',
            'application_deadline' => 'required|date',
            'exam_fee' => 'nullable|numeric',
            'website' => 'nullable|url|max:255',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'status' => 'boolean',
            'remove_attachment' => 'nullable|boolean',
        ]);
        
        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Entrance::where('slug', $validated['slug'])->where('id', '!=', $entrance->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle attachment removal
        if ($request->input('remove_attachment') && $entrance->attachment) {
            Storage::disk('public')->delete($entrance->attachment);
            $entrance->attachment = null;
        }

        // Handle file upload
        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($entrance->attachment) {
                Storage::disk('public')->delete($entrance->attachment);
            }
            $attachmentPath = $request->file('attachment')->store('entrances', 'public');
            $validated['attachment'] = $attachmentPath;
        }

        // Remove non-fillable fields
        unset($validated['remove_attachment']);

        if ($entrance->update($validated)) {
            return redirect()->route('admin.entrances.index')->with('success', 'Entrance exam information updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update entrance exam information. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entrance $entrance)
    {
        try {
            // Delete attachment file if exists
            if ($entrance->attachment) {
                Storage::disk('public')->delete($entrance->attachment);
            }

            $entrance->delete();
            return redirect()->route('admin.entrances.index')->with('success', 'Entrance exam information deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete entrance exam information. Please try again.');
        }
    }

    public function details(Entrance $entrance)
    {
        $ads = Ad::valid()->get();
        $settings = Setting::first();

        // Get related entrance exams from same faculty
        $relatedEntrances = Entrance::where('faculty_id', $entrance->faculty_id)
            ->where('id', '!=', $entrance->id)
            ->take(5)
            ->get();

        return view('frontend.entrance.details', compact('entrance', 'relatedEntrances','settings', 'ads'));
    }
}
