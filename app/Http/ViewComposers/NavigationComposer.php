<?php

namespace App\Http\ViewComposers;

use App\Models\Page;
use Illuminate\View\View;

class NavigationComposer
{
    public function compose(View $view)
    {
        $navigationPages = Page::where('show_in_menu', true)
            ->where('status', true)
            ->orderBy('display_order')
            ->get();

        $view->with('navigationPages', $navigationPages);
    }
}