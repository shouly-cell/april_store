@extends('layouts.app')
@section('title', __('My Orders'))
@section('content')
<h3 class="mb-3">{{ __('My orders') }}</h3>
@if($paymentSubmissions->isNotEmpty())
    <h5 class="mb-3">{{ __('QR payment review') }}</h5>
    @foreach($paymentSubmissions as $payment)
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between">
                <b>{{ __(':method payment', ['method' => strtoupper($payment->payment_method)]) }} · ${{ number_format($payment->total, 2) }}</b>
                <span class="badge {{ $payment->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger' }}">{{ __(ucfirst($payment->status)) }}</span>
            </div>
            <small class="text-muted">{{ $payment->created_at->translatedFormat('d M Y H:i') }}</small>
            @if($payment->status === 'pending')
                <p class="small mb-0 mt-2">{{ __('Your payment proof is awaiting admin verification. The order will be created after it is approved.') }}</p>
            @else
                <p class="small mb-0 mt-2">{{ __('Reason:') }} {{ $payment->rejection_reason }}. {{ __('If you already paid, please contact the shop before paying again.') }}</p>
            @endif
        </div></div>
    @endforeach
@endif

@forelse($orders as $o)
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
            <b>{{ __('Order #:id', ['id' => $o->id]) }}</b>
            <span class="badge bg-secondary">{{ __(ucfirst($o->status)) }}</span>
        </div>
        <small class="text-muted">{{ $o->created_at->translatedFormat('d M Y H:i') }} · {{ strtoupper($o->payment_method) }}</small>
        <ul class="mt-2 mb-1">
            @foreach($o->items as $i) <li>{{ $i->product->name }} × {{ $i->quantity }} — ${{ number_format($i->price * $i->quantity, 2) }}</li> @endforeach
        </ul>
        <b>{{ __('Total:') }} ${{ number_format($o->total, 2) }}</b>
    </div></div>
@empty
    <p class="text-muted">{{ __('No confirmed orders yet. QR payment orders appear here after verification.') }}</p>
@endforelse
@endsection
