@extends('layouts.app')
@section('title', __('Event Report'))
@section('content')
<h3 class="mb-4">{{ __('Event report (business questions)') }}</h3>
@if($errors->has('payment'))
    <div class="alert alert-danger">{{ $errors->first('payment') }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">{{ __('Orders') }}</small><h4>{{ $orderCount }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">{{ __('Revenue') }}</small><h4>${{ number_format($revenue, 2) }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">{{ __('Overall conversion') }}</small><h4>{{ $overallRate }}%</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">{{ __('Quiz users conversion') }}</small><h4>{{ $quizRate }}%</h4></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h6>{{ __('Q1. Where do shoppers drop off? (unique visitors)') }}</h6>
            @php $first = max(1, $funnel['view_product']); @endphp
            @php $funnelLabels = ['view_product' => __('Product views'), 'add_to_cart' => __('Added to cart'), 'begin_checkout' => __('Checkout started'), 'purchase' => __('Purchases')]; @endphp
            @foreach($funnel as $step => $n)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $funnelLabels[$step] ?? $step }}</span><span>{{ $n }} ({{ round($n / $first * 100) }}%)</span></div>
                    <div class="progress"><div class="progress-bar" style="width: {{ round($n / $first * 100) }}%; background: var(--brand)"></div></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>{{ __('Q2. Which products are viewed most?') }}</h6>
            <table class="table table-sm mb-0"><tbody>
                @foreach($viewed as $v)<tr><td>{{ $v->name }}</td><td class="text-end">{{ __(':count views', ['count' => $v->total]) }}</td></tr>@endforeach
            </tbody></table>
            <h6 class="mt-3">{{ __('Which are added to cart most?') }}</h6>
            <table class="table table-sm mb-0"><tbody>
                @foreach($carted as $v)<tr><td>{{ $v->name }}</td><td class="text-end">{{ __(':count adds', ['count' => $v->total]) }}</td></tr>@endforeach
            </tbody></table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>{{ __('Q3. What skin types do visitors have? (quiz)') }}</h6>
            <table class="table table-sm mb-0"><tbody>
                @forelse($skinTypes as $s)<tr><td>{{ __(ucfirst($s->skin_type)) }}</td><td class="text-end">{{ $s->total }}</td></tr>
                @empty <tr><td class="text-muted">{{ __('No quiz data yet') }}</td></tr> @endforelse
            </tbody></table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>{{ __('Recent orders') }}</h6>
            <table class="table table-sm mb-0"><tbody>
                @foreach($recent as $o)
                    <tr><td>#{{ $o->id }}</td><td>{{ $o->user->name }}</td><td>${{ number_format($o->total, 2) }}</td><td>{{ $o->created_at->diffForHumans() }}</td></tr>
                @endforeach
            </tbody></table>
        </div>
    </div>
</div>

<section class="card p-3 mt-4">
    <h5>{{ __('QR payments awaiting verification') }}</h5>
    @forelse($pendingPayments as $payment)
        <div class="border-top py-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <b>{{ $payment->user->name }}</b> · {{ strtoupper($payment->payment_method) }} ·
                    ${{ number_format($payment->total, 2) }}
                    <div class="small text-muted">{{ __('Submitted') }} {{ $payment->created_at->translatedFormat('d M Y H:i') }}</div>
                </div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.payment-submissions.proof', $payment) }}" target="_blank" rel="noopener">{{ __('View payment proof') }}</a>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <form method="POST" action="{{ route('admin.payment-submissions.approve', $payment) }}" onsubmit="return confirm(@json(__('Verify this payment and create the customer order?')))">
                    @csrf
                    <button class="btn btn-sm btn-success">{{ __('Verify payment & place order') }}</button>
                </form>
                <form method="POST" action="{{ route('admin.payment-submissions.reject', $payment) }}" class="d-flex flex-grow-1 gap-2">
                    @csrf
                    <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="{{ __('Reason for rejection') }}" maxlength="500" required>
                    <button class="btn btn-sm btn-outline-danger">{{ __('Reject') }}</button>
                </form>
            </div>
            <small class="text-muted d-block mt-2">{{ __('Only approve after confirming the payment in your ABA/Wing account. Contact the customer if a refund is needed.') }}</small>
        </div>
    @empty
        <p class="text-muted mb-0">{{ __('No QR payments are awaiting verification.') }}</p>
    @endforelse
</section>

<hr class="my-5">
<h4 class="mb-3">{{ __('Product management') }}</h4>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="card p-4 mb-4">
    <h6>{{ __('Add product and picture') }}</h6>
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label class="form-label">{{ __('Name') }}</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('Category') }}</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">{{ __('Price') }}</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" required>
        </div>
        <div class="col-md-1">
            <label class="form-label">{{ __('Stock') }}</label>
            <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', 0) }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">{{ __('Skin type') }}</label>
            <select name="skin_type" class="form-select" required>
                @foreach(['all', 'oily', 'dry', 'combination', 'sensitive'] as $skinType)
                    <option value="{{ $skinType }}">{{ __(':skin skin', ['skin' => __(ucfirst($skinType))]) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">{{ __('Description') }}</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">{{ __('Ingredients') }}</label>
            <textarea name="ingredients" class="form-control" rows="3">{{ old('ingredients') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">{{ __('Picture') }}</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" required>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-brand" aria-label="{{ __('Add product') }}" title="{{ __('Add product') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th style="width:90px">{{ __('Picture') }}</th><th>{{ __('Product') }}</th><th style="width:130px">{{ __('Price') }}</th><th style="width:100px">{{ __('Stock') }}</th><th style="width:180px">{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded" style="width:72px;height:72px;object-fit:cover"></td>
                        <td>
                            <b>{{ $product->name }}</b><br>
                            <small class="text-muted">{{ $product->category->name }} · {{ __(':skin skin', ['skin' => __(ucfirst($product->skin_type))]) }}</small>
                        </td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#edit-{{ $product->id }}">{{ __('Edit') }}</button>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm(@json(__('Delete this product and picture?')))">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-{{ $product->id }}">
                        <td colspan="5" class="bg-light">
                            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="row g-2">
                                @csrf @method('PUT')
                                <div class="col-md-3">
                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ $product->name }}" required>
                                </div>
                                <div class="col-md-2">
                                    <select name="category_id" class="form-select form-select-sm" required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="price" class="form-control form-control-sm" step="0.01" min="0" value="{{ $product->price }}" required>
                                </div>
                                <div class="col-md-1">
                                    <input type="number" name="stock" class="form-control form-control-sm" min="0" value="{{ $product->stock }}" required>
                                </div>
                                <div class="col-md-2">
                                    <select name="skin_type" class="form-select form-select-sm" required>
                                        @foreach(['all', 'oily', 'dry', 'combination', 'sensitive'] as $skinType)
                                            <option value="{{ $skinType }}" @selected($product->skin_type === $skinType)>{{ __(':skin skin', ['skin' => __(ucfirst($skinType))]) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-sm btn-brand w-100">{{ __('Save') }}</button>
                                </div>
                                <div class="col-md-6">
                                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="{{ __('Description') }}">{{ $product->description }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <textarea name="ingredients" class="form-control form-control-sm" rows="2" placeholder="{{ __('Ingredients') }}">{{ $product->ingredients }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <small class="text-muted">{{ __('Choose a new picture to replace the current one.') }}</small>
                                </div>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
