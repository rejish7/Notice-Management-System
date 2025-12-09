<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::latest()->get();
        return view('backends.faculties.index', compact('faculties'));
    }

    public function create()
    {   
        return view('backends.faculties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:faculties,slug',
            'description' => 'nullable|string',
            'syllabus' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
         ],
        [
            'name.required' => 'The faculty name is required.',
            'name.string' => 'The faculty name must be a string.',
            'name.max' => 'The faculty name must not exceed 255 characters.',
            'slug.string' => 'The slug must be a string.',  
            'description.string' => 'The description must be a string.',
            'logo.image' => 'The logo must be an image.',
            'logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif.',
            'logo.max' => 'The logo must not be greater than 2MB.',
            'status.boolean' => 'The status must be a boolean value.'
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('faculties', 'public');
        }

        $validated['status'] = $request->status ?? true;
        
        // Generate slug from faculty name
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Faculty::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        $faculty = Faculty::create($validated);
        if ($faculty) {
            return redirect()->route('admin.faculties.index')->with('success', 'Faculty created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create Faculty');
        }
    }

    public function show(Faculty $faculty)
    {
        return view('backends.faculties.show', compact('faculty'));
    }

    public function edit(Faculty $faculty)
    {
        return view('backends.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'slug' => 'nullable|string|max:255|unique:faculties,slug',
            'syllabus' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
        ], [
            'name.required' => 'The faculty name is required.',
            'name.string' => 'The faculty name must be a string.',
            'name.max' => 'The faculty name must not exceed 255 characters.',
            'slug.string' => 'The slug must be a string.',  
            'description.string' => 'The description must be a string.',
            'logo.image' => 'The logo must be an image.',
            'logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif.',
            'logo.max' => 'The logo must not be greater than 2MB.',
            'status.boolean' => 'The status must be a boolean value.'
        ]);

        if ($request->hasFile('logo')) {
            if ($faculty->logo) {
                Storage::disk('public')->delete($faculty->logo);
            }
            $validated['logo'] = $request->file('logo')->store('faculties', 'public');
        }

        $validated['status'] = $request->status ?? true;

        if ($faculty->update($validated)) {
            return redirect()->route('admin.faculties.index')->with('success', 'Faculty updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update Faculty');
        }
    }

    public function destroy(Faculty $faculty)
    {
        try {
            // Delete logo file if exists
            if ($faculty->logo) {
                Storage::disk('public')->delete($faculty->logo);
            }

            $faculty->delete();
            return redirect()->route('admin.faculties.index')->with('success', 'Faculty deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete faculty. Please try again.');
        }
    }

    /**
     * Get faculty data by slug for AJAX requests.
     *
     * @param string $facultySlug
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFacultyById($facultySlug)
    {
        $faculty = Faculty::where('slug', $facultySlug)->first();
        
        if (!$faculty) {
            return response()->json(['error' => 'Faculty not found'], 404);
        }
        
        return response()->json([
            'id' => $faculty->id,
            'name' => $faculty->name,
            'syllabus' => $faculty->syllabus,
            'slug' => $faculty->slug,
        ]);
    }
}