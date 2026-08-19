<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth('admin')->check();
    }

    public function rules(): array
    {
        $id = $this->route('package')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('packages', 'slug')->ignore($id)],
            'package_code' => ['nullable', 'string', 'max:50', Rule::unique('packages', 'package_code')->ignore($id)],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'banner' => ['nullable', 'image', 'max:6144'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:4096'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'badge' => ['nullable', 'string', 'max:50'],
            'badge_color' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:200'],
            'duration' => ['nullable', 'string', 'max:100'],
            'days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'group_size' => ['nullable', 'string', 'max:100'],
            'package_type' => ['nullable', 'string', 'max:100'],
            'date_text' => ['nullable', 'string', 'max:100'],
            'starting_price' => ['nullable', 'numeric', 'min:0'],
            'offer_price' => ['nullable', 'numeric', 'min:0', 'lte:starting_price'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'gst_percentage' => ['required', 'numeric', Rule::in([0, 5, 12, 18, 28])],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'important_notes' => ['nullable', 'string'],
            'cancellation_policy' => ['nullable', 'string'],
            'payment_policy' => ['nullable', 'string'],
            'featured' => ['nullable', 'boolean'],
            'popular' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],

            'itinerary' => ['nullable', 'array'],
            'itinerary.*.day_number' => ['nullable', 'integer', 'min:1'],
            'itinerary.*.title' => ['nullable', 'string', 'max:200'],
            'itinerary.*.time_slot' => ['nullable', 'string', 'max:100'],
            'itinerary.*.description' => ['nullable', 'string'],

            'hotels' => ['nullable', 'array'],
            'hotels.*.hotel_name' => ['nullable', 'string', 'max:200'],

            'departures' => ['nullable', 'array'],
            'departures.*.departure_date' => ['nullable', 'date'],

            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:300'],
            'faqs.*.answer' => ['nullable', 'string'],

            'inclusions' => ['nullable', 'array'],
            'exclusions' => ['nullable', 'array'],
            'highlights' => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'featured' => $this->boolean('featured'),
            'popular' => $this->boolean('popular'),
            'status' => $this->boolean('status'),
        ]);
    }
}
