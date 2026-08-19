<!-- breadcrumb -->
<div class="site-breadcrumb" style="background: url({{ media($banner ?? null, 'assets/img/breadcrumb/01.png') }})">
    <div class="container">
        <h3 class="breadcrumb-title">{{ $title }}</h3>
        <ul class="breadcrumb-menu">
            <li><a href="{{ route('home') }}">Home</a></li>
            @foreach ($crumbs ?? [] as $label => $link)
                <li><a href="{{ $link }}">{{ $label }}</a></li>
            @endforeach
            <li class="active">{{ $title }}</li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->
