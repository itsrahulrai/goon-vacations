@extends('admin.layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Add') . ' ' . $singular)

@section('content')
@php
    $groups = collect($fields)->groupBy(fn ($f) => $f['group'] ?? 'Details');
@endphp

<form action="{{ $item->exists ? route($routeName.'.update', $item->id) : route($routeName.'.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    @foreach ($groups as $groupName => $groupFields)
        <div class="card mb-3">
            <div class="card-header">{{ $groupName }}</div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($groupFields as $field)
                        @include('admin.partials.field', ['field' => $field, 'item' => $item])
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-brand px-4"><i class="far fa-floppy-disk me-1"></i>{{ $item->exists ? 'Update' : 'Save' }}</button>
        <a href="{{ route($routeName.'.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection
