<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends BaseCrudController
{
    protected string $model = Testimonial::class;
    protected string $routeName = 'admin.testimonials';
    protected string $title = 'Testimonials';
    protected string $singular = 'Testimonial';
    protected string $uploadFolder = 'testimonials';

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Customer Name', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'designation', 'label' => 'Designation', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'nullable|image|max:2048', 'col' => 6, 'list' => true],
            ['name' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number', 'rules' => 'nullable|integer|min:1|max:5', 'col' => 3, 'list' => true],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 3],
            ['name' => 'quote', 'label' => 'Review', 'type' => 'textarea', 'rules' => 'required|string|max:2000', 'col' => 12],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
