<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;

class BlogController extends BaseCrudController
{
    protected string $model = Blog::class;
    protected string $routeName = 'admin.blogs';
    protected string $title = 'Blogs';
    protected string $singular = 'Blog';
    protected string $uploadFolder = 'blogs';
    protected string $orderColumn = 'id';

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200', 'col' => 8, 'list' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:200|unique:blogs,slug,{id}', 'col' => 4],
            ['name' => 'image', 'label' => 'Featured Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 4, 'list' => true],
            ['name' => 'author', 'label' => 'Author', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'col' => 4],
            ['name' => 'published_at', 'label' => 'Publish Date', 'type' => 'date', 'rules' => 'nullable|date', 'col' => 4, 'list' => true],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rules' => 'nullable|string|max:500', 'col' => 12],
            ['name' => 'content', 'label' => 'Content', 'type' => 'editor', 'rules' => 'nullable|string', 'col' => 12],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_keywords', 'label' => 'Meta Keywords', 'type' => 'text', 'rules' => 'nullable|string|max:500', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:500', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'canonical_url', 'label' => 'Canonical URL', 'type' => 'text', 'rules' => 'nullable|url|max:255', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'og_image', 'label' => 'Open Graph Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096', 'col' => 6, 'group' => 'SEO'],
            ['name' => 'status', 'label' => 'Published', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 3, 'list' => true],
        ];
    }
}
