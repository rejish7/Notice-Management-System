<?php

namespace App\Http\Controllers;
use App\Models\Notice;
use App\Models\Ad;
use App\Models\Entrance;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class AdminController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $this->middleware(['auth:admin']);
    }

    public function index(): \Illuminate\View\View
    {
        $settings = \App\Models\Setting::first();

        $recentNotices = Notice::with('faculty')
            ->latest()
            ->take(5)
            ->get();

        $recentAds = Ad::latest()
            ->take(5)
            ->get();

        $recentEntrances = Entrance::latest()
            ->take(5)
            ->get();

        $noticeCategories = Notice::select('type')
            ->distinct()
            ->pluck('type');

        return view('backends.auth.dashboard', compact(
            'settings',
            'recentNotices',
            'recentAds',
            'recentEntrances',
            'noticeCategories'
        ));
    }    
    
    
    
    public function showProfile()
    {
        $admin = Auth::guard('admin')->user();
        return view('backends.settings.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . Auth::guard('admin')->id(),
            'password' => 'nullable|string|min:8',
        ]);

        $admin = Admin::findOrFail(Auth::guard('admin')->id());
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        
        if ($request->filled('password')) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->back()->with('success', 'Profile updated successfully');
    }
}
