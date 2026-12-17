@extends('layouts.app')

@section('title', 'My Listings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0">My Listings</h1>
        <p class="text-muted small mb-0">Manage the products and services you have published.</p>
    </div>
    <a href="{{ route('listings.create') }}" class="btn btn-warning fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Post New Ad
    </a>
</div>

@if ($listings->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-collection fs-1 text-muted"></i>
            <h2 class="h5 mt-3">You haven't posted any listings yet</h2>
            <p class="text-muted small mb-3">Create your first ad in under a minute.</p>
            <a href="{{ route('listings.create') }}" class="btn btn-primary">Post an Ad</a>
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
        @foreach ($listings as $listing)
            @include('partials.listing-card', [
                'listing' => $listing,
                'showStatus' => true,
                'showActions' => true,
            ])
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $listings->links() }}
    </div>
@endif
@endsection
