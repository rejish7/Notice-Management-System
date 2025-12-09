<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(10);
        return view('backends.newsletters.index', compact('subscribers'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter_subscribers,email',
        ]);

        NewsletterSubscriber::create([
            'email' => $request->email,
            'subscribed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Subscribed successfully!');
    }

    public function destroy(NewsletterSubscriber $newsletterSubscriber)
    {
        try {
            $newsletterSubscriber->delete();

            return redirect()->route('admin.newsletter-subscribers.index')
                ->with('success', 'Subscriber deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete subscriber. Please try again.');
        }
    }
}
