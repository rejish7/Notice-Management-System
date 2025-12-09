<?php

namespace App\Http\Controllers;

use App\Models\Syllabus;
use App\Models\Faculty;
use App\Models\Subject;
use App\Models\Ad;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class SyllabusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facultySlug = request('faculty');
        $query = Syllabus::with(['faculty', 'subject'])->active();
        
        // If faculty slug is provided, filter syllabi by that faculty
        if ($facultySlug) {
            $faculty = Faculty::where('slug', $facultySlug)->first();
            
            if ($faculty) {
                $query->where('faculty_id', $faculty->id);
            }
        }
        
        // Get syllabi sorted by faculty, semester, and subject
        $syllabi = $query->orderBy('faculty_id')
                        ->orderBy('semester')
                        ->orderBy('subject_id')
                        ->get();
        
        // For frontend view
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $settings = Setting::first();
            $faculties = Faculty::all();
            
            return view('frontend.syllabus.syllabus', compact('syllabi', 'faculties', 'ads', 'settings', 'facultySlug'));
        }
        
        // For admin view
        return view('backends.syllabus.index', compact('syllabi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::all();
        
        // Get the faculty ID from the request or use the first faculty as default
        $facultyId = request('faculty_id', null);
        $defaultFaculty = $facultyId ? Faculty::find($facultyId) : $faculties->first();
        
        // Get subjects based on the selected faculty if it exists
        $subjects = $defaultFaculty 
            ? $defaultFaculty->subjects 
            : collect();
            
        // Get syllabi from the selected faculty if it exists
        $facultySyllabi = $defaultFaculty 
            ? $defaultFaculty->syllabi()->orderBy('semester')->get() 
            : collect();
            
        // Group the syllabi by semester for organized display
        $groupedSyllabi = $facultySyllabi->groupBy('semester')->sortKeys();
        
        return view('backends.syllabus.create', compact('faculties', 'subjects', 'defaultFaculty', 'groupedSyllabi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(Syllabus::$rules);

        // Get course_code from subject if needed
        $subject = Subject::find($validated['subject_id']);
        $courseCode = $subject ? $subject->subject_code : 'DEFAULT';

        $data = [
            'faculty_id' => $validated['faculty_id'],
            'subject_id' => $validated['subject_id'],
            'university_name' => 'TU', // Always set to TU
            'description' => $validated['description'],
            'semester' => $validated['semester'],
            'academic_year' => $validated['academic_year'],
            'is_active' => $request->has('is_active') ? true : false,
            'course_code' => $courseCode,
        ];
        
        // Generate slug if not provided
        if (empty($request->slug)) {
            $subject = Subject::find($validated['subject_id']);
            $subjectName = $subject ? $subject->subject_name : '';
            $title = $subjectName . ' ' . $validated['semester'] . ' ' . $validated['academic_year'];
            $baseSlug = \Illuminate\Support\Str::slug($title);
            $data['slug'] = $baseSlug;
            
            // Ensure slug uniqueness
            $count = 1;
            while (Syllabus::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $baseSlug . '-' . $count++;
            }
        } else {
            $data['slug'] = \Illuminate\Support\Str::slug($request->slug);
        }

        // Handle file upload
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $path = $file->store('syllabi', 'public');
            $data['document'] = $path;
        }

        if (Syllabus::create($data)) {
            // If syllabus name was selected in the form, update the faculty's syllabus field
            if ($request->has('syllabus') && !empty($request->syllabus)) {
                $faculty = Faculty::find($validated['faculty_id']);
                if ($faculty) {
                    $faculty->syllabus = $request->syllabus;
                    $faculty->save();
                }
            }
            
            return redirect()->route('admin.syllabus.index')->with('success', 'Syllabus created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create syllabus. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Syllabus $syllabu)
    {
        // Get related syllabi (from same faculty)
        $relatedSyllabi = Syllabus::where('id', '!=', $syllabu->id)
            ->where('faculty_id', $syllabu->faculty_id)
            ->where('is_active', true)
            ->latest()
            ->limit(5)
            ->get();

        return view('backends.syllabus.show', compact('syllabu', 'relatedSyllabi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Syllabus $syllabu)
    {
        $faculties = Faculty::all();
        $subjects = Subject::where('faculty_id', $syllabu->faculty_id)->get();

        return view('backends.syllabus.edit', compact('syllabu', 'faculties', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Syllabus $syllabu)
    {
        $validated = $request->validate(Syllabus::$rules);

        $data = [
            'faculty_id' => $validated['faculty_id'],
            'subject_id' => $validated['subject_id'],
            'university_name' => 'TU', // Always set to TU
            'description' => $validated['description'],
            'semester' => $validated['semester'],
            'academic_year' => $validated['academic_year'],
            'is_active' => $request->has('is_active') ? true : false,
        ];

        // Generate slug if not provided
        if (empty($request->slug)) {
            $subject = Subject::find($validated['subject_id']);
            $subjectName = $subject ? $subject->subject_name : '';
            $title = $subjectName . ' ' . $validated['semester'] . ' ' . $validated['academic_year'];
            $baseSlug = \Illuminate\Support\Str::slug($title);
            $data['slug'] = $baseSlug;
            
            // Ensure slug uniqueness
            $count = 1;
            while (Syllabus::where('slug', $data['slug'])->where('id', '!=', $syllabu->id)->exists()) {
                $data['slug'] = $baseSlug . '-' . $count++;
            }
        } else {
            $data['slug'] = \Illuminate\Support\Str::slug($request->slug);
        }

        // Handle document removal if requested
        if ($request->has('remove_document') && $syllabu->document) {
            Storage::disk('public')->delete($syllabu->document);
            $data['document'] = null;
        }
        // Handle file upload
        elseif ($request->hasFile('file') && $request->file('file')->isValid()) {
            // Delete old file if exists
            if ($syllabu->document) {
                Storage::disk('public')->delete($syllabu->document);
            }
            
            $file = $request->file('file');
            $path = $file->store('syllabi', 'public');
            $data['document'] = $path;
        }

        if ($syllabu->update($data)) {
            return redirect()->route('admin.syllabus.index')->with('success', 'Syllabus updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update syllabus. Please try again.');
        }
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Syllabus $syllabu)
    {
        try {
            if ($syllabu->document) {
                Storage::disk('public')->delete($syllabu->document);
            }
            
            $syllabu->delete();
            return redirect()->route('admin.syllabus.index')
                ->with('success', 'Syllabus deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete syllabus: ' . $e->getMessage());
        }
    }

    /**
     * Display the details of the specified syllabus.
     */
    public function details($slug)
    {
        $syllabus = Syllabus::where('slug', $slug)->firstOrFail();
        $ads = Ad::valid()->get();
        $settings = Setting::first();
        
        // Get faculty ID from the syllabus parameter
        $facultyId = $syllabus->faculty_id;
        
        // Get related syllabi from the same faculty
        $relatedSyllabi = Syllabus::where('faculty_id', $facultyId)
            ->where('id', '!=', $syllabus->id)
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get();
            
        // Only get syllabi for the requested faculty, sorted by semester
        $facultySyllabi = Syllabus::where('faculty_id', $facultyId)
            ->where('is_active', true)
            ->orderBy('semester')
            ->get();
            
        // Group the syllabi by semester for organized display
        $groupedSyllabi = $facultySyllabi->groupBy('semester')->sortKeys();
        
        return view('frontend.syllabus.details', compact('syllabus', 'settings', 'facultyId', 'relatedSyllabi', 'groupedSyllabi', 'ads'));
    }

    /**
     * Get subjects by faculty ID for AJAX requests.
     */
    public function getSubjectsByFaculty($facultySlug)
    {
        $faculty = Faculty::where('slug', $facultySlug)->first();
        
        if (!$faculty) {
            return response()->json([]);
        }
        
        $subjects = Subject::where('faculty_id', $faculty->id)->get();
        return response()->json($subjects);
    }

    /**
     * Get syllabi by faculty ID for AJAX requests.
     */
    public function getSyllabiByFaculty($facultySlug)
    {
        $faculty = Faculty::where('slug', $facultySlug)->first();
        
        if (!$faculty) {
            return response()->json([]);
        }
        
        $syllabi = $faculty->syllabi()->orderBy('semester')->get();
        
        // Group the syllabi by semester for organized display
        $groupedSyllabi = $syllabi->groupBy('semester')->sortKeys();
        
        return response()->json([
            'syllabi' => $syllabi,
            'groupedSyllabi' => $groupedSyllabi
        ]);
    }

    /**
     * Select faculty view.
     */
    public function selectfaculty():View
    {
        $facultySlug = request('faculty_id');
        $faculty = Faculty::where('slug', $facultySlug)->first();
        
        $syllabus = collect();
        if ($faculty) {
            $syllabus = Syllabus::where('faculty_id', $faculty->id)
                ->where('is_active', true)
                ->orderBy('semester')
                ->get();
                
            $subjects = Subject::where('faculty_id', $faculty->id)->get();
        } else {
            $subjects = collect();
        }
        
        $faculties = Faculty::all();
        
        return view('backends.syllabus.select', compact('syllabus', 'faculties', 'subjects'));
    }
}