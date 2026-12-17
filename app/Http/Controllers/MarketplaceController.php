<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function home(): View
    {
        $latestListings = Listing::query()
            ->active()
            ->with(['primaryImage', 'category', 'subcategory', 'city', 'area'])
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::query()
            ->parents()
            ->active()
            ->withCount(['listings' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $cities = City::query()
            ->active()
            ->withCount(['listings' => fn ($query) => $query->active()])
            ->orderBy('name')
            ->get();

        return view('home', compact('latestListings', 'categories', 'cities'));
    }

    public function index(Request $request): View
    {
        return $this->renderBrowse($request);
    }

    public function byCategory(Request $request, Category $category): View
    {
        return $this->renderBrowse($request, fixedCategory: $category);
    }

    public function byCity(Request $request, City $city): View
    {
        return $this->renderBrowse($request, fixedCity: $city);
    }

    public function byCityAndCategory(Request $request, City $city, Category $category): View
    {
        return $this->renderBrowse($request, fixedCity: $city, fixedCategory: $category);
    }

    public function show(Listing $listing): View
    {
        if ($listing->status !== 'active' && Auth::id() !== $listing->user_id) {
            abort(404);
        }

        $listing->load([
            'user:id,name,phone,created_at',
            'category',
            'subcategory',
            'country',
            'state',
            'city',
            'area',
            'images',
        ]);

        $relatedListings = Listing::query()
            ->active()
            ->where('id', '!=', $listing->id)
            ->where(function ($query) use ($listing) {
                $query->where('category_id', $listing->category_id)
                    ->orWhere('city_id', $listing->city_id);
            })
            ->with(['primaryImage', 'category', 'city', 'area'])
            ->latest()
            ->take(4)
            ->get();

        return view('listings.show', compact('listing', 'relatedListings'));
    }

    private function renderBrowse(
        Request $request,
        ?City $fixedCity = null,
        ?Category $fixedCategory = null
    ): View {
        $search = trim((string) $request->query('q', ''));
        $type = $request->query('type');
        $sort = $request->query('sort', 'latest');

        $selectedCategory = $fixedCategory;
        if (! $selectedCategory && $request->filled('category')) {
            $selectedCategory = Category::query()
                ->where('slug', $request->query('category'))
                ->active()
                ->first();
        }

        $selectedSubcategory = null;
        if ($request->filled('subcategory')) {
            $selectedSubcategory = Category::query()
                ->where('slug', $request->query('subcategory'))
                ->active()
                ->first();
        }

        $selectedCity = $fixedCity;
        if (! $selectedCity && $request->filled('city')) {
            $selectedCity = City::query()
                ->where('slug', $request->query('city'))
                ->active()
                ->first();
        }

        $query = Listing::query()
            ->active()
            ->with(['primaryImage', 'category', 'subcategory', 'city', 'area']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($type, array_column(ListingType::cases(), 'value'), true)) {
            $query->where('type', $type);
        }

        if ($selectedSubcategory) {
            $query->where('subcategory_id', $selectedSubcategory->id);
        } elseif ($selectedCategory) {
            if ($selectedCategory->parent_id === null) {
                $query->where('category_id', $selectedCategory->id);
            } else {
                $query->where('subcategory_id', $selectedCategory->id);
            }
        }

        if ($selectedCity) {
            $query->where('city_id', $selectedCity->id);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $listings = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->parents()
            ->active()
            ->with(['children' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $cities = City::query()
            ->active()
            ->orderBy('name')
            ->get();

        return view('listings.index', compact(
            'listings',
            'categories',
            'cities',
            'selectedCategory',
            'selectedSubcategory',
            'selectedCity',
            'search',
            'type',
            'sort',
            'fixedCity',
            'fixedCategory'
        ));
    }
}
