@extends('layouts.app')

@section('title', 'Post an Ad')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 fw-bold mb-0">Post a New Listing</h1>
                <p class="text-muted small mb-0">Publish a product or service for buyers in your city.</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data">
                    @csrf

                    @include('listings._form', ['listing' => null])

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-check-circle me-1"></i>Publish Listing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/listing-form.js') }}"></script>
@endpush
