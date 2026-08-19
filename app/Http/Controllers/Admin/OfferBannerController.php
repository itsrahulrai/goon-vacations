<?php

namespace App\Http\Controllers\Admin;

use App\Models\OfferBanner;

class OfferBannerController extends BaseCrudController
{
    protected string $model = OfferBanner::class;
    protected string $routeName = 'admin.offer-banners';
    protected string $title = 'Offer Banners';
    protected string $singular = 'Offer Banner';
    protected string $uploadFolder = 'offers';

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'list' => true],
            ['name' => 'image', 'label' => 'Banner Image', 'type' => 'image', 'rules' => 'nullable|image|max:6144', 'col' => 6, 'list' => true],
            ['name' => 'link', 'label' => 'Link URL', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 3, 'list' => true],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
