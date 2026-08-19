<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;

class SliderController extends BaseCrudController
{
    protected string $model = Slider::class;
    protected string $routeName = 'admin.sliders';
    protected string $title = 'Hero Slider';
    protected string $singular = 'Slide';
    protected string $uploadFolder = 'sliders';

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'list' => true],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'image', 'label' => 'Slide Image', 'type' => 'image', 'rules' => 'nullable|image|max:6144', 'col' => 6, 'list' => true, 'hint' => 'Recommended 1920x750px'],
            ['name' => 'link', 'label' => 'Link URL', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'button_text', 'label' => 'Button Text', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'col' => 4],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 4, 'list' => true],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 4, 'list' => true],
        ];
    }
}
