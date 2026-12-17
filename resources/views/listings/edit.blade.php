@extends('layouts.app')

@section('title', 'Edit Listing')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 fw-bold mb-0">Edit Listing</h1>
                    <p class="text-muted small mb-0">Update details, location, status, or images.</p>
                </div>
                <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline-secondary btn-sm">View Listing</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('listings.update', $listing) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('listings._form', ['listing' => $listing])

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('listings.my') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-save me-1"></i>Save Changes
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
