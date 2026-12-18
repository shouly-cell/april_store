@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="row g-5">
    <div class="col-md-5"><img src="{{ $product->image_url }}" class="img-fluid rounded-4" alt="{{ $product->name }}"></div>
    <div class="col-md-7">
        <small class="text-muted">{{ $product->category->name }}</small>
        <h2>{{ $product->name }}</h2>
        <p class="mb-1">
            @if($product->reviews->count())
                {{ str_repeat('★', (int) round($avg)) }}{{ str_repeat('☆', 5 - (int) round($avg)) }}
                <small class="text-muted">{{ $avg }} ({{ __(':count reviews', ['count' => $product->reviews->count()]) }})</small>
            @else <small class="text-muted">{{ __('No reviews yet') }}</small> @endif
        </p>
        <h4 class="my-3">${{ number_format($product->price, 2) }}</h4>
        <p>{{ $product->description }}</p>
        <p><b>{{ __('Best for:') }}</b> {{ __(':skin skin', ['skin' => __(ucfirst($product->skin_type))]) }}</p>
        <p><b>{{ __('Ingredients:') }}</b> {{ $product->ingredients }}</p>
        <p class="text-muted small">{{ $product->stock > 0 ? __(':count in stock', ['count' => $product->stock]) : __('Out of stock') }}</p>

        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2">@csrf
            <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" class="form-control" style="width:90px">
            <button class="btn btn-brand" @disabled($product->stock < 1)>{{ __('Add to cart') }}</button>
        </form>
    </div>
</div>

<hr class="my-5">
<h5>{{ __('Reviews') }}</h5>
@foreach($product->reviews as $r)
    <div class="border-bottom py-2">
        <b>{{ $r->user->name }}</b> · {{ str_repeat('★', $r->rating) }}
        <p class="mb-0">{{ $r->comment }}</p>
    </div>
@endforeach

@auth
<form method="POST" action="{{ route('products.review', $product) }}" class="mt-4" style="max-width:500px">@csrf
    <h6>{{ __('Write a review') }}</h6>
    <select name="rating" class="form-select mb-2" required>
        @for($i = 5; $i >= 1; $i--) <option value="{{ $i }}">{{ __(':count stars', ['count' => $i]) }}</option> @endfor
    </select>
    <textarea name="comment" class="form-control mb-2" rows="3" placeholder="{{ __('Your experience...') }}"></textarea>
    <button class="btn btn-brand">{{ __('Submit review') }}</button>
</form>
@else
<p class="mt-3"><a href="{{ route('login') }}">{{ __('Login') }}</a> {{ __('to write a review.') }}</p>
@endauth
@endsection
