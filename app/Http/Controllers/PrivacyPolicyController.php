<?php

namespace App\Http\Controllers;

use  App\Models\Setting;
use  App\Models\Ad;
class PrivacyPolicyController extends Controller
{
    public function show()
    {
        $policy = config('content.privacy_policy');
        $settings = Setting::first();
        $ads = Ad::valid()->get();
        
        return view('frontend.privacy-policy.privacy-policy', [
            'policy' => $policy,
            'settings' => $settings,
            'ads' => $ads
        ]);
    }
}
