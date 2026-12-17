<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateListingRequest extends StoreListingRequest
{
    public function authorize(): bool
    {
        $listing = $this->route('listing');

        return $this->user() !== null
            && $listing !== null
            && $this->user()->can('update', $listing);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $listing = $this->route('listing');

        return array_merge(parent::rules(), [
            'status' => ['required', Rule::in(['active', 'sold', 'inactive'])],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => [
                'integer',
                Rule::exists('listing_images', 'id')
                    ->where('listing_id', $listing?->id ?? 0),
            ],
        ]);
    }
}
