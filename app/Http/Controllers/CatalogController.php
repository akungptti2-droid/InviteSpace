<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;
use App\Models\Theme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['themes' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $viewerTier = Package::viewerTier($request->user());
        $packages = Package::whereIn('slug', array_keys(Package::tiers()))->orderBy('sort_order')->get();

        $query = Theme::with(['category', 'package'])->active();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('couple_names', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categorySlug = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($tone = $request->query('tone')) {
            if ($tone === 'dark') {
                $query->where('is_dark', true);
            } elseif ($tone === 'light') {
                $query->where('is_dark', false);
            }
        }

        $sort = $request->query('sort', 'popular');
        match ($sort) {
            'newest' => $query->orderByDesc('is_new')->orderByDesc('id'),
            'most_liked' => $query->orderByDesc('likes_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('views_count'),
        };

        if (! $request->filled('package') && ! in_array($sort, ['price_asc', 'price_desc'], true)) {
            $themes = $query->paginate(12)->withQueryString();
        } else {
            $matches = $query->get();
            if ($request->filled('package')) {
                $matches = $matches->filter(fn (Theme $theme): bool => $theme->minimumTier() === $request->query('package'));
            }
            if (in_array($sort, ['price_asc', 'price_desc'], true)) {
                $matches = $matches->sortBy(fn (Theme $theme): int => $theme->minimumPlan()['price'], SORT_REGULAR, $sort === 'price_desc');
            }
            $page = LengthAwarePaginator::resolveCurrentPage();
            $themes = (new LengthAwarePaginator($matches->forPage($page, 12), $matches->count(), 12, $page, [
                'path' => $request->url(),
            ]))->withQueryString();
        }
        $totalActiveThemes = Theme::active()->count();
        $likedThemeIds = session('liked_themes', []);

        return view('catalog.index', compact(
            'themes',
            'categories',
            'packages',
            'totalActiveThemes',
            'likedThemeIds',
            'viewerTier',
            'sort'
        ));
    }

    public function show(Request $request, Theme $theme): View
    {
        $theme->load(['category', 'package']);
        $theme->increment('views_count');

        $relatedThemes = Theme::with(['category', 'package'])
            ->active()
            ->where('id', '!=', $theme->id)
            ->where(function ($q) use ($theme) {
                $q->where('category_id', $theme->category_id)
                    ->orWhere('package_id', $theme->package_id);
            })
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $viewerTier = Package::viewerTier($request->user());
        $plan = $theme->minimumPlan();
        $packages = Package::orderBy('sort_order')->get()->filter(fn (Package $package): bool => $theme->allowsTier($package->slug));
        $likedThemeIds = session('liked_themes', []);
        $musicCatalog = Theme::musicCatalog();

        return view('catalog.show', compact('theme', 'plan', 'viewerTier', 'relatedThemes', 'packages', 'likedThemeIds', 'musicCatalog'));
    }

    public function toggleLike(Request $request, Theme $theme): JsonResponse|RedirectResponse
    {
        $likedIds = session('liked_themes', []);

        if (in_array($theme->id, $likedIds, true)) {
            $likedIds = array_values(array_diff($likedIds, [$theme->id]));
            if ($theme->likes_count > 0) {
                $theme->decrement('likes_count');
            }
            $liked = false;
        } else {
            $likedIds[] = $theme->id;
            $theme->increment('likes_count');
            $liked = true;
        }

        session(['liked_themes' => $likedIds]);
        $theme->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $theme->likes_count,
            ]);
        }

        return back();
    }
}
