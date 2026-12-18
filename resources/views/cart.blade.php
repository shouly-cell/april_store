@extends('layouts.app')
@section('title', __('Cart'))
@section('content')
<h3 class="mb-3">{{ __('Your cart') }}</h3>
@if($items->isEmpty())
    <p class="text-muted">{{ __('Your cart is empty.') }} <a href="{{ route('shop.index') }}">{{ __('Continue shopping') }}</a></p>
@else
<table class="table align-middle">
    <thead><tr><th>{{ __('Product') }}</th><th>{{ __('Price') }}</th><th style="width:150px">{{ __('Qty') }}</th><th>{{ __('Subtotal') }}</th><th></th></tr></thead>
    <tbody>
    @foreach($items as $i)
        <tr>
            <td>{{ $i->product->name }}</td>
            <td>${{ number_format($i->product->price, 2) }}</td>
            <td>
                <form method="POST" action="{{ route('cart.update', $i->product) }}" class="d-flex gap-1">@csrf @method('PATCH')
                    <input type="number" name="quantity" value="{{ $i->quantity }}" min="0" class="form-control form-control-sm">
                    <button class="btn btn-sm btn-outline-secondary">{{ __('OK') }}</button>
                </form>
            </td>
            <td>${{ number_format($i->subtotal, 2) }}</td>
            <td>
                <form method="POST" action="{{ route('cart.remove', $i->product) }}">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">{{ __('Remove') }}</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">{{ __('Total') }}</th><th colspan="2">${{ number_format($total, 2) }}</th></tr></tfoot>
</table>
<a href="{{ route('checkout.show') }}" class="btn btn-brand">{{ __('Proceed to checkout') }}</a>
@endif
@endsection
