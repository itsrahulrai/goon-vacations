<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Generic admin CRUD driven by a field schema. Concrete modules only declare
 * their model, labels and fields — index/create/store/edit/update/destroy are shared.
 */
abstract class BaseCrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $routeName;      // e.g. admin.sliders
    protected string $title;          // e.g. Sliders
    protected string $singular;       // e.g. Slider
    protected string $uploadFolder = 'general';
    protected array $with = [];
    protected string $orderColumn = 'sort_order';

    public function __construct(protected FileUploadService $uploader) {}

    /**
     * Field schema.
     * Each entry: ['name' => .., 'label' => .., 'type' => text|textarea|editor|number|select|image|checkbox|color|date,
     *              'rules' => [..], 'options' => [], 'col' => 6, 'hint' => '', 'list' => true]
     */
    abstract protected function fields(): array;

    protected function query()
    {
        return $this->model::query()->with($this->with);
    }

    public function index(Request $request): View
    {
        $items = $this->query()
            ->when($request->filled('q'), fn ($q) => $q->where($this->searchColumn(), 'like', '%'.$request->string('q').'%'))
            ->orderBy($this->orderColumn)
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.crud.index', $this->viewData(['items' => $items]));
    }

    public function create(): View
    {
        $item = new $this->model;

        return view('admin.crud.form', $this->viewData(['item' => $item]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data = $this->handleFiles($request, $data);

        $item = $this->model::create($data);
        $this->afterSave($item, $request);

        return redirect()->route($this->routeName.'.index')->with('success', $this->singular.' created successfully.');
    }

    public function edit(int $id): View
    {
        $item = $this->model::findOrFail($id);

        return view('admin.crud.form', $this->viewData(['item' => $item]));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);

        $data = $this->validated($request, $item);
        $data = $this->handleFiles($request, $data, $item);

        $item->update($data);
        $this->afterSave($item, $request);

        return redirect()->route($this->routeName.'.index')->with('success', $this->singular.' updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);

        foreach ($this->fields() as $f) {
            if (($f['type'] ?? '') === 'image') {
                $this->uploader->delete($item->{$f['name']});
            }
        }

        $item->delete();

        return back()->with('success', $this->singular.' deleted successfully.');
    }

    /** Toggle the status column from the list screen. */
    public function toggle(int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $item->status = ! $item->status;
        $item->save();

        return back()->with('success', 'Status updated.');
    }

    // ---------------------------------------------------------------- helpers

    protected function validated(Request $request, ?Model $item = null): array
    {
        $rules = [];
        foreach ($this->fields() as $f) {
            $rule = $f['rules'] ?? ['nullable'];
            if (is_string($rule)) {
                $rule = explode('|', $rule);
            }
            $rule = array_map(fn ($r) => is_string($r) ? str_replace('{id}', (string) ($item->id ?? 0), $r) : $r, $rule);
            $rules[$f['name']] = $rule;
        }

        $data = $request->validate($rules);

        foreach ($this->fields() as $f) {
            if (($f['type'] ?? '') === 'checkbox') {
                $data[$f['name']] = $request->boolean($f['name']);
            }
        }

        return $data;
    }

    protected function handleFiles(Request $request, array $data, ?Model $item = null): array
    {
        foreach ($this->fields() as $f) {
            if (($f['type'] ?? '') !== 'image') {
                continue;
            }
            $name = $f['name'];
            if ($request->hasFile($name)) {
                $data[$name] = $this->uploader->upload($request->file($name), $this->uploadFolder, $item?->{$name});
            } else {
                unset($data[$name]);
            }
        }

        return $data;
    }

    protected function afterSave(Model $item, Request $request): void
    {
        //
    }

    protected function searchColumn(): string
    {
        return 'name';
    }

    protected function viewData(array $extra = []): array
    {
        return array_merge([
            'fields' => $this->fields(),
            'routeName' => $this->routeName,
            'title' => $this->title,
            'singular' => $this->singular,
        ], $extra);
    }
}
