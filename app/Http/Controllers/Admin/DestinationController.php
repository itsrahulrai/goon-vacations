<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Destination;

class DestinationController extends BaseCrudController
{
    protected string $model = Destination::class;
    protected string $routeName = 'admin.destinations';
    protected string $title = 'Destinations';
    protected string $singular = 'Destination';
    protected string $uploadFolder = 'destinations';
    protected array $with = ['category'];

    protected function fields(): array
    {
        return [
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'rules' => 'required|exists:categories,id', 'col' => 6, 'list' => true,
                'options' => Category::type('package')->ordered()->pluck('name', 'id')->toArray(), 'relation' => 'category'],
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:150|unique:destinations,slug,{id}', 'col' => 6],
            ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'hint' => 'e.g. Bangkok & Phuket'],
            ['name' => 'image', 'label' => 'Slider Image (home destinations)', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 4, 'list' => true],
            ['name' => 'thumbnail', 'label' => 'Tour Card Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 4],
            ['name' => 'banner', 'label' => 'Banner Image', 'type' => 'image', 'rules' => 'nullable|image|max:6144', 'col' => 4],
            ['name' => 'badge', 'label' => 'Badge Text', 'type' => 'text', 'rules' => 'nullable|string|max:50', 'col' => 3, 'list' => true],
            ['name' => 'badge_color', 'label' => 'Badge Colour', 'type' => 'color', 'rules' => 'nullable|string|max:20', 'col' => 3],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 3, 'list' => true],
            ['name' => 'show_on_home', 'label' => 'Show in Home Slider', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000', 'col' => 12],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_keywords', 'label' => 'Meta Keywords', 'type' => 'text', 'rules' => 'nullable|string|max:500', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:500', 'col' => 12, 'group' => 'SEO'],
            ['name' => 'featured', 'label' => 'Featured', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
