@extends('layouts.app')

@section('title', $listing->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('listings.city', $listing->city) }}">{{ $listing->city->name }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('listings.city.category', [$listing->city, $listing->category]) }}">{{ $listing->category->name }}</a></li>
        @if ($listing->subcategory)
            <li class="breadcrumb-item">
                <a href="{{ route('listings.index', ['city' => $listing->city->slug, 'category' => $listing->category->slug, 'subcategory' => $listing->subcategory->slug]) }}">
                    {{ $listing->subcategory->name }}
                </a>
            </li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($listing->title, 40) }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- Left: Images + Description --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4 overflow-hidden">
            @if ($listing->images->isNotEmpty())
                <div id="listingCarousel" class="carousel slide bg-dark" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach ($listing->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img
                                    src="{{ $image->url }}"
                                    class="d-block w-100"
                                    alt="{{ $listing->title }}"
                                    style="max-height: 460px; object-fit: contain;"
                                >
                            </div>
                        @endforeach
                    </div>
                    @if ($listing->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#listingCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#listingCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>

                @if ($listing->images->count() > 1)
                    <div class="p-2 bg-light d-flex gap-2 overflow-auto">
                        @foreach ($listing->images as $index => $image)
                            <button
                                type="button"
                                class="btn p-0 border {{ $index === 0 ? 'border-primary' : '' }}"
                                data-bs-target="#listingCarousel"
                                data-bs-slide-to="{{ $index }}"
                                aria-label="Image {{ $index + 1 }}"
                            >
                                <img
                                    src="{{ $image->url }}"
                                    alt="Thumbnail {{ $index + 1 }}"
                                    style="width: 72px; height: 54px; object-fit: cover;"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="d-flex flex-column align-items-center justify-content-center bg-light text-muted" style="height: 360px;">
                    <i class="bi bi-image fs-1"></i>
                    <span class="small mt-2">No images uploaded for this listing</span>
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Description &amp; Details</h2>
                <p class="mb-4" style="white-space: pre-line;">{{ $listing->description }}</p>

                <hr>
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Listing Type</span>
                        <strong>{{ $listing->type->label() }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Category</span>
                        <strong>
                            {{ $listing->category->name }}
                            @if ($listing->subcategory)
                                &rsaquo; {{ $listing->subcategory->name }}
                            @endif
                        </strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Location</span>
                        <strong>
                            {{ collect([$listing->area?->name, $listing->city->name, $listing->state->name, $listing->country->name])->filter()->implode(', ') }}
                        </strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Posted</span>
                        <strong>{{ $listing->created_at->format('d M Y, h:i A') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Price, Location, Seller Info --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge {{ $listing->type->value === 'product' ? 'text-bg-primary' : 'text-bg-info' }}">
                        {{ $listing->type->label() }}
                    </span>
                    <span class="badge {{ $listing->status === 'active' ? 'text-bg-success' : ($listing->status === 'sold' ? 'text-bg-secondary' : 'text-bg-warning') }}">
                        {{ ucfirst($listing->status) }}
                    </span>
                </div>

                <div class="display-6 fw-bold text-dark mb-2">
                    &#8377; {{ number_format((float) $listing->price, 2) }}
                </div>

                <h1 class="h5 fw-semibold mb-3">{{ $listing->title }}</h1>

                <div class="small text-muted d-flex flex-column gap-1">
                    <div>
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                        {{ collect([$listing->area?->name, $listing->city->name, $listing->state->name])->filter()->implode(', ') }}
                    </div>
                    <div>
                        <i class="bi bi-globe me-1"></i>{{ $listing->country->name }}
                    </div>
                </div>

                @can('update', $listing)
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="{{ route('listings.edit', $listing) }}" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?');" class="flex-fill">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Seller Information</h2>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px;">
                        {{ strtoupper(substr($listing->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $listing->user->name }}</div>
                        <div class="small text-muted">Member since {{ $listing->user->created_at->format('M Y') }}</div>
                    </div>
                </div>

                @if ($listing->user->phone)
                    <div class="alert alert-light border mb-0 py-2 px-3 small">
                        <i class="bi bi-telephone-fill text-success me-2"></i>
                        <strong>Phone:</strong>
                        <a href="tel:{{ $listing->user->phone }}" class="text-decoration-none">{{ $listing->user->phone }}</a>
                    </div>
                @else
                    <p class="small text-muted mb-0">Seller has not provided a phone number.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($relatedListings->isNotEmpty())
    <section class="mt-5">
        <h2 class="h5 fw-bold mb-3">Related Listings</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
            @foreach ($relatedListings as $related)
                @include('partials.listing-card', ['listing' => $related])
            @endforeach
        </div>
    </section>
@endif
@endsection
