@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => $blog->title, 'banner' => $blog->image])

    <div class="blog-area py-120">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-8">
                    <div class="bg-white p-4 rounded-4 border shadow-sm">
                        @if ($blog->image)
                            <img src="{{ media($blog->image) }}" class="img-fluid rounded-3 mb-4 w-100" alt="{{ $blog->title }}">
                        @endif
                        <div class="small text-muted mb-3">
                            <span><i class="far fa-calendar me-1"></i>{{ $blog->published_at?->format('d M Y') }}</span>
                            @if ($blog->author)<span class="ms-3"><i class="far fa-user me-1"></i>{{ $blog->author }}</span>@endif
                        </div>
                        <h2 class="mb-3">{{ $blog->title }}</h2>
                        <div class="tour-details">{!! $blog->content !!}</div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="sidebar bg-white p-4 rounded-4 border shadow-sm">
                        <h5 class="mb-3">Recent Posts</h5>
                        <ul class="list-unstyled mb-0">
                            @foreach ($recent as $post)
                                <li class="mb-3 pb-3 border-bottom">
                                    <a href="{{ route('blogs.show', $post->slug) }}" class="text-decoration-none text-dark fw-semibold">{{ $post->title }}</a>
                                    <div class="small text-muted">{{ $post->published_at?->format('d M Y') }}</div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
