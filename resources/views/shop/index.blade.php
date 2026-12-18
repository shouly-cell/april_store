@extends('layouts.app')
@section('title', __('Shop'))
@section('content')
<h3 class="mb-3">{{ __('Shop') }}</h3>
<form class="row g-2 mb-4" method="GET">
    <div class="col-md-3">
        <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">{{ __('All categories') }}</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') == $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="skin_type" class="form-select" onchange="this.form.submit()">
            <option value="">{{ __('All skin types') }}</option>
            @foreach(['oily', 'dry', 'combination', 'sensitive'] as $s)
                <option value="{{ $s }}" @selected(request('skin_type') == $s)>{{ __(':skin skin', ['skin' => __(ucfirst($s))]) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><input class="form-control" name="q" placeholder="{{ __('Search...') }}" value="{{ request('q') }}"></div>
    <div class="col-md-2"><button class="btn btn-brand w-100">{{ __('Filter') }}</button></div>
</form>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-6 col-md-4">@include('partials.product-card')</div>
    @empty
        <p class="text-muted">{{ __('No products found.') }}</p>
    @endforelse
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
