<div class="col">
    <div class="card h-100 border-0 shadow-sm listing-card">
        <a href="{{ route('listings.show', $listing) }}" class="text-decoration-none">
            @if ($listing->primaryImage)
                <img
                    src="{{ $listing->primaryImage->url }}"
                    alt="{{ $listing->title }}"
                    class="card-img-top listing-thumb"
                >
            @else
                <div class="listing-placeholder d-flex flex-column align-items-center justify-content-center card-img-top">
                    <i class="bi bi-image fs-1"></i>
                    <span class="small mt-1">No image</span>
                </div>
            @endif
        </a>

        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge {{ $listing->type->value === 'product' ? 'text-bg-primary' : 'text-bg-info' }}">
                    {{ $listing->type->label() }}
                </span>

                @if (!empty($showStatus))
                    <span class="badge {{ $listing->status === 'active' ? 'text-bg-success' : ($listing->status === 'sold' ? 'text-bg-secondary' : 'text-bg-warning') }}">
                        {{ ucfirst($listing->status) }}
                    </span>
                @endif
            </div>

            <h5 class="card-title text-dark fw-bold mb-1">
                &#8377; {{ number_format((float) $listing->price, 2) }}
            </h5>

            <a href="{{ route('listings.show', $listing) }}" class="text-decoration-none text-dark fw-semibold mb-2 text-truncate" title="{{ $listing->title }}">
                {{ $listing->title }}
            </a>

            <div class="mt-auto pt-2 border-top small text-muted">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-truncate me-2">
                        <i class="bi bi-tag me-1"></i>{{ $listing->category->name }}
                    </span>
                    <span class="text-truncate">
                        <i class="bi bi-geo-alt me-1"></i>{{ $listing->city->name }}
                    </span>
                </div>
                <div class="text-end mt-1" style="font-size: 0.78rem;">
                    {{ $listing->created_at->diffForHumans() }}
                </div>
            </div>
        </div>

        @if (!empty($showActions))
            <div class="card-footer bg-white border-top-0 pt-0 pb-3 d-flex gap-2">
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
        @endif
    </div>
</div>
