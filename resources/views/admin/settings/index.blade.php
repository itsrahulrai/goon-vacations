@extends('admin.layouts.app')
@section('title', 'Settings')

@section('content')
<div class="row g-3">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header">Setting Groups</div>
            <ul class="list-group list-group-flush">
                @foreach ($schema as $key => $fields)
                    <li class="list-group-item {{ $group === $key ? 'active' : '' }}">
                        <a href="{{ route('admin.settings.index', ['group' => $key]) }}" class="{{ $group === $key ? 'text-white' : 'text-dark' }} text-decoration-none d-block">
                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">{{ ucfirst($group) }} Settings</div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="group" value="{{ $group }}">
                    <div class="row g-3">
                        @foreach ($schema[$group] as $key => [$label, $type])
                            @php $value = $values[$key] ?? null; @endphp
                            <div class="col-md-{{ $type === 'textarea' ? 12 : 6 }}">
                                <label class="form-label">{{ $label }}</label>

                                @if ($type === 'image')
                                    <input type="file" name="{{ $key }}" accept="image/*" class="form-control" data-preview="#pv_{{ $key }}">
                                    <img id="pv_{{ $key }}" src="{{ $value ? media($value) : '' }}" class="mt-2 rounded border {{ $value ? '' : 'd-none' }}" style="max-height:60px;">
                                @elseif ($type === 'textarea')
                                    <textarea name="{{ $key }}" rows="3" class="form-control">{{ $value }}</textarea>
                                @else
                                    <input type="text" name="{{ $key }}" value="{{ $value }}" class="form-control">
                                @endif
                            </div>
                        @endforeach

                        <div class="col-12">
                            <button class="btn btn-brand px-4"><i class="far fa-floppy-disk me-1"></i>Save Settings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
