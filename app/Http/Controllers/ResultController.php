<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Ad;
use App\Models\Setting;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResultController extends Controller
{
    public function index(Request $request)
    {       
        $query = Result::query();

        // Filter by faculty
        if ($request->has('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }

        // Filter by exam type
        if ($request->has('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        // Filter by year
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        // Filter by semester
        if ($request->has('semester')) {
            $query->where('semester', $request->semester);
        }

        $results = $query->latest()->get();

        // For frontend view
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $settings = Setting::first();

            $faculties = Faculty::all();
            return view('frontend.results.results', compact('results','settings', 'ads', 'faculties'));
        }

        // For admin view
        return view('backends.results.index', compact('results'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        return view('backends.results.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'faculty_id' => 'nullable|exists:faculties,id',
            'exam_type' => 'required|string|max:100',
            'year' => 'required|string|max:4|min:4',
            'semester' => 'nullable|string|max:50',
            'result_date' => 'required|date|before_or_equal:today',
            'document' => 'nullable|file|mimes:pdf,xlsx,xls|max:5120',
            'external_url' => 'nullable|url|max:255',
            'status' => 'boolean'
        ]);

        try {
            // Generate slug from title
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
            
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $validated['slug'];
            while (Result::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count++;
            }

            if ($request->hasFile('document')) {
                $filePath = $request->file('document')->store('results', 'public');
                $validated['document'] = $filePath;
            }

            $validated['status'] = $request->boolean('status', true);

            if (Result::create($validated)) {
                return redirect()->route('admin.results.index')
                    ->with('success', 'Result information created successfully.');
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to create result information. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create result information. Please try again.')
                ->withInput();
        }
    }

    public function edit(Result $result)
    {
        $faculties = Faculty::all();
        return view('backends.results.edit', compact('result', 'faculties'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'faculty_id' => 'nullable|exists:faculties,id',
            'exam_type' => 'required|string|max:100',
            'year' => 'required|string|max:4|min:4',
            'semester' => 'nullable|string|max:50',
            'result_date' => 'required|date|before_or_equal:today',
            'document' => 'nullable|file|mimes:pdf,xlsx,xls|max:5120',
            'external_url' => 'nullable|url|max:255',
            'status' => 'boolean'
        ]);

        try {
            // Generate slug from title
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
            
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $validated['slug'];
            while (Result::where('slug', $validated['slug'])->where('id', '!=', $result->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count++;
            }

            if ($request->hasFile('document')) {
                if ($result->document) {
                    Storage::disk('public')->delete($result->document);
                }
                $filePath = $request->file('document')->store('results', 'public');
                $validated['document'] = $filePath;
            }

            $validated['status'] = $request->boolean('status', true);

            if ($result->update($validated)) {
                return redirect()->route('admin.results.index')
                    ->with('success', 'Result information updated successfully.');
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to update result information. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update result information. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Result $result)
    {
        try {
            // Delete document file if exists
            if ($result->document) {
                Storage::disk('public')->delete($result->document);
            }

            $result->delete();
            return redirect()->route('admin.results.index')->with('success', 'Result information deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete result information. Please try again.');
        }
    }

    public function show(Result $result)
    {
        // For frontend view
        if (!request()->is('admin*')) {
            $ads = Ad::valid()->get();
            $faculties = Faculty::all();

            return view('frontend.results.results', compact('result', 'ads','faculties'));
        }

        // For admin view
        return view('backends.results.show', compact('result'));
    }

public function details(Result $result)
    {
        
            if (!request()->is('admin*')) {
                $settings = Setting::first();

                $ads = Ad::valid()->get();
                $faculties = Faculty::all();
                $relatedResults = Result::where('faculty_id', $result->faculty_id)
                    ->where('id', '!=', $result->id)
                    ->latest()
                    ->take(5)
                    ->get();

                return view('frontend.results.details', compact('result', 'ads','settings', 'faculties', 'relatedResults'));
            }

    }
}