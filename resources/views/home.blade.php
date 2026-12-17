@extends('layouts.app')

@section('title', 'Home')

@section('content')
{{-- Hero & Search/Filter Section --}}
<section class="bg-white rounded-3 shadow-sm p-4 p-md-5 mb-4 border">
    <div class="row align-items-center g-4">
        <div class="col-lg-12">
            <h1 class="h2 fw-bold mb-2">Buy, Sell &amp; Discover Local Services</h1>
            <p class="text-muted mb-4">Browse verified products and local services across Maharashtra.</p>

            <form method="GET" action="{{ route('listings.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        class="form-control"
                        placeholder="Search phones, bikes, plumbers..."
                    >
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="city" class="form-select">
                        <option value="">All Cities</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->slug }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="bi bi-search me-1"></i>Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Browse by Category --}}
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Browse by Category</h2>
        <a href="{{ route('listings.index') }}" class="small text-decoration-none fw-semibold">View all &rarr;</a>
    </div>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-3">
        @foreach ($categories as $category)
            <div class="col">
                <a href="{{ route('listings.category', $category) }}" class="card h-100 border-0 shadow-sm text-decoration-none text-dark listing-card">
                    <div class="card-body text-center py-3">
                        <div class="fs-3 text-primary mb-1">
                            <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                        </div>
                        <div class="fw-semibold small">{{ $category->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ ucfirst($category->type_scope) }} &middot; {{ $category->listings_count }} ads
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- Browse by City --}}
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Popular Cities</h2>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @foreach ($cities as $city)
            <a href="{{ route('listings.city', $city) }}" class="btn btn-outline-secondary btn-sm bg-white text-dark border shadow-sm">
                <i class="bi bi-geo-alt text-primary me-1"></i>{{ $city->name }}
                <span class="badge text-bg-light ms-1">{{ $city->listings_count }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- Latest Listings --}}
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Fresh Recommendations</h2>
        <a href="{{ route('listings.index') }}" class="btn btn-outline-primary btn-sm">Browse All Listings</a>
    </div>

    @if ($latestListings->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <h3 class="h5 mt-3">No listings posted yet</h3>
                <p class="text-muted small mb-3">Be the first to publish a product or service in your city.</p>
                <a href="{{ route('listings.create') }}" class="btn btn-warning fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Post an Ad
                </a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach ($latestListings as $listing)
                @include('partials.listing-card', ['listing' => $listing])
            @endforeach
        </div>
    @endif
</section>
@endsection
