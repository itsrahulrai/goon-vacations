<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;

class PageController extends BaseCrudController
{
    protected string $model = Page::class;
    protected string $routeName = 'admin.pages';
    protected string $title = 'Pages';
    protected string $singular = 'Page';
    protected string $uploadFolder = 'pages';
    protected string $orderColumn = 'id';

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200', 'col' => 8, 'list' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:200|unique:pages,slug,{id}', 'col' => 4, 'list' => true],
            ['name' => 'banner', 'label' => 'Banner Image', 'type' => 'image', 'rules' => 'nullable|image|max:6144', 'col' => 6],
            ['name' => 'content', 'label' => 'Content', 'type' => 'editor', 'rules' => 'nullable|string', 'col' => 12],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_keywords', 'label' => 'Meta Keywords', 'type' => 'text', 'rules' => 'nullable|string|max:500', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:500', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'canonical_url', 'label' => 'Canonical URL', 'type' => 'text', 'rules' => 'nullable|url|max:255', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'og_image', 'label' => 'Open Graph Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
