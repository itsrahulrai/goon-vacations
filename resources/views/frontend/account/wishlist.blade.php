@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'My Wishlist'])

    <div class="py-120 account-page">
        <div class="container">
            <div class="row g-4">
                @include('frontend.account.nav')

                <div class="col-lg-9">
                    <div class="mb-4">
                        <h5 class="mb-0 section-heading">My Wishlist</h5>
                        <p class="mb-0 section-subtext">Packages and tours you've saved for later</p>
                    </div>

                    <div class="row g-4">
                        @forelse ($items as $entry)
                            @php $model = $entry->wishable; @endphp
                            @continue(! $model)
                            <div class="col-md-6 col-xl-4">
                                <div class="tour-item">
                                    <div class="tour-img">
                                        <img src="{{ media($model->thumbnail ?: $model->banner) }}" alt="{{ $model->name }}" />
                                        <img class="shape" src="{{ asset('assets/img/shape/01.png') }}" alt="" />
                                    </div>
                                    <div class="tour-content">
                                        <h4 class="tour-title"><a href="{{ $model->url }}">{{ $model->name }}</a></h4>
                                        <div class="tour-bottom d-flex align-items-center gap-2">
                                            <a href="{{ $model->url }}" class="theme-btn">View<i class="fas fa-arrow-right"></i></a>
                                            <form action="{{ route('account.wishlist.toggle') }}" method="POST" class="ms-auto">
                                                @csrf
                                                <input type="hidden" name="type" value="{{ $entry->wishable_type }}">
                                                <input type="hidden" name="id" value="{{ $entry->wishable_id }}">
                                                <button type="submit" class="btn-remove">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="wishlist-empty">
                                    <i class="far fa-heart"></i>
                                    Your wishlist is empty. Browse packages and tap the heart to save them here.
                                </div>
                            </div>
                        @endforelse
                    </div>
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
