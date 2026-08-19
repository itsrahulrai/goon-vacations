@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.content-entity', ['item' => $item, 'showBooking' => false])
@endsection
