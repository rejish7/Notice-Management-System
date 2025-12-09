<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->get();
        return view('backends.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('backends.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages',
            'content' => 'required',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'integer',
            'show_in_menu' => 'boolean'
        ], [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must not exceed 255 characters',
            'slug.required' => 'Slug field is required',
            'slug.unique' => 'Slug must be unique',
            'content.required' => 'Content field is required',
            'featured_image.image' => 'Featured image must be an image',
            'featured_image.mimes' => 'Featured image must be a file of type: jpeg, png, jpg, gif',
            'featured_image.max' => 'Featured image must not be greater than 2MB'
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('pages', 'public');
            $validated['featured_image'] = $path;
        }

        $page = Page::create($validated);
        if ($page) {
            return redirect()->route('admin.pages.index')->with('success', 'Page created successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to create Page');
        }
    }

    public function show(Page $page)
    {
        return view('backends.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        return view('backends.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug,' . $page->id,
            'content' => 'required',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'integer',
            'show_in_menu' => 'boolean',
            'remove_featured_image' => 'nullable|boolean'
        ]);

        // Handle featured image removal
        if (isset($validated['remove_featured_image']) && $validated['remove_featured_image'] && $page->featured_image) {
            Storage::disk('public')->delete($page->featured_image);
            $page->featured_image = null;
        }

        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($page->featured_image) {
                Storage::disk('public')->delete($page->featured_image);
            }
            $path = $request->file('featured_image')->store('pages', 'public');
            $validated['featured_image'] = $path;
        }

        // Remove non-fillable fields
        unset($validated['remove_featured_image']);

        if ($page->update($validated)) {
            return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to Update Page');
        }
    }

    public function destroy(Page $page)
    {
        if ($page->featured_image) {
            Storage::disk('public')->delete($page->featured_image);
        }
        
        if ($page->delete()) {
            return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to Delete Page');
        }
    }

    /**
     * Display the specified page on frontend.
     */
    public function frontendShow($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.pages.show', compact('page'));
    }

    /**
     * Display privacy policy page.
     */
    public function privacyPolicy()
    {
        $page = Page::where('slug', 'privacy-policy')
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.pages.show', compact('page'));
    }
}
