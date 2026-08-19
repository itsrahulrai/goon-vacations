@php
    /** Renders one form control from the CRUD field schema. */
    $name = $field['name'];
    $type = $field['type'] ?? 'text';
    $label = $field['label'] ?? \Illuminate\Support\Str::headline($name);
    $col = $field['col'] ?? 6;
    $current = old($name, data_get($item ?? null, $name));
    $required = str_contains(implode('|', (array) ($field['rules'] ?? [])), 'required');
@endphp

<div class="col-md-{{ $col }}">
    @if ($type === 'checkbox')
        <div class="form-check form-switch mt-4 pt-2">
            <input type="hidden" name="{{ $name }}" value="0">
            <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" id="f_{{ $name }}" @checked((bool) old($name, data_get($item ?? null, $name, $name === 'status')))>
            <label class="form-check-label" for="f_{{ $name }}">{{ $label }}</label>
        </div>
    @else
        <label class="form-label">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>

        @if ($type === 'textarea')
            <textarea name="{{ $name }}" rows="{{ $field['rows'] ?? 3 }}" class="form-control @error($name) is-invalid @enderror">{{ $current }}</textarea>

        @elseif ($type === 'editor')
            <textarea name="{{ $name }}" class="form-control ckeditor @error($name) is-invalid @enderror">{{ $current }}</textarea>

        @elseif ($type === 'select')
            <select name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
                <option value="">{{ $field['placeholder'] ?? '— Select —' }}</option>
                @foreach ($field['options'] ?? [] as $value => $text)
                    <option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $text }}</option>
                @endforeach
            </select>

        @elseif ($type === 'image')
            <input type="file" name="{{ $name }}" accept="image/*" class="form-control @error($name) is-invalid @enderror" data-preview="#preview_{{ $name }}">
            <img id="preview_{{ $name }}" src="{{ $current ? media($current) : '' }}" class="mt-2 rounded border {{ $current ? '' : 'd-none' }}" style="max-height:70px;">

        @elseif ($type === 'color')
            <input type="text" name="{{ $name }}" value="{{ $current }}" class="form-control @error($name) is-invalid @enderror" placeholder="#28a745">

        @elseif ($type === 'date')
            <input type="date" name="{{ $name }}" value="{{ $current instanceof \Carbon\Carbon ? $current->format('Y-m-d') : $current }}" class="form-control @error($name) is-invalid @enderror">

        @elseif ($type === 'number')
            <input type="number" step="{{ $field['step'] ?? 'any' }}" name="{{ $name }}" value="{{ $current }}" class="form-control @error($name) is-invalid @enderror">

        @else
            <input type="text" name="{{ $name }}" value="{{ $current }}" class="form-control @error($name) is-invalid @enderror">
        @endif

        @if (! empty($field['hint']))
            <div class="form-text">{{ $field['hint'] }}</div>
        @endif

        @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @endif
</div>
