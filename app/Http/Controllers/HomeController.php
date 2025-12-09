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

class HomeController extends Controller
{
    /**
     * Constructor to handle authentication for protected methods
     */
    public function __construct()
    {
        // Using middleware via constructor would be ideal, but we'll check in each method instead
    }
    
    /**
     * Display the main homepage.
     */
    public function index(): View|\Illuminate\Http\RedirectResponse
    {
        // Check for authentication
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }
        
        // Get settings
        $settings = Setting::first();
        
        // Get ads for different sections
        $ads = Ad::valid()->get();
        
        // Get faculties and subjects for the dropdowns
        $faculties = Faculty::all();
        $subjects = Subject::all();
        
        // Get resource data
        $results = Result::where('status', true)->latest()->take(10)->get();
        $admissions = Admission::where('status', true)->latest()->take(10)->get();
        $entrances = Entrance::where('status', true)->latest()->take(10)->get();
        
        // Get syllabus data - fetch only active syllabi
        $syllabus = Syllabus::with('faculty')
            ->where('is_active', true)
            ->get();
            
        // Get faculties that have active syllabi
        $facultiesWithSyllabus = Faculty::whereHas('syllabi', function($query) {
            $query->where('is_active', true);
        })->get();
        
        // Resource buttons for the homepage
        $resourceButtons = [
            [
                'id' => 'questionbankmodal',
                'icon' => 'fa-regular fa-circle-question',
                'title' => 'Question Bank',
                'description' => 'Access previous year questions and practice materials.'
            ],
            [
                'id' => 'syllabusmodal',
                'icon' => 'fa-solid fa-list-check',
                'title' => 'Syllabus',
                'description' => 'Download updated course syllabus for all faculties.'
            ],
            [
                'id' => 'notesmodal',
                'icon' => 'fa-regular fa-clipboard',
                'title' => 'Notes',
                'description' => 'Get comprehensive study notes for all subjects.'
            ],
            [
                'id' => 'admissionmodal',
                'icon' => 'fa-regular fa-address-card',
                'title' => 'Admission Links',
                'description' => 'Find direct links to admission portals and forms.'
            ],
            [
                'id' => 'entrancemodal',
                'icon' => 'fa-solid fa-magnifying-glass',
                'title' => 'Entrance Form',
                'description' => 'Apply for university entrance examinations online.'
            ],
            [
                'id' => 'resultmodal',
                'icon' => 'fa-solid fa-fingerprint',
                'title' => 'Check Result',
                'description' => 'View and download your examination results.'
            ]
        ];
        
        // Prepare data for the view
        $data = [
            'settings' => $settings,
            'ads' => $ads,
            'faculties' => $faculties,
            'subjects' => $subjects,
            'results' => $results,
            'admissions' => $admissions,
            'entrances' => $entrances,
            'syllabus' => $syllabus,
            'facultiesWithSyllabus' => $facultiesWithSyllabus,
            'resourceButtons' => $resourceButtons,
            'banners' => Ad::where('position', 'sidebar')->take(3)->get(),
            'questionBanks' => QuestionBank::latest()->take(3)->get(),
            'notes' => Note::latest()->take(3)->get(),
        ];

        return view('frontend.welcome', $data);
    }

    /**
     * Display the contact page.
     */
    /**
     * Display the registration page.
     */
    public function register(): View
    {
        return view('frontend.register');
    }
    
    /**
     * Display the login page.
     */
    public function login(): View|\Illuminate\Http\RedirectResponse
    {
        // If already logged in, redirect to home
        if (session()->has('user_id')) {
            return redirect()->route('home');
        }
        
        return view('frontend.login');
    }

    /**
     * Process the registration form.
     */
    public function processRegistration(\Illuminate\Http\Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        // Check if the user is already registered
        $existingUser = \App\Models\Userdata::where('email', $validated['email'])
            ->orWhere('phone', $validated['phone'])
            ->first();

        if ($existingUser) {
            return redirect()->route('home')->with('success', 'You are already registered with us!');
        }

        // Create new user data record with hashed password
        $userdata = \App\Models\Userdata::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);        // Redirect with success message
        return redirect()->route('home')->with('success', 'Registration successful!');
    }
    
    /**
     * Process the login form.
     */
    public function processLogin(\Illuminate\Http\Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Find user by email
        $user = \App\Models\Userdata::where('email', $validated['email'])->first();

        // Check if user exists
        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email address.',
            ])->withInput($request->only('email'));
        }

        // Verify password
        if (!$user->password || !\Illuminate\Support\Facades\Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'The provided password is incorrect.',
            ])->withInput($request->only('email'));
        }
        
        // Set user as logged in
        session(['user_id' => $user->id]);
        session(['user_name' => $user->name]);
        session(['user_email' => $user->email]);
        
        // Redirect to home with success message
        return redirect()->route('home')->with('success', 'Login successful!');
    }
    
}