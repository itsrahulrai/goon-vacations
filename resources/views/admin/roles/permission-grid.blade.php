<label class="form-label">Permissions</label>
<div class="row g-2">
    @foreach ($permissions as $module => $items)
        <div class="col-md-6">
            <div class="border rounded p-2 h-100">
                <div class="fw-semibold small text-uppercase text-muted mb-1">{{ str_replace('-', ' ', $module) }}</div>
                @foreach ($items as $permission)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                            id="p{{ $permission->id }}" @checked(in_array($permission->name, $assigned))>
                        <label class="form-check-label small" for="p{{ $permission->id }}">{{ \Illuminate\Support\Str::afterLast($permission->name, '.') }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
