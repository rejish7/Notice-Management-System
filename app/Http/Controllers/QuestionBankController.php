<?php

namespace App\Http\Controllers;

use App\Models\QuestionBank;
use App\Models\Faculty;
use App\Models\Subject;
use App\Models\Setting;
use App\Models\Ad;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class QuestionBankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = QuestionBank::query();
    
        // For frontend, only show active question banks
        if (!request()->is('admin*')) {
            $query->where('status', 1);
        }
        
        // Apply filters using slugs for frontend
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
    
        $questionBanks = $query->latest()->get();
    
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $settings = Setting::first();

            $faculties = Faculty::all();
            
            // Get subjects based on selected faculty (if any)
            $subjects = Subject::where(function($query) use ($request) {
                if ($request->filled('faculty')) {
                    $faculty = Faculty::where('slug', $request->faculty)->first();
                    if ($faculty) {
                        $query->where('faculty_id', $faculty->id);
                    }
                }
            })->get();
    
            return view('frontend.questionbank.question-bank', compact('questionBanks', 'settings', 'faculties', 'subjects', 'ads'));
        }

        return view('backends.questionbank.index', compact('questionBanks'));
    }

    /**     
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::all();
        $subjects = Subject::all();
        return view('backends.questionbank.create', compact('faculties', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'university' => 'required|in:TU',
            'faculty_id' => 'required|exists:faculties,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_type' => 'required|string|max:255',
            'exam_year' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'description' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'status' => 'nullable|boolean',
        ]);

        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (QuestionBank::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle file upload
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('question_banks', 'public');
            $validated['document'] = $documentPath;
        }

        // Set default values for optional fields
        $validated['status'] = $request->has('status') ? true : false;

        $questionBank = QuestionBank::create($validated);

        if ($questionBank) {
            return redirect()->route('admin.question-bank.index')->with('success', 'Question paper added successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to add question paper. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(QuestionBank $questionBank)
    {
        // Get related question papers (same subject or faculty)
        $relatedQuestions = QuestionBank::where('id', '!=', $questionBank->id)
            ->where(function($query) use ($questionBank) {
                $query->where('subject_id', $questionBank->subject_id)
                    ->orWhere('faculty_id', $questionBank->faculty_id);
            })
            ->latest()
            ->limit(5)
            ->get();

        return view('backends.questionbank.show', compact('questionBank', 'relatedQuestions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionBank $questionBank)
    {
        $faculties = Faculty::all();
        $subjects = Subject::all();
        return view('backends.questionbank.edit', compact('questionBank', 'faculties', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionBank $questionBank)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'university' => 'required|in:TU',
            'faculty_id' => 'required|exists:faculties,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_type' => 'required|string|max:255',
            'exam_year' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'description' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'status' => 'nullable|boolean',
            'remove_document' => 'nullable|boolean',
        ]);

        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (QuestionBank::where('slug', $validated['slug'])->where('id', '!=', $questionBank->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle document removal
        if (isset($validated['remove_document']) && $validated['remove_document'] && $questionBank->document) {
            Storage::disk('public')->delete($questionBank->document);
            $questionBank->document = null;
        }

        // Handle file upload
        if ($request->hasFile('document')) {
            // Delete old file if exists
            if ($questionBank->document) {
                Storage::disk('public')->delete($questionBank->document);
            }
            $documentPath = $request->file('document')->store('question_banks', 'public');
            $validated['document'] = $documentPath;
        }

        // Set default values for optional fields
        $validated['status'] = $request->has('status') ? true : false;

        // Remove non-fillable fields
        unset($validated['remove_document']);

        if ($questionBank->update($validated)) {
            return redirect()->route('admin.question-bank.index')->with('success', 'Question paper updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update question paper. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionBank $questionBank)
    {
        try {
            // Delete document file if exists
            if ($questionBank->document) {
                Storage::disk('public')->delete($questionBank->document);
            }

            $questionBank->delete();
            return redirect()->route('admin.question-bank.index')->with('success', 'Question paper deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete question paper. Please try again.');
        }
    }

    /**
     * Display the details of a question paper.
     */
    public function details(QuestionBank $questionBank)
    {
        // Only show published question banks
        if (!$questionBank->status) {
            abort(404);
        }
        
        $ads = Ad::valid()->get();
        $settings = Setting::first();
        
        // Get related question banks from same faculty and subject (only published ones)
        $relatedQuestions = QuestionBank::where('faculty_id', $questionBank->faculty_id)
            ->where('subject_id', $questionBank->subject_id)
            ->where('id', '!=', $questionBank->id)
            ->where('status', 1)  // Only show published related questions
            ->take(5)
            ->get();

        return view('frontend.questionbank.details', compact('questionBank','settings','relatedQuestions', 'ads'));
    }   
}







