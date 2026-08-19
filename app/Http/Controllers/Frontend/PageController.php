<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();

        return view('frontend.page', ['page' => $page, 'seo' => seo($page)]);
    }

    public function blogs(): View
    {
        return view('frontend.blogs.index', [
            'blogs' => Blog::published()->latest('published_at')->paginate(9),
            'seo' => seo(null, ['title' => 'Travel Blog | '.setting('site_name', 'Go On Vacations')]),
        ]);
    }

    public function blog(string $slug): View
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        return view('frontend.blogs.show', [
            'blog' => $blog,
            'recent' => Blog::published()->where('id', '!=', $blog->id)->latest('published_at')->limit(5)->get(),
            'seo' => seo($blog, ['og_image' => $blog->og_image ?: $blog->image]),
        ]);
    }
}
