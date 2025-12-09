<?php

namespace App\Http\Controllers;

use App\Models\Advertise;
use Illuminate\Http\Request;

class AdvertiseController extends Controller
{
    public function frontendindex()
    {
        $site_email = config('settings.site_email');
        $site_phone = config('settings.site_phone');
        return view('frontend.advertise.advertise', compact('site_email', 'site_phone'));
    }
    
    public function index()
    {
        $advertises = Advertise::latest()->paginate(10);
        return view('backends.advertise.index', compact('advertises'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string'
        ]);

        try {
            Advertise::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message
            ]);

            return redirect()->back()->with('success', 'Your advertising inquiry has been submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }


    public function show($id)
    {
        $advertise = Advertise::findOrFail($id);
        return view('backends.advertise.show', compact('advertise'));
    }

    public function destroy($id)
    {
        try {
            $advertise = Advertise::findOrFail($id);
            $advertise->delete();
            return redirect()->route('admin.advertise.index')->with('success', 'Advertising inquiry deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
