<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Area;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function myListings(Request $request): View
    {
        $listings = $request->user()
            ->listings()
            ->with(['primaryImage', 'category', 'subcategory', 'city', 'area'])
            ->latest()
            ->paginate(12);

        return view('listings.my', compact('listings'));
    }

    public function create(): View
    {
        return view('listings.create', $this->formOptions());
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $listing = DB::transaction(function () use ($request, $validated) {
            $listing = $request->user()->listings()->create([
                'type' => $validated['type'],
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title']),
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'subcategory_id' => $validated['subcategory_id'] ?? null,
                'country_id' => $validated['country_id'],
                'state_id' => $validated['state_id'],
                'city_id' => $validated['city_id'],
                'area_id' => $validated['area_id'] ?? null,
                'price' => $validated['price'],
                'status' => 'active',
            ]);

            if ($request->hasFile('images')) {
                $this->storeImages($listing, $request->file('images'));
            }

            return $listing;
        });

        return redirect()
            ->route('listings.show', $listing)
            ->with('success', 'Your listing has been published successfully.');
    }

    public function edit(Listing $listing): View
    {
        Gate::authorize('update', $listing);

        $listing->load('images');

        return view('listings.edit', array_merge(
            ['listing' => $listing],
            $this->formOptions($listing)
        ));
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        Gate::authorize('update', $listing);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $listing) {
            $listing->update([
                'type' => $validated['type'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'subcategory_id' => $validated['subcategory_id'] ?? null,
                'country_id' => $validated['country_id'],
                'state_id' => $validated['state_id'],
                'city_id' => $validated['city_id'],
                'area_id' => $validated['area_id'] ?? null,
                'price' => $validated['price'],
                'status' => $validated['status'],
            ]);

            if (! empty($validated['remove_images'])) {
                $imagesToRemove = $listing->images()
                    ->whereIn('id', $validated['remove_images'])
                    ->get();

                foreach ($imagesToRemove as $image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }

            if ($request->hasFile('images')) {
                $remainingCount = $listing->images()->count();
                $allowedNew = max(0, 5 - $remainingCount);
                $files = array_slice($request->file('images'), 0, $allowedNew);
                if (! empty($files)) {
                    $this->storeImages($listing, $files);
                }
            }

            $this->ensurePrimaryImage($listing);
        });

        return redirect()
            ->route('listings.show', $listing)
            ->with('success', 'Listing updated successfully.');
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        Gate::authorize('delete', $listing);

        $listing->delete();

        return redirect()
            ->route('listings.my')
            ->with('success', 'Listing removed successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(?Listing $listing = null): array
    {
        $types = ListingType::cases();
        $categories = Category::query()
            ->parents()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $countries = Country::query()->active()->orderBy('name')->get();

        $selectedCategoryId = old('category_id', $listing?->category_id);
        $selectedCountryId = old('country_id', $listing?->country_id ?? $countries->first()?->id);
        $selectedStateId = old('state_id', $listing?->state_id);
        $selectedCityId = old('city_id', $listing?->city_id);

        $subcategories = $selectedCategoryId
            ? Category::query()->where('parent_id', $selectedCategoryId)->active()->orderBy('sort_order')->orderBy('name')->get()
            : collect();

        $states = $selectedCountryId
            ? State::query()->where('country_id', $selectedCountryId)->active()->orderBy('name')->get()
            : collect();

        $cities = $selectedStateId
            ? City::query()->where('state_id', $selectedStateId)->active()->orderBy('name')->get()
            : collect();

        $areas = $selectedCityId
            ? Area::query()->where('city_id', $selectedCityId)->active()->orderBy('name')->get()
            : collect();

        return compact(
            'types',
            'categories',
            'subcategories',
            'countries',
            'states',
            'cities',
            'areas',
            'selectedCountryId'
        );
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? Str::limit($base, 150, '') : 'listing';

        do {
            $slug = $base . '-' . Str::lower(Str::random(6));
        } while (Listing::withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $files
     */
    private function storeImages(Listing $listing, array $files): void
    {
        $hasPrimary = $listing->images()->where('is_primary', true)->exists();
        $nextOrder = (int) ($listing->images()->max('sort_order') ?? -1) + 1;

        foreach ($files as $index => $file) {
            $guessed = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg'));
            $extension = in_array($guessed, ['jpg', 'jpeg', 'png', 'webp'], true) ? $guessed : 'jpg';
            $filename = Str::uuid()->toString() . '.' . $extension;
            $path = $file->storeAs('listings', $filename, 'public');

            ListingImage::create([
                'listing_id' => $listing->id,
                'image_path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => $nextOrder + $index,
            ]);
        }
    }

    private function ensurePrimaryImage(Listing $listing): void
    {
        if ($listing->images()->where('is_primary', true)->exists()) {
            return;
        }

        $first = $listing->images()->orderBy('sort_order')->first();
        if ($first) {
            $first->update(['is_primary' => true]);
        }
    }
}
