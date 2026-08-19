@extends('admin.layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Add') . ' ' . $singular)

@section('content')
<form action="{{ $item->exists ? route($routeName.'.update', $item->id) : route($routeName.'.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div class="card mb-3">
        <div class="card-header">Basic Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Name <span class="text-danger">*</span></label><input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="form-control" placeholder="auto-generated"></div>
                <div class="col-md-4"><label class="form-label">Badge</label><input type="text" name="badge" value="{{ old('badge', $item->badge) }}" class="form-control" placeholder="Cruise Tour"></div>
                <div class="col-md-8"><label class="form-label">Page Heading</label><input type="text" name="title" value="{{ old('title', $item->title) }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" value="{{ old('location', $item->location) }}" class="form-control"></div>
                <div class="col-md-3">
                    <label class="form-label">Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control" data-preview="#pv_t">
                    <img id="pv_t" src="{{ $item->thumbnail ? media($item->thumbnail) : '' }}" class="mt-2 rounded border {{ $item->thumbnail ? '' : 'd-none' }}" style="max-height:60px;">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Banner</label>
                    <input type="file" name="banner" accept="image/*" class="form-control" data-preview="#pv_b">
                    <img id="pv_b" src="{{ $item->banner ? media($item->banner) : '' }}" class="mt-2 rounded border {{ $item->banner ? '' : 'd-none' }}" style="max-height:60px;">
                </div>
                <div class="col-12"><label class="form-label">Intro Paragraph</label><textarea name="intro" rows="3" class="form-control">{{ old('intro', $item->intro) }}</textarea></div>
                <div class="col-md-3"><label class="form-label">Starting Price</label><input type="number" step="0.01" name="starting_price" value="{{ old('starting_price', $item->starting_price) }}" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Offer Price</label><input type="number" step="0.01" name="offer_price" value="{{ old('offer_price', $item->offer_price) }}" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Rating</label><input type="number" step="0.1" max="5" name="rating" value="{{ old('rating', $item->rating) }}" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" class="form-control"></div>
                <div class="col-md-2 d-flex flex-column justify-content-end">
                    <div class="form-check form-switch">
                        <input type="hidden" name="featured" value="0">
                        <input class="form-check-input" type="checkbox" name="featured" value="1" id="cf" @checked(old('featured', $item->featured))>
                        <label class="form-check-label" for="cf">Featured</label>
                    </div>
                    <div class="form-check form-switch">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="cs" @checked(old('status', $item->status ?? true))>
                        <label class="form-check-label" for="cs">Active</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3" data-repeater>
        <div class="card-header d-flex justify-content-between align-items-center">
            Content Blocks <button type="button" class="btn btn-sm btn-brand" data-repeater-add><i class="fas fa-plus me-1"></i>Add Block</button>
        </div>
        <div class="card-body" data-repeater-list>
            @foreach ($item->exists ? $item->blocks : [] as $i => $block)
                <div class="repeater-row">
                    <div class="row g-2">
                        <div class="col-md-11"><input type="text" name="blocks[{{ $i }}][title]" value="{{ $block->title }}" class="form-control" placeholder="Block Title (e.g. Overview & Highlights)"></div>
                        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                        <div class="col-md-6"><textarea name="blocks[{{ $i }}][body]" rows="4" class="form-control" placeholder="Paragraph text (optional)">{{ $block->body }}</textarea></div>
                        <div class="col-md-6"><textarea name="blocks[{{ $i }}][items]" rows="4" class="form-control" placeholder="Bullet points — one per line (HTML allowed)">{{ implode("\n", (array) $block->items) }}</textarea></div>
                    </div>
                </div>
            @endforeach
        </div>
        <template>
            <div class="repeater-row">
                <div class="row g-2">
                    <div class="col-md-11"><input type="text" name="blocks[__INDEX__][title]" class="form-control" placeholder="Block Title"></div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-repeater-remove><i class="far fa-trash"></i></button></div>
                    <div class="col-md-6"><textarea name="blocks[__INDEX__][body]" rows="4" class="form-control" placeholder="Paragraph text (optional)"></textarea></div>
                    <div class="col-md-6"><textarea name="blocks[__INDEX__][items]" rows="4" class="form-control" placeholder="Bullet points — one per line"></textarea></div>
                </div>
            </div>
        </template>
    </div>

    <div class="card mb-3">
        <div class="card-header">Call To Action Box</div>
        <div class="card-body row g-3">
            <div class="col-md-5"><label class="form-label">CTA Title</label><input type="text" name="cta_title" value="{{ old('cta_title', $item->cta_title) }}" class="form-control"></div>
            <div class="col-md-7"><label class="form-label">CTA Text</label><textarea name="cta_text" rows="2" class="form-control">{{ old('cta_text', $item->cta_text) }}</textarea></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">SEO</div>
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label">Meta Title</label><input type="text" name="meta_title" value="{{ old('meta_title', $item->meta_title) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $item->meta_keywords) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Meta Description</label><textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $item->meta_description) }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Canonical URL</label><input type="url" name="canonical_url" value="{{ old('canonical_url', $item->canonical_url) }}" class="form-control"></div>
            <div class="col-md-3">
                <label class="form-label">Open Graph Image</label>
                <input type="file" name="og_image_file" accept="image/*" class="form-control" data-preview="#pv_og">
                <img id="pv_og" src="{{ $item->og_image ? media($item->og_image) : '' }}" class="mt-2 rounded border {{ $item->og_image ? '' : 'd-none' }}" style="max-height:60px;">
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-brand px-4"><i class="far fa-floppy-disk me-1"></i>{{ $item->exists ? 'Update' : 'Save' }}</button>
        <a href="{{ route($routeName.'.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection
