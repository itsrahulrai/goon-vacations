<?php

namespace App\Http\Controllers\Admin;

use App\Models\HomeCard;

class HomeCardController extends BaseCrudController
{
    protected string $model = HomeCard::class;
    protected string $routeName = 'admin.home-cards';
    protected string $title = 'Home About Cards';
    protected string $singular = 'Card';
    protected string $uploadFolder = 'home-cards';

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 6, 'list' => true],
            ['name' => 'link', 'label' => 'Link URL', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'featured', 'label' => 'Wide Card', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 3],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
