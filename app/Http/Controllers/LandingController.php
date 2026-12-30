<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Theme;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $viewerTier = Package::viewerTier(request()->user());
        $categories = Category::withCount(['themes' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $featuredThemes = Theme::with(['category', 'package'])
            ->active()
            ->where('is_featured', true)
            ->orderByDesc('views_count')
            ->take(8)
            ->get();

        $allPreviewThemes = Theme::with(['category', 'package'])
            ->active()
            ->orderByDesc('is_featured')
            ->orderByDesc('views_count')
            ->get();

        $packages = Package::whereIn('slug', array_keys(Package::tiers()))
            ->orderBy('sort_order')
            ->get();

        $testimonials = Testimonial::latest()->get();
        $faqs = Faq::orderBy('sort_order')->get();

        $stats = [
            'themes_count' => Theme::active()->count(),
            'categories_count' => $categories->count(),
            'packages_count' => $packages->count(),
            'rating' => 'Mobile-First',
        ];

        $likedThemeIds = session('liked_themes', []);

        return view('landing', compact(
            'viewerTier',
            'categories',
            'featuredThemes',
            'allPreviewThemes',
            'packages',
            'testimonials',
            'faqs',
            'stats',
            'likedThemeIds'
        ));
    }
}
