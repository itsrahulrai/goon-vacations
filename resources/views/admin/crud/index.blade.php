@extends('admin.layouts.app')
@section('title', $title)

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <span>{{ $title }} <span class="badge bg-secondary">{{ $items->total() }}</span></span>
        <div class="d-flex gap-2">
            <form action="" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-secondary">Search</button>
            </form>
            <a href="{{ route($routeName.'.create') }}" class="btn btn-sm btn-brand"><i class="fas fa-plus me-1"></i>Add {{ $singular }}</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px;">#</th>
                        @foreach ($fields as $field)
                            @continue(empty($field['list']))
                            <th>{{ $field['label'] }}</th>
                        @endforeach
                        <th class="text-end" style="width:150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            @foreach ($fields as $field)
                                @continue(empty($field['list']))
                                @php $value = data_get($item, $field['name']); @endphp
                                <td>
                                    @if (($field['type'] ?? '') === 'image')
                                        @if ($value)<img src="{{ media($value) }}" class="rounded border" style="height:42px;">@else<span class="text-muted">—</span>@endif
                                    @elseif (($field['type'] ?? '') === 'checkbox')
                                        <form action="{{ route($routeName.'.toggle', $item->id) }}" method="POST" class="d-inline">@csrf
                                            <button class="btn btn-sm btn-{{ $value ? 'success' : 'secondary' }} py-0 px-2">{{ $value ? 'Active' : 'Inactive' }}</button>
                                        </form>
                                    @elseif (! empty($field['relation']))
                                        {{ data_get($item, $field['relation'].'.'.($field['relation_label'] ?? 'name'), '—') }}
                                    @elseif ($value instanceof \Carbon\Carbon)
                                        {{ $value->format('d M Y') }}
                                    @else
                                        {{ \Illuminate\Support\Str::limit((string) $value, 60) ?: '—' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-end">
                                <a href="{{ route($routeName.'.edit', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="far fa-pen"></i></a>
                                <form action="{{ route($routeName.'.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm="Delete this {{ strtolower($singular) }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="99" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection
