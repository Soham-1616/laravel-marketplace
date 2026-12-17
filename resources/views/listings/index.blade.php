@extends('layouts.app')

@section('title')
    @if ($fixedCity && $fixedCategory)
        {{ $fixedCategory->name }} in {{ $fixedCity->name }}
    @elseif ($fixedCity)
        Listings in {{ $fixedCity->name }}
    @elseif ($fixedCategory)
        {{ $fixedCategory->name }}
    @else
        Browse Listings
    @endif
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('listings.index') }}">Listings</a></li>
                @if ($selectedCity)
                    <li class="breadcrumb-item">
                        <a href="{{ route('listings.city', $selectedCity) }}">{{ $selectedCity->name }}</a>
                    </li>
                @endif
                @if ($selectedCategory)
                    <li class="breadcrumb-item active" aria-current="page">{{ $selectedCategory->name }}</li>
                @endif
            </ol>
        </nav>

        <h1 class="h4 fw-bold mb-0">
            @if ($selectedCity && $selectedCategory)
                {{ $selectedCategory->name }} in {{ $selectedCity->name }}
            @elseif ($selectedCity)
                Listings in {{ $selectedCity->name }}
            @elseif ($selectedCategory)
                {{ $selectedCategory->name }} Listings
            @else
                All Marketplace Listings
            @endif
        </h1>
    </div>

    <div class="text-muted small">
        Showing {{ $listings->total() }} {{ Str::plural('result', $listings->total()) }}
    </div>
</div>

<div class="row g-4">
    {{-- Sidebar Filters --}}
    <aside class="col-lg-3">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Filter Listings</div>
            <div class="card-body">
                <form method="GET" action="{{ route('listings.index') }}" id="browseFilterForm">
                    <div class="mb-3">
                        <label for="q" class="form-label small fw-semibold">Keyword</label>
                        <input type="text" id="q" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search title or details...">
                    </div>

                    <div class="mb-3">
                        <label for="filter_type" class="form-label small fw-semibold">Type</label>
                        <select id="filter_type" name="type" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            <option value="product" @selected($type === 'product')>Product</option>
                            <option value="service" @selected($type === 'service')>Service</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="filter_city" class="form-label small fw-semibold">City</label>
                        <select id="filter_city" name="city" class="form-select form-select-sm">
                            <option value="">All Cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->slug }}" @selected($selectedCity?->id === $city->id)>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="filter_category" class="form-label small fw-semibold">Category</label>
                        <select id="filter_category" name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($selectedCategory?->id === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if ($selectedCategory && $selectedCategory->children->isNotEmpty())
                        <div class="mb-3">
                            <label for="filter_subcategory" class="form-label small fw-semibold">Subcategory</label>
                            <select id="filter_subcategory" name="subcategory" class="form-select form-select-sm">
                                <option value="">All Subcategories</option>
                                @foreach ($selectedCategory->children as $child)
                                    <option value="{{ $child->slug }}" @selected($selectedSubcategory?->id === $child->id)>
                                        {{ $child->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="filter_sort" class="form-label small fw-semibold">Sort By</label>
                        <select id="filter_sort" name="sort" class="form-select form-select-sm">
                            <option value="latest" @selected($sort === 'latest')>Newest First</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm fw-semibold">Apply Filters</button>
                        <a href="{{ route('listings.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Quick City + Category Links --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold small">
                @if ($selectedCity)
                    Categories in {{ $selectedCity->name }}
                @else
                    Quick City Links
                @endif
            </div>
            <div class="list-group list-group-flush small">
                @if ($selectedCity)
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('listings.city.category', [$selectedCity, $category]) }}"
                            class="list-group-item list-group-item-action {{ $selectedCategory?->id === $category->id ? 'active' : '' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                @else
                    @foreach ($cities as $city)
                        <a
                            href="{{ $selectedCategory ? route('listings.city.category', [$city, $selectedCategory]) : route('listings.city', $city) }}"
                            class="list-group-item list-group-item-action"
                        >
                            <i class="bi bi-geo-alt me-1"></i>{{ $city->name }}
                            @if ($selectedCategory)
                                <span class="text-muted">({{ $selectedCategory->name }})</span>
                            @endif
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </aside>

    {{-- Results Grid --}}
    <div class="col-lg-9">
        @if ($listings->isEmpty())
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h2 class="h5 mt-3">No matching listings found</h2>
                    <p class="text-muted small mb-3">Try clearing some filters or browsing another city or category.</p>
                    <a href="{{ route('listings.index') }}" class="btn btn-outline-primary btn-sm">Show All Listings</a>
                </div>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
                @foreach ($listings as $listing)
                    @include('partials.listing-card', ['listing' => $listing])
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $listings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('browseFilterForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        const city = document.getElementById('filter_city')?.value;
        const category = document.getElementById('filter_category')?.value;
        const q = document.getElementById('q')?.value?.trim();
        const type = document.getElementById('filter_type')?.value;
        const subcategory = document.getElementById('filter_subcategory')?.value;
        const sort = document.getElementById('filter_sort')?.value;

        // Use clean SEO URLs when filtering purely by city and/or category
        if (!q && !type && !subcategory && (!sort || sort === 'latest')) {
            if (city && category) {
                e.preventDefault();
                window.location.href = `/city/${encodeURIComponent(city)}/category/${encodeURIComponent(category)}`;
            } else if (city) {
                e.preventDefault();
                window.location.href = `/city/${encodeURIComponent(city)}`;
            } else if (category) {
                e.preventDefault();
                window.location.href = `/category/${encodeURIComponent(category)}`;
            }
        }
    });
});
</script>
@endpush
