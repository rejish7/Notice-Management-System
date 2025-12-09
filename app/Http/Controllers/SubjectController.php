<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Setting;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::latest()->get();
        return view('backends.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        $settings = Setting::first();

        return view('backends.subjects.create', compact('faculties','settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|max:255',
            'semester' => 'required',
            'description' => 'nullable|string',
            'credits' => 'required|numeric',
            'faculty_id' => 'required|exists:faculties,id'
        ], [
            'subject_name.required' => 'The subject name field is required.',
            'subject_name.string' => 'The subject name must be a string.',
            'subject_name.max' => 'The subject name must not exceed 255 characters.',
            'subject_code.required' => 'The subject code field is required.',
            'subject_code.string' => 'The subject code must be a string.',
            'subject_code.max' => 'The subject code must not exceed 255 characters.',
            'semester.required' => 'The semester field is required.',
            'description.string' => 'The description must be a string.',
            'credits.required' => 'The credits field is required.',
            'credits.numeric' => 'The credits must be a number.',
            'faculty_id.required' => 'The faculty field is required.',
            'faculty_id.exists' => 'The selected faculty is invalid.'
        ]);

        // Auto-generate slug from subject_name and subject_code
        $baseSlug = \Illuminate\Support\Str::slug($validated['subject_name'] . '-' . $validated['subject_code']);
        $validated['slug'] = $baseSlug;
        
        // Ensure slug uniqueness
        $count = 1;
        while (Subject::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $count++;
        }

        if (Subject::create($validated)) {
            return redirect()->route('admin.subjects.index')
                ->with('success', 'Subject created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create Subject');
        }
    }

    public function show(Subject $subject)
    {
        return view('backends.subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $faculties = Faculty::all();
        return view('backends.subjects.edit', compact('subject', 'faculties'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|max:255',
            'semester' => 'required',
            'description' => 'nullable|string',
            'credits' => 'required|numeric',
            'faculty_id' => 'required|exists:faculties,id'
        ], [
            'subject_name.required' => 'The subject name field is required.',
            'subject_name.string' => 'The subject name must be a string.',
            'subject_name.max' => 'The subject name must not exceed 255 characters.',
            'subject_code.required' => 'The subject code field is required.',
            'subject_code.string' => 'The subject code must be a string.',
            'subject_code.max' => 'The subject code must not exceed 255 characters.',
            'semester.required' => 'The semester field is required.',
            'description.string' => 'The description must be a string.',
            'credits.required' => 'The credits field is required.',
            'credits.numeric' => 'The credits must be a number.',
            'faculty_id.required' => 'The faculty field is required.',
            'faculty_id.exists' => 'The selected faculty is invalid.'
        ]);

        // Update slug when subject name or code changes
        $baseSlug = \Illuminate\Support\Str::slug($validated['subject_name'] . '-' . $validated['subject_code']);
        $validated['slug'] = $baseSlug;
        
        // Ensure slug uniqueness
        $count = 1;
        while (Subject::where('slug', $validated['slug'])->where('id', '!=', $subject->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $count++;
        }

        if ($subject->update($validated)) {
            return redirect()->route('admin.subjects.index')
                ->with('success', 'Subject updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update Subjects');
        }
    }

    public function destroy(Subject $subject)
    {
        try {
            $subject->delete();
            return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete subject. Please try again.');
        }
    }

    public function getSubjectsByFaculty($facultyParam)
    {
        // Check if input is a slug or an ID (for backward compatibility)
        if (is_numeric($facultyParam)) {
            $subjects = Subject::where('faculty_id', $facultyParam)->get();
        } else {
            // Find faculty by slug
            $faculty = Faculty::where('slug', $facultyParam)->first();
            if ($faculty) {
                $subjects = Subject::where('faculty_id', $faculty->id)->get();
            } else {
                $subjects = collect(); // Return empty collection if faculty not found
            }
        }
        
        // Transform the subjects to include both IDs and slugs
        $transformedSubjects = $subjects->map(function ($subject) {
            return [
                'id' => $subject->id,
                'subject_name' => $subject->subject_name,
                'subject_code' => $subject->subject_code,
                'slug' => $subject->slug
            ];
        });
        
        return response()->json($transformedSubjects);
    }

    public function getSubjectsByFacultyId($facultySlug)
    {
        // Find faculty by slug
        $faculty = Faculty::where('slug', $facultySlug)->first();
        
        if (!$faculty) {
            return response()->json([]);
        }
        
        $subjects = Subject::where('faculty_id', $faculty->id)->get();
        
        // Transform the subjects to include both IDs and names with code
        $transformedSubjects = $subjects->map(function ($subject) {
            return [
                'id' => $subject->id,
                'subject_name' => $subject->subject_name,
                'subject_code' => $subject->subject_code,
                'slug' => $subject->slug
            ];
        });
        
        return response()->json($transformedSubjects);
    }
}
