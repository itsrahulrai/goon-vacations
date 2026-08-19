<?php

namespace App\Http\Controllers\Admin;

use App\Models\Activity;

class ActivityController extends BaseCrudController
{
    protected string $model = Activity::class;
    protected string $routeName = 'admin.activities';
    protected string $title = 'Activities';
    protected string $singular = 'Activity';
    protected string $uploadFolder = 'activities';

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:150|unique:activities,slug,{id}', 'col' => 6],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 6, 'list' => true],
            ['name' => 'link', 'label' => 'Link URL', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 3, 'list' => true],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
