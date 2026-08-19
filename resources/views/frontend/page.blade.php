@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => $page->title, 'banner' => $page->banner])

    <div class="tour-single py-120">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-12">
                    <div class="tour-single-wrap">
                        <div class="tour-details">
                            {!! $page->content !!}
                        </div>
                    </div>
                </div>
                @if ($page->slug != 'about')
                    @include('frontend.partials.support-sidebar', [
                        'subject' => $page->title . ' Enquiry',
                    ])
                @endif
            </div>
        </div>
    </div>
@endsection
