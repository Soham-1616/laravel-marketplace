<div class="row g-3">
    {{-- Listing Type --}}
    <div class="col-12">
        <label class="form-label fw-semibold">Listing Type <span class="text-danger">*</span></label>
        <div class="d-flex gap-3">
            @foreach ($types as $typeOption)
                <div class="form-check">
                    <input
                        class="form-check-input @error('type') is-invalid @enderror"
                        type="radio"
                        name="type"
                        id="type_{{ $typeOption->value }}"
                        value="{{ $typeOption->value }}"
                        @checked(old('type', $listing?->type?->value ?? 'product') === $typeOption->value)
                        required
                    >
                    <label class="form-check-label" for="type_{{ $typeOption->value }}">
                        {{ $typeOption->label() }}
                    </label>
                </div>
            @endforeach
        </div>
        @error('type')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Title --}}
    <div class="col-md-8">
        <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $listing?->title) }}"
            maxlength="150"
            placeholder="e.g. iPhone 14 Pro 128GB or Home Plumbing Service"
            class="form-control @error('title') is-invalid @enderror"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Price --}}
    <div class="col-md-4">
        <label for="price" class="form-label fw-semibold">Price (&#8377;) <span class="text-danger">*</span></label>
        <input
            type="number"
            id="price"
            name="price"
            value="{{ old('price', $listing?->price) }}"
            step="0.01"
            min="0"
            class="form-control @error('price') is-invalid @enderror"
            required
        >
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Category & Subcategory --}}
    <div class="col-md-6">
        <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">-- Select Category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $listing?->category_id) === (string) $category->id)>
                    {{ $category->name }} ({{ ucfirst($category->type_scope) }})
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="subcategory_id" class="form-label fw-semibold">Subcategory <span class="text-danger">*</span></label>
        <select id="subcategory_id" name="subcategory_id" class="form-select @error('subcategory_id') is-invalid @enderror">
            <option value="">-- Select Subcategory --</option>
            @foreach ($subcategories as $subcategory)
                <option value="{{ $subcategory->id }}" @selected((string) old('subcategory_id', $listing?->subcategory_id) === (string) $subcategory->id)>
                    {{ $subcategory->name }}
                </option>
            @endforeach
        </select>
        @error('subcategory_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Description / Details <span class="text-danger">*</span></label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Describe condition, features, service scope, availability, etc."
            required
        >{{ old('description', $listing?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Location Hierarchy --}}
    <div class="col-md-3">
        <label for="country_id" class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
        <select id="country_id" name="country_id" class="form-select @error('country_id') is-invalid @enderror" required>
            <option value="">-- Select Country --</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected((string) old('country_id', $listing?->country_id ?? $selectedCountryId) === (string) $country->id)>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
        @error('country_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="state_id" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
        <select id="state_id" name="state_id" class="form-select @error('state_id') is-invalid @enderror" required>
            <option value="">-- Select State --</option>
            @foreach ($states as $state)
                <option value="{{ $state->id }}" @selected((string) old('state_id', $listing?->state_id) === (string) $state->id)>
                    {{ $state->name }}
                </option>
            @endforeach
        </select>
        @error('state_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="city_id" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
        <select id="city_id" name="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
            <option value="">-- Select City --</option>
            @foreach ($cities as $city)
                <option value="{{ $city->id }}" @selected((string) old('city_id', $listing?->city_id) === (string) $city->id)>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
        @error('city_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="area_id" class="form-label fw-semibold">Area</label>
        <select id="area_id" name="area_id" class="form-select @error('area_id') is-invalid @enderror">
            <option value="">-- Select Area (Optional) --</option>
            @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected((string) old('area_id', $listing?->area_id) === (string) $area->id)>
                    {{ $area->name }}
                </option>
            @endforeach
        </select>
        @error('area_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if ($listing)
        <div class="col-md-4">
            <label for="status" class="form-label fw-semibold">Listing Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $listing->status) === 'active')>Active</option>
                <option value="sold" @selected(old('status', $listing->status) === 'sold')>Sold</option>
                <option value="inactive" @selected(old('status', $listing->status) === 'inactive')>Inactive</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($listing->images->isNotEmpty())
            <div class="col-12">
                <label class="form-label fw-semibold">Existing Images (check to remove)</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($listing->images as $image)
                        <label class="border rounded p-2 text-center bg-light" style="cursor: pointer;">
                            <img src="{{ $image->url }}" alt="Listing image" style="width: 100px; height: 75px; object-fit: cover;" class="d-block mb-1 rounded">
                            <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="form-check-input me-1">
                            <span class="small">Remove</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    {{-- Images --}}
    <div class="col-12">
        <label for="images" class="form-label fw-semibold">Upload Images (JPG, PNG, WEBP &mdash; max 5 images, 2 MB each)</label>
        <input
            type="file"
            id="images"
            name="images[]"
            multiple
            accept="image/jpeg,image/png,image/webp"
            class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
        >
        @error('images')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @error('images.*')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
