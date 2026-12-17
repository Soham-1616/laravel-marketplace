<?php

namespace App\Http\Requests;

use App\Enums\ListingType;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $typeScope = in_array($this->input('type'), ['product', 'service'], true)
            ? ['all', $this->input('type')]
            : ['all'];

        return [
            'type' => ['required', Rule::enum(ListingType::class)],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->whereIn('type_scope', $typeScope),
            ],
            'subcategory_id' => [
                Rule::requiredIf(fn () => is_numeric($this->input('category_id'))
                    && Category::query()
                        ->where('parent_id', (int) $this->input('category_id'))
                        ->active()
                        ->exists()),
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('parent_id', $this->input('category_id'))
                    ->where('is_active', true),
            ],
            'country_id' => [
                'required',
                'integer',
                Rule::exists('countries', 'id')->where('is_active', true),
            ],
            'state_id' => [
                'required',
                'integer',
                Rule::exists('states', 'id')
                    ->where('country_id', $this->input('country_id'))
                    ->where('is_active', true),
            ],
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')
                    ->where('state_id', $this->input('state_id'))
                    ->where('is_active', true),
            ],
            'area_id' => [
                'nullable',
                'integer',
                Rule::exists('areas', 'id')
                    ->where('city_id', $this->input('city_id'))
                    ->where('is_active', true),
            ],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'Selected category is invalid for the chosen listing type.',
            'subcategory_id.exists' => 'Selected subcategory does not belong to the chosen category.',
            'state_id.exists' => 'Selected state does not belong to the chosen country.',
            'city_id.exists' => 'Selected city does not belong to the chosen state.',
            'area_id.exists' => 'Selected area does not belong to the chosen city.',
            'images.max' => 'You can upload up to 5 images per listing.',
            'images.*.max' => 'Each image must not exceed 2 MB.',
        ];
    }
}
