@extends('layouts.app')
@section('title', __('Home'))
@section('content')
<div class="hero text-center mb-5">
    <h1 class="fw-light">{{ __('Healthy skin starts with the') }} <b>{{ __('right routine') }}</b></h1>
    <p class="text-muted mb-4">{{ __('Take our 1-minute skin quiz and get products picked for your skin type.') }}</p>
    <a href="{{ route('quiz.show') }}" class="btn btn-brand btn-lg me-2">{{ __('Take the skin quiz') }}</a>
    <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-lg">{{ __('Shop all') }}</a>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach($categories as $c)
        <a class="btn btn-outline-secondary btn-sm rounded-pill" href="{{ route('shop.index', ['category' => $c->slug]) }}">{{ $c->name }}</a>
    @endforeach
</div>

<h4 class="mb-3">{{ __('New arrivals') }}</h4>
<div class="row g-4">
    @foreach($products as $product)
        <div class="col-6 col-md-3">@include('partials.product-card')</div>
    @endforeach
</div>
@endsection
