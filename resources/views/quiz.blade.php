@extends('layouts.app')
@section('title', __('Skin Quiz'))
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
    <h3>{{ __('Find your skin type') }}</h3>
    <form method="POST" action="{{ route('quiz.result') }}" class="card p-4 mb-4">@csrf
        <h6>{{ __('1. How does your skin feel by midday?') }}</h6>
        @foreach(['oily' => 'Shiny and oily all over', 'dry' => 'Tight and dry', 'combination' => 'Oily T-zone, dry cheeks', 'sensitive' => 'Red or irritated easily'] as $v => $l)
            <div class="form-check"><input class="form-check-input" type="radio" name="skin_type" value="{{ $v }}" id="s{{ $v }}" required @checked(old('skin_type', $skinType) == $v)>
            <label class="form-check-label" for="s{{ $v }}">{{ __($l) }}</label></div>
        @endforeach

        <h6 class="mt-4">{{ __('2. What is your main concern?') }}</h6>
        @foreach(['acne' => 'Acne & breakouts', 'aging' => 'Fine lines & aging', 'dark_spots' => 'Dark spots', 'dryness' => 'Dryness'] as $v => $l)
            <div class="form-check"><input class="form-check-input" type="radio" name="concern" value="{{ $v }}" id="c{{ $v }}" required>
            <label class="form-check-label" for="c{{ $v }}">{{ __($l) }}</label></div>
        @endforeach
        <button class="btn btn-brand mt-4">{{ __('Show my products') }}</button>
    </form>

    @if($products)
        <h5>{{ __('Recommended for :skin skin', ['skin' => __(ucfirst($skinType))]) }}</h5>
    @endif
</div></div>

@if($products)
<div class="row g-4">
    @foreach($products as $product)
        <div class="col-6 col-md-4">@include('partials.product-card')</div>
    @endforeach
</div>
@endif
@endsection
