@extends('admin.layouts.app')
@section('title', ($package->exists ? 'Edit' : 'Add') . ' Package')

@section('content')
<form action="{{ $package->exists ? route('admin.packages.update', $package->id) : route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($package->exists) @method('PUT') @endif

    <ul class="nav nav-tabs mb-3" role="tablist">
        @foreach (['basic' => 'Basic Info', 'content' => 'Description', 'itinerary' => 'Itinerary', 'inclusions' => 'Inclusions', 'hotels' => 'Hotels & Dates', 'faqs' => 'FAQs', 'policies' => 'Policies', 'seo' => 'SEO'] as $key => $label)
            <li class="nav-item">
                <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $key }}" type="button">{{ $label }}</button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">

        {{-- BASIC --}}
        <div class="tab-pane fade show active" id="tab-basic">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">— Select —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $package->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Destination</label>
                            <select name="destination_id" class="form-select">
                                <option value="">— None —</option>
                                @foreach ($destinations as $destination)
                                    <option value="{{ $destination->id }}" @selected(old('destination_id', $package->destination_id) == $destination->id)>{{ $destination->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Package Code</label>
                            <input type="text" name="package_code" value="{{ old('package_code', $package->package_code) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Package Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $package->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" value="{{ old('slug', $package->slug) }}" class="form-control" placeholder="auto-generated">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Thumbnail</label>
                            <input type="file" name="thumbnail" accept="image/*" class="form-control" data-preview="#pv_thumb">
                            <img id="pv_thumb" src="{{ $package->thumbnail ? media($package->thumbnail) : '' }}" class="mt-2 rounded border {{ $package->thumbnail ? '' : 'd-none' }}" style="max-height:70px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Banner Image</label>
                            <input type="file" name="banner" accept="image/*" class="form-control" data-preview="#pv_banner">
                            <img id="pv_banner" src="{{ $package->banner ? media($package->banner) : '' }}" class="mt-2 rounded border {{ $package->banner ? '' : 'd-none' }}" style="max-height:70px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gallery (multiple)</label>
                            <input type="file" name="gallery[]" accept="image/*" multiple class="form-control">
                        </div>

                        @if ($package->exists && $package->galleries->isNotEmpty())
                            <div class="col-12">
                                <label class="form-label">Existing Gallery</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($package->galleries as $image)
                                        <div class="position-relative border rounded p-1">
                                            <img src="{{ media($image->image) }}" style="height:80px;">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 py-0 px-1"
                                                onclick="document.getElementById('delimg{{ $image->id }}').submit();">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="col-md-3">
                            <label class="form-label">Badge</label>
                            <select name="badge" class="form-select">
                                <option value="">— None —</option>
                                @foreach (['Featured', 'Bestseller', 'New', 'Best Seller', 'Must Visit', 'Trending', 'Iconic'] as $badge)
                                    <option value="{{ $badge }}" @selected(old('badge', $package->badge) === $badge)>{{ $badge }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Badge Colour</label>
                            <input type="text" name="badge_color" value="{{ old('badge_color', $package->badge_color) }}" class="form-control" placeholder="#28a745">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" value="{{ old('location', $package->location) }}" class="form-control" placeholder="Thailand (Land of Smiles)">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Duration Text</label>
                            <input type="text" name="duration" value="{{ old('duration', $package->duration) }}" class="form-control" placeholder="7 Days">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Days</label>
                            <input type="number" name="days" value="{{ old('days', $package->days) }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Nights</label>
                            <input type="number" name="nights" value="{{ old('nights', $package->nights) }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Group Size</label>
                            <input type="text" name="group_size" value="{{ old('group_size', $package->group_size) }}" class="form-control" placeholder="Customizable">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date Text</label>
                            <input type="text" name="date_text" value="{{ old('date_text', $package->date_text) }}" class="form-control" placeholder="Flexible Dates">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Package Type</label>
                            <input type="text" name="package_type" value="{{ old('package_type', $package->package_type) }}" class="form-control" placeholder="Holiday / Adventure">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Starting Price</label>
                            <input type="number" step="0.01" name="starting_price" value="{{ old('starting_price', $package->starting_price) }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Offer Price</label>
                            <input type="number" step="0.01" name="offer_price" value="{{ old('offer_price', $package->offer_price) }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Discount %</label>
                            <input type="number" step="0.01" name="discount" value="{{ old('discount', $package->discount) }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">GST % <span class="text-danger">*</span></label>
                            <select name="gst_percentage" class="form-select" required>
                                @foreach ([0, 5, 12, 18, 28] as $slab)
                                    <option value="{{ $slab }}" @selected((float) old('gst_percentage', $package->gst_percentage ?? 5) === (float) $slab)>{{ $slab }}%</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Rating</label>
                            <input type="number" step="0.1" max="5" name="rating" value="{{ old('rating', $package->rating) }}" class="form-control">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $package->sort_order) }}" class="form-control">
                        </div>

                        <div class="col-md-12 d-flex gap-4">
                            <div class="form-check form-switch">
                                <input type="hidden" name="featured" value="0">
                                <input class="form-check-input" type="checkbox" name="featured" value="1" id="f_featured" @checked(old('featured', $package->featured))>
                                <label class="form-check-label" for="f_featured">Featured</label>
                            </div>
                            <div class="form-check form-switch">
                                <input type="hidden" name="popular" value="0">
                                <input class="form-check-input" type="checkbox" name="popular" value="1" id="f_popular" @checked(old('popular', $package->popular))>
                                <label class="form-check-label" for="f_popular">Popular</label>
                            </div>
                            <div class="form-check form-switch">
                                <input type="hidden" name="status" value="0">
                                <input class="form-check-input" type="checkbox" name="status" value="1" id="f_status" @checked(old('status', $package->status ?? true))>
                                <label class="form-check-label" for="f_status">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="tab-pane fade" id="tab-content">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" rows="3" class="form-control">{{ old('short_description', $package->short_description) }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Full Description</label>
                        <textarea name="description" class="form-control ckeditor">{{ old('description', $package->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- ITINERARY --}}
        <div class="tab-pane fade" id="tab-itinerary">
            <div class="card mb-3" data-repeater>
                <div class="card-header d-flex justify-content-between align-items-center">
                    Day-wise Itinerary
                    <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add Day</button>
                </div>
                <div class="card-body" data-repeater-list>
                    @foreach (old('itinerary', $package->itineraries->toArray() ?: []) as $i => $row)
                        <div class="repeater-row">
                            <div class="row g-2">
                                <div class="col-md-2"><input type="number" name="itinerary[{{ $i }}][day_number]" value="{{ data_get($row, 'day_number', $i + 1) }}" class="form-control" placeholder="Day"></div>
                                <div class="col-md-3"><input type="text" name="itinerary[{{ $i }}][time_slot]" value="{{ data_get($row, 'time_slot') }}" class="form-control" placeholder="09:00AM - 12:00PM"></div>
                                <div class="col-md-6"><input type="text" name="itinerary[{{ $i }}][title]" value="{{ data_get($row, 'title') }}" class="form-control" placeholder="DAY 01 - Bangkok City Tour"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                                <div class="col-12"><textarea name="itinerary[{{ $i }}][description]" rows="2" class="form-control" placeholder="Description">{{ data_get($row, 'description') }}</textarea></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <template>
                    <div class="repeater-row">
                        <div class="row g-2">
                            <div class="col-md-2"><input type="number" name="itinerary[__INDEX__][day_number]" class="form-control" placeholder="Day"></div>
                            <div class="col-md-3"><input type="text" name="itinerary[__INDEX__][time_slot]" class="form-control" placeholder="09:00AM - 12:00PM"></div>
                            <div class="col-md-6"><input type="text" name="itinerary[__INDEX__][title]" class="form-control" placeholder="Day Title"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                            <div class="col-12"><textarea name="itinerary[__INDEX__][description]" rows="2" class="form-control" placeholder="Description"></textarea></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- INCLUSIONS --}}
        <div class="tab-pane fade" id="tab-inclusions">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card" data-repeater>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            Inclusions <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="card-body" data-repeater-list>
                            @foreach (old('inclusions', $package->inclusions()->pluck('content')->toArray() ?: ['']) as $i => $value)
                                <div class="repeater-row d-flex gap-2">
                                    <input type="text" name="inclusions[]" value="{{ $value }}" class="form-control" placeholder="Accommodation">
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <template>
                            <div class="repeater-row d-flex gap-2">
                                <input type="text" name="inclusions[]" class="form-control" placeholder="Inclusion">
                                <button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card" data-repeater>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            Exclusions <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="card-body" data-repeater-list>
                            @foreach (old('exclusions', $package->exclusions()->pluck('content')->toArray() ?: ['']) as $i => $value)
                                <div class="repeater-row d-flex gap-2">
                                    <input type="text" name="exclusions[]" value="{{ $value }}" class="form-control" placeholder="Airfare">
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <template>
                            <div class="repeater-row d-flex gap-2">
                                <input type="text" name="exclusions[]" class="form-control" placeholder="Exclusion">
                                <button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card" data-repeater>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            Highlight Groups <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add Group</button>
                        </div>
                        <div class="card-body" data-repeater-list>
                            @php $highlightGroups = $package->exists ? $package->groupedHighlights() : collect(); @endphp
                            @foreach ($highlightGroups as $groupTitle => $groupItems)
                                <div class="repeater-row">
                                    <div class="row g-2">
                                        <div class="col-md-5"><input type="text" name="highlights[{{ $loop->index }}][title]" value="{{ $groupTitle }}" class="form-control" placeholder="Highlights"></div>
                                        <div class="col-md-6"><textarea name="highlights[{{ $loop->index }}][items]" rows="4" class="form-control" placeholder="One item per line">{{ $groupItems->pluck('content')->implode("\n") }}</textarea></div>
                                        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <template>
                            <div class="repeater-row">
                                <div class="row g-2">
                                    <div class="col-md-5"><input type="text" name="highlights[__INDEX__][title]" class="form-control" placeholder="Group Title"></div>
                                    <div class="col-md-6"><textarea name="highlights[__INDEX__][items]" rows="4" class="form-control" placeholder="One item per line"></textarea></div>
                                    <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- HOTELS + DEPARTURES --}}
        <div class="tab-pane fade" id="tab-hotels">
            <div class="card mb-3" data-repeater>
                <div class="card-header d-flex justify-content-between align-items-center">
                    Hotels <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add Hotel</button>
                </div>
                <div class="card-body" data-repeater-list>
                    @foreach ($package->hotels ?? [] as $i => $hotel)
                        <div class="repeater-row">
                            <div class="row g-2">
                                <div class="col-md-3"><input type="text" name="hotels[{{ $i }}][hotel_name]" value="{{ $hotel->hotel_name }}" class="form-control" placeholder="Hotel Name"></div>
                                <div class="col-md-2"><input type="text" name="hotels[{{ $i }}][hotel_category]" value="{{ $hotel->hotel_category }}" class="form-control" placeholder="4 Star"></div>
                                <div class="col-md-2"><input type="text" name="hotels[{{ $i }}][room_type]" value="{{ $hotel->room_type }}" class="form-control" placeholder="Deluxe"></div>
                                <div class="col-md-2"><input type="number" name="hotels[{{ $i }}][nights]" value="{{ $hotel->nights }}" class="form-control" placeholder="Nights"></div>
                                <div class="col-md-2"><input type="text" name="hotels[{{ $i }}][meal_plan]" value="{{ $hotel->meal_plan }}" class="form-control" placeholder="Breakfast"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <template>
                    <div class="repeater-row">
                        <div class="row g-2">
                            <div class="col-md-3"><input type="text" name="hotels[__INDEX__][hotel_name]" class="form-control" placeholder="Hotel Name"></div>
                            <div class="col-md-2"><input type="text" name="hotels[__INDEX__][hotel_category]" class="form-control" placeholder="4 Star"></div>
                            <div class="col-md-2"><input type="text" name="hotels[__INDEX__][room_type]" class="form-control" placeholder="Deluxe"></div>
                            <div class="col-md-2"><input type="number" name="hotels[__INDEX__][nights]" class="form-control" placeholder="Nights"></div>
                            <div class="col-md-2"><input type="text" name="hotels[__INDEX__][meal_plan]" class="form-control" placeholder="Breakfast"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="card" data-repeater>
                <div class="card-header d-flex justify-content-between align-items-center">
                    Departure Dates <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add Date</button>
                </div>
                <div class="card-body" data-repeater-list>
                    @foreach ($package->departures ?? [] as $i => $departure)
                        <div class="repeater-row">
                            <div class="row g-2">
                                <div class="col-md-4"><input type="date" name="departures[{{ $i }}][departure_date]" value="{{ $departure->departure_date?->format('Y-m-d') }}" class="form-control"></div>
                                <div class="col-md-3"><input type="number" step="0.01" name="departures[{{ $i }}][price]" value="{{ $departure->price }}" class="form-control" placeholder="Price"></div>
                                <div class="col-md-3"><input type="number" name="departures[{{ $i }}][seats]" value="{{ $departure->seats }}" class="form-control" placeholder="Seats"></div>
                                <div class="col-md-2 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <template>
                    <div class="repeater-row">
                        <div class="row g-2">
                            <div class="col-md-4"><input type="date" name="departures[__INDEX__][departure_date]" class="form-control"></div>
                            <div class="col-md-3"><input type="number" step="0.01" name="departures[__INDEX__][price]" class="form-control" placeholder="Price"></div>
                            <div class="col-md-3"><input type="number" name="departures[__INDEX__][seats]" class="form-control" placeholder="Seats"></div>
                            <div class="col-md-2 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- FAQS --}}
        <div class="tab-pane fade" id="tab-faqs">
            <div class="card" data-repeater>
                <div class="card-header d-flex justify-content-between align-items-center">
                    FAQs <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add FAQ</button>
                </div>
                <div class="card-body" data-repeater-list>
                    @foreach ($package->faqs ?? [] as $i => $faq)
                        <div class="repeater-row">
                            <div class="row g-2">
                                <div class="col-md-11"><input type="text" name="faqs[{{ $i }}][question]" value="{{ $faq->question }}" class="form-control" placeholder="Question"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                                <div class="col-12"><textarea name="faqs[{{ $i }}][answer]" rows="2" class="form-control" placeholder="Answer">{{ $faq->answer }}</textarea></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <template>
                    <div class="repeater-row">
                        <div class="row g-2">
                            <div class="col-md-11"><input type="text" name="faqs[__INDEX__][question]" class="form-control" placeholder="Question"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                            <div class="col-12"><textarea name="faqs[__INDEX__][answer]" rows="2" class="form-control" placeholder="Answer"></textarea></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- POLICIES --}}
        <div class="tab-pane fade" id="tab-policies">
            <div class="card">
                <div class="card-body">
                    @foreach (['terms_conditions' => 'Terms & Conditions', 'important_notes' => 'Important Notes', 'cancellation_policy' => 'Cancellation Policy', 'payment_policy' => 'Payment Policy'] as $field => $label)
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <textarea name="{{ $field }}" class="form-control ckeditor">{{ old($field, $package->{$field}) }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="tab-pane fade" id="tab-seo">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Meta Title</label><input type="text" name="meta_title" value="{{ old('meta_title', $package->meta_title) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $package->meta_keywords) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Meta Description</label><textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $package->meta_description) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Canonical URL</label><input type="url" name="canonical_url" value="{{ old('canonical_url', $package->canonical_url) }}" class="form-control"></div>
                        <div class="col-md-6">
                            <label class="form-label">Open Graph Image</label>
                            <input type="file" name="og_image_file" accept="image/*" class="form-control" data-preview="#pv_og">
                            <img id="pv_og" src="{{ $package->og_image ? media($package->og_image) : '' }}" class="mt-2 rounded border {{ $package->og_image ? '' : 'd-none' }}" style="max-height:70px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-brand px-4"><i class="far fa-floppy-disk me-1"></i>{{ $package->exists ? 'Update Package' : 'Save Package' }}</button>
        <a href="{{ route('admin.packages.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>

@if ($package->exists)
    @foreach ($package->galleries as $image)
        <form id="delimg{{ $image->id }}" action="{{ route('admin.packages.gallery.destroy', $image->id) }}" method="POST" class="d-none">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endif
@endsection
