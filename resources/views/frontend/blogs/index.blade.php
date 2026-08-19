@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'Blog'])

    <div class="blog-area py-120">
        <div class="container">
            <div class="row g-4">
                @forelse ($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item bg-white rounded-4 border shadow-sm overflow-hidden h-100">
                            <div class="blog-item-img">
                                <img src="{{ media($blog->image) }}" class="w-100" alt="{{ $blog->title }}" />
                            </div>
                            <div class="blog-item-info p-3">
                                <div class="blog-item-meta small text-muted mb-2">
                                    <span><i class="far fa-calendar me-1"></i>{{ $blog->published_at?->format('d M Y') }}</span>
                                    @if ($blog->author)<span class="ms-2"><i class="far fa-user me-1"></i>{{ $blog->author }}</span>@endif
                                </div>
                                <h4 class="blog-title fs-5"><a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h4>
                                <p class="text-muted small">{{ \Illuminate\Support\Str::limit($blog->excerpt, 120) }}</p>
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="theme-btn">Read More<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-info">No blog posts published yet.</div></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $blogs->links() }}</div>
        </div>
    </div>
@endsection
