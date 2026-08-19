<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Shared admin CRUD for entities that render as a "content block" page
 * (Cruises and Services use the identical detail layout).
 */
abstract class ContentEntityController extends Controller
{
    protected string $model;
    protected string $table;
    protected string $routeName;
    protected string $title;
    protected string $singular;
    protected string $uploadFolder;

    public function __construct(protected FileUploadService $uploader) {}

    public function index(Request $request): View
    {
        $items = $this->model::query()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.content.index', $this->viewData(['items' => $items]));
    }

    public function create(): View
    {
        return view('admin.content.form', $this->viewData(['item' => new $this->model(['status' => true])]));
    }

    public function store(Request $request): RedirectResponse
    {
        $item = DB::transaction(function () use ($request) {
            $item = $this->model::create($this->data($request));
            $this->syncBlocks($item, $request);

            return $item;
        });

        return redirect()->route($this->routeName.'.edit', $item->id)->with('success', $this->singular.' created.');
    }

    public function edit(int $id): View
    {
        $item = $this->model::with('blocks')->findOrFail($id);

        return view('admin.content.form', $this->viewData(['item' => $item]));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);

        DB::transaction(function () use ($request, $item) {
            $item->update($this->data($request, $item));
            $this->syncBlocks($item, $request);
        });

        return back()->with('success', $this->singular.' updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->model::findOrFail($id)->delete();

        return back()->with('success', $this->singular.' deleted.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $item->update(['status' => ! $item->status]);

        return back()->with('success', 'Status updated.');
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique($this->table, 'slug')->ignore($item?->id)],
            'badge' => ['nullable', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'banner' => ['nullable', 'image', 'max:6144'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'intro' => ['nullable', 'string'],
            'cta_title' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string'],
            'starting_price' => ['nullable', 'numeric', 'min:0'],
            'offer_price' => ['nullable', 'numeric', 'min:0'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.title' => ['nullable', 'string', 'max:255'],
            'blocks.*.body' => ['nullable', 'string'],
            'blocks.*.items' => ['nullable', 'string'],
        ];
    }

    protected function data(Request $request, ?Model $item = null): array
    {
        $data = $request->validate($this->rules($item));
        unset($data['blocks'], $data['og_image_file']);

        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');

        foreach (['thumbnail', 'banner'] as $f) {
            if ($request->hasFile($f)) {
                $data[$f] = $this->uploader->upload($request->file($f), $this->uploadFolder, $item?->{$f});
            } else {
                unset($data[$f]);
            }
        }

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = $this->uploader->upload($request->file('og_image_file'), $this->uploadFolder, $item?->og_image);
        }

        return $data;
    }

    protected function syncBlocks(Model $item, Request $request): void
    {
        $item->blocks()->delete();

        foreach ((array) $request->input('blocks', []) as $i => $block) {
            if (blank($block['title'] ?? null)) {
                continue;
            }

            $items = array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', (string) ($block['items'] ?? ''))
            )));

            $item->blocks()->create([
                'title' => $block['title'],
                'body' => $block['body'] ?? null,
                'items' => $items,
                'sort_order' => $i,
                'status' => true,
            ]);
        }
    }

    protected function viewData(array $extra = []): array
    {
        return array_merge([
            'routeName' => $this->routeName,
            'title' => $this->title,
            'singular' => $this->singular,
        ], $extra);
    }
}
