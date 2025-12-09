<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Notice;
use App\Models\Syllabus;
use App\Models\Faculty;
use App\Models\QuestionBank;
use App\Models\Result;
use App\Models\Subject;
use App\Models\Note;
use App\Models\Setting;
use App\Models\Admission;
use App\Models\Entrance;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class NotesController extends Controller
{
    public function index(Request $request)
    {
        $query = Note::query();
        
        // Apply filters based on user input
        if ($request->filled('faculty')) {
            // Find faculty by slug
            $faculty = Faculty::where('slug', $request->faculty)->first();
            if ($faculty) {
                $query->where('faculty_id', $faculty->id);
            }
        }
    
        if ($request->filled('subject')) {
            // Find subject by slug
            $subject = Subject::where('slug', $request->subject)->first();
            if ($subject) {
                $query->where('subject_id', $subject->id);
            }
        }
    
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $notes = $query->latest()->get();

        // For frontend view
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $settings = Setting::first();

            $faculties = Faculty::all();
            $subjects = Subject::where(function($query) use ($request) {
                if ($request->filled('faculty')) {
                    $faculty = Faculty::where('slug', $request->faculty)->first();
                    if ($faculty) {
                        $query->where('faculty_id', $faculty->id);
                    }
                }
            })->get();
            
            return view('frontend.notes.notes', compact ('notes','settings','ads', 'faculties', 'subjects'));
        }

        // For admin view
        return view('backends.notes.index', compact('notes'));
    }

    public function create()
    {   
        $faculties = Faculty::all();
        $subjects = Subject::all();
        return view('backends.notes.create', compact('faculties', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'required|string',
            'faculty_id' => 'required|exists:faculties,id',
            'subject_id' => 'required|exists:subjects,id',
            'author' => 'nullable|string|max:255',
            'semester' => 'required|string',
            'year' => 'required|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'content' => 'nullable|string',
            'status' => 'boolean',
        ]);

        // Remove document from validated data for now since we need to store the file path
        $documentFile = null;
        if (isset($validated['document'])) {
            $documentFile = $validated['document'];
            unset($validated['document']);
        }

        // Handle slug creation - use the provided slug or generate from title
        if (empty($request->slug)) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
            
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $validated['slug'];
            while (Note::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count++;
            }
        } else {
            $validated['slug'] = \Illuminate\Support\Str::slug($request->slug);
            
            // Ensure slug uniqueness even for user-provided slugs
            $count = 1;
            $originalSlug = $validated['slug'];
            while (Note::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count++;
            }
        }

        // Handle document upload
        if ($documentFile) {
            $path = $documentFile->store('notes', 'public');
            $validated['document'] = $path;
        }

        $note = Note::create($validated);
        if ($note) {
            return redirect()->route('admin.notes.index')->with('success', 'Note created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create Note');
        }
    }

    public function show(Note $note)
    {
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $faculties = Faculty::all();
            $subjects = Subject::where(function($query) {
                if (request()->filled('faculty_id')) {
                    $query->where('faculty_id', request()->faculty_id);
                }
            })->get();
            
            return view('frontend.notes.notes', compact('note', 'ads', 'faculties', 'subjects'));
        }
        return view('backends.notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        $faculties = Faculty::all();
        $subjects = Subject::all();
        return view('backends.notes.edit', compact('note', 'faculties', 'subjects'));
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'required|string',
            'faculty_id' => 'required|exists:faculties,id',
            'subject_id' => 'required|exists:subjects,id',
            'author' => 'nullable|string|max:255',
            'semester' => 'required|string',
            'year' => 'required|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'content' => 'nullable|string',
            'status' => 'boolean',
        ]);
        
        // Handle slug - use provided slug or generate from title
        if (empty($request->slug)) {
            // Generate slug from title
            $slug = \Illuminate\Support\Str::slug($validated['title']);
        } else {
            // Use provided slug
            $slug = \Illuminate\Support\Str::slug($request->slug);
        }
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $slug;
        while (Note::where('slug', $slug)->where('id', '!=', $note->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        
        $validated['slug'] = $slug;
        
        // Handle document upload separately
        if ($request->hasFile('document')) {
            // Delete old document if exists
            if ($note->document) {
                Storage::disk('public')->delete($note->document);
            }
            
            $path = $request->file('document')->store('notes', 'public');
            $validated['document'] = $path;
        }
        
        // Handle document removal if requested
        if ($request->has('remove_document') && $note->document) {
            Storage::disk('public')->delete($note->document);
            $validated['document'] = null;
        }

        if ($note->update($validated)) {
            return redirect()->route('admin.notes.index')->with('success', 'Note updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update note');
        }
    }

    public function destroy(Note $note)
    {
        try {
            // Delete document file if exists
            if ($note->document) {
                Storage::disk('public')->delete($note->document);
            }

            $note->delete();
            return redirect()->route('admin.notes.index')->with('success', 'Note deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete note. Please try again.');
        }
    }

    public function details($slug)
    {
        $note = Note::where('slug', $slug)->firstOrFail();
        $ads = Ad::valid()->get();
        $settings = Setting::first();

        // Get related notes from same faculty and subject
        $relatedNotes = Note::where('faculty_id', $note->faculty_id)
            ->where('subject_id', $note->subject_id)
            ->where('id', '!=', $note->id)
            ->take(5)
            ->get();

        return view('frontend.notes.details', compact('note', 'relatedNotes', 'ads','settings'));
    }
}