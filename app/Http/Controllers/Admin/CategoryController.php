<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;

class CategoryController extends BaseCrudController
{
    protected string $model = Category::class;
    protected string $routeName = 'admin.categories';
    protected string $title = 'Package Categories';
    protected string $singular = 'Category';
    protected string $uploadFolder = 'categories';

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:150|unique:categories,slug,{id}', 'col' => 6, 'list' => true],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'rules' => 'required|in:package,cruise,service', 'col' => 4, 'list' => true,
                'options' => ['package' => 'Package', 'cruise' => 'Cruise', 'service' => 'Service']],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 4],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 4, 'list' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000', 'col' => 12],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
