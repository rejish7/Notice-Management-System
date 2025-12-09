<?php

namespace App\Http\Controllers;
use App\Models\Ad;
use App\Models\Admission;
use App\Models\Faculty;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if request is from admin area
        if (request()->is('admin*')) {
            $admissions = Admission::latest()->paginate(10);
            $settings = Setting::first();

            return view('backends.admission.index', compact('admissions','settings'));
        }

        // For frontend
        $query = Admission::query();

        // Apply faculty filter
        if ($request->has('faculty_id') && !empty($request->faculty_id)) {
            $query->where('faculty_id', $request->faculty_id);
        }

        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            if ($request->status === 'open') {
                $query->where('end_date', '>=', now());
            } elseif ($request->status === 'closed') {
                $query->where('end_date', '<', now());
            }
        }

        $admissions = $query->latest()->paginate(10);
        $faculties = Faculty::all();
        $ads = Ad::valid()->get();

        return view('frontend.admission.admission', compact('admissions', 'faculties', 'ads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::all();
        return view('backends.admission.create', compact('faculties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'faculty_id' => 'nullable|exists:faculties,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'application_fee' => 'nullable|numeric',
            'website' => 'nullable|url|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'status' => 'boolean',
        ]);

        // Set university as TU
        $validated['university'] = 'TU';
        
        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Admission::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('admissions', 'public');
            $validated['attachment'] = $attachmentPath;
        }

        $admission = Admission::create($validated);

        if ($admission) {
            return redirect()->route('admin.admission.index')->with('success', 'Admission notice created successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create admission notice. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Admission $admission)
    {
        // For frontend view
        if (!request()->is('admin*')) {
            $faculties = Faculty::all();
            $ads = Ad::valid()->get();
            $relatedAdmissions = Admission::where('id', '!=', $admission->id)
                ->where(function($query) use ($admission) {
                    $query->where('faculty_id', $admission->faculty_id)
                        ->orWhere('university', 'like', '%' . $admission->university . '%');
                })
                ->latest()
                ->limit(5)
                ->get();
            return view('frontend.admission.admission', compact('admission', 'relatedAdmissions', 'ads', 'faculties'));
        }

        // For admin view
        $relatedAdmissions = Admission::where('id', '!=', $admission->id)
            ->where(function($query) use ($admission) {
                $query->where('faculty_id', $admission->faculty_id)
                    ->orWhere('university', 'like', '%' . $admission->university . '%');
            })
            ->latest()
            ->limit(5)
            ->get();
        return view('backends.admission.show', compact('admission', 'relatedAdmissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admission $admission)
    {
        $faculties = Faculty::all();
        return view('backends.admission.edit', compact('admission', 'faculties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'faculty_id' => 'nullable|exists:faculties,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'application_fee' => 'nullable|numeric',
            'website' => 'nullable|url|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'status' => 'boolean',
            'remove_attachment' => 'nullable|boolean',
        ]);

        // Set university as TU
        $validated['university'] = 'TU';
        
        // Generate slug from title
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        
        // Ensure slug uniqueness
        $count = 1;
        $originalSlug = $validated['slug'];
        while (Admission::where('slug', $validated['slug'])->where('id', '!=', $admission->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Handle attachment removal
        if (isset($validated['remove_attachment']) && $validated['remove_attachment'] && $admission->attachment) {
            Storage::disk('public')->delete($admission->attachment);
            $admission->attachment = null;
        }

        // Handle file upload
        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($admission->attachment) {
                Storage::disk('public')->delete($admission->attachment);
            }
            $attachmentPath = $request->file('attachment')->store('admissions', 'public');
            $validated['attachment'] = $attachmentPath;
        }

        // Remove non-fillable fields
        unset($validated['remove_attachment']);

        if ($admission->update($validated)) {
            return redirect()->route('admin.admission.index')->with('success', 'Admission notice updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update admission notice. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admission $admission)
    {
        try {
            // Delete attachment file if exists
            if ($admission->attachment) {
                Storage::disk('public')->delete($admission->attachment);
            }

            $admission->delete();
            return redirect()->route('admin.admission.index')->with('success', 'Admission notice deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete admission notice. Please try again.');
        }
    }

    public function details(Admission $admission)
    {
        $ads = Ad::valid()->get();
        $settings = Setting::first();

        // Get related admissions from same faculty
        $relatedAdmissions = Admission::where('faculty_id', $admission->faculty_id)
            ->where('id', '!=', $admission->id)
            ->take(5)
            ->get();

        return view('frontend.admission.details', compact('admission', 'relatedAdmissions','settings', 'ads'));
    }
}