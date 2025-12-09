<?php

namespace App\Http\ViewComposers;

use App\Models\Notice;
use Illuminate\View\View;

class LatestNoticeComposer
{
    public function compose(View $view)
    {
        $latestNotice = Notice::active()
            ->notExpired()
            ->latest()
            ->first();
            
        // Get featured notices for marquee
        $featuredNotices = Notice::active()
            ->notExpired()
            ->where(function($query) {
                $query->where('type', 'important')
                      ->orWhere('type', 'featured');
            })
            ->latest()
            ->take(5)
            ->get();

        $view->with([
            'latestNotice' => $latestNotice,
            'featuredNotices' => $featuredNotices
        ]);
    }
}