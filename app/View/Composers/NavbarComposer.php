<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Category;

class NavbarComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $categories = Category::active()
            ->ordered()
            ->limit(6) // Limit to 6 categories for navbar
            ->get();

        $view->with('navbarCategories', $categories);
    }
}