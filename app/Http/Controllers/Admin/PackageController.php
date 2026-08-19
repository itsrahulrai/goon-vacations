<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PackageRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageGallery;
use App\Services\FileUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function __construct(protected FileUploadService $uploader) {}

    public function index(Request $request): View
    {
        $packages = Package::query()
            ->with(['category:id,name', 'destination:id,name'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->boolean('status')))
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('admin.packages.index', [
            'packages' => $packages,
            'categories' => Category::type('package')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.packages.form', $this->formData(new Package(['status' => true, 'rating' => 5])));
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $package = DB::transaction(function () use ($request) {
            $package = Package::create($this->mainData($request));
            $this->syncRelations($package, $request);

            return $package;
        });

        return redirect()->route('admin.packages.edit', $package->id)
            ->with('success', 'Package created successfully.');
    }

    public function edit(Package $package): View
    {
        
        $package->load(['galleries', 'itineraries', 'hotels', 'departures', 'items', 'faqs']);

        return view('admin.packages.form', $this->formData($package));
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        DB::transaction(function () use ($request, $package) {
            $package->update($this->mainData($request, $package));
            $this->syncRelations($package, $request);
        });

        return back()->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return back()->with('success', 'Package deleted.');
    }

    public function toggle(Package $package): RedirectResponse
    {
        $package->update(['status' => ! $package->status]);

        return back()->with('success', 'Status updated.');
    }

    public function destroyGalleryImage(PackageGallery $image): RedirectResponse
    {
        $this->uploader->delete($image->image);
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    // ---------------------------------------------------------------- helpers

    protected function formData(Package $package): array
    {
        return [
            'package' => $package,
            'categories' => Category::type('package')->ordered()->get(),
            'destinations' => Destination::ordered()->get(),
        ];
    }

    protected function mainData(PackageRequest $request, ?Package $package = null): array
    {
        $data = $request->safe()->except(['gallery', 'itinerary', 'hotels', 'departures', 'faqs', 'inclusions', 'exclusions', 'highlights', 'og_image_file']);

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $this->uploader->upload($request->file($field), 'packages', $package?->{$field});
            } else {
                unset($data[$field]);
            }
        }

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = $this->uploader->upload($request->file('og_image_file'), 'packages', $package?->og_image);
        }

        return $data;
    }

    protected function syncRelations(Package $package, PackageRequest $request): void
    {
        // gallery: append new uploads
        foreach ($this->uploader->uploadMany($request->file('gallery'), 'packages') as $i => $path) {
            $package->galleries()->create(['image' => $path, 'sort_order' => $package->galleries()->count() + $i]);
        }

        // itinerary
        $package->itineraries()->delete();
        foreach ((array) $request->input('itinerary', []) as $i => $row) {
            if (blank($row['title'] ?? null)) {
                continue;
            }
            $package->itineraries()->create([
                'day_number' => $row['day_number'] ?? ($i + 1),
                'title' => $row['title'],
                'time_slot' => $row['time_slot'] ?? null,
                'description' => $row['description'] ?? null,
            ]);
        }

        // hotels
        $package->hotels()->delete();
        foreach ((array) $request->input('hotels', []) as $i => $row) {
            if (blank($row['hotel_name'] ?? null)) {
                continue;
            }
            $package->hotels()->create([
                'hotel_name' => $row['hotel_name'],
                'hotel_category' => $row['hotel_category'] ?? null,
                'room_type' => $row['room_type'] ?? null,
                'nights' => (int) ($row['nights'] ?? 1),
                'meal_plan' => $row['meal_plan'] ?? null,
                'sort_order' => $i,
            ]);
        }

        // departures
        $package->departures()->delete();
        foreach ((array) $request->input('departures', []) as $row) {
            if (blank($row['departure_date'] ?? null)) {
                continue;
            }
            $package->departures()->create([
                'departure_date' => $row['departure_date'],
                'price' => $row['price'] ?? null,
                'seats' => $row['seats'] ?? null,
                'status' => true,
            ]);
        }

        // faqs
        $package->faqs()->delete();
        foreach ((array) $request->input('faqs', []) as $i => $row) {
            if (blank($row['question'] ?? null)) {
                continue;
            }
            $package->faqs()->create([
                'question' => $row['question'],
                'answer' => $row['answer'] ?? '',
                'sort_order' => $i,
            ]);
        }

        // inclusions / exclusions / highlights
        $package->items()->delete();
        foreach (['inclusion' => 'inclusions', 'exclusion' => 'exclusions'] as $type => $key) {
            foreach (array_filter((array) $request->input($key, [])) as $i => $content) {
                $package->items()->create(['type' => $type, 'content' => $content, 'sort_order' => $i]);
            }
        }

        foreach ((array) $request->input('highlights', []) as $group) {
            $groupTitle = $group['title'] ?? 'Highlights';
            foreach (array_filter(preg_split('/\r\n|\r|\n/', (string) ($group['items'] ?? ''))) as $i => $line) {
                $package->items()->create([
                    'type' => 'highlight',
                    'group_title' => $groupTitle,
                    'content' => trim($line),
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
