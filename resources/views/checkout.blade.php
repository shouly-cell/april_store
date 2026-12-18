@extends('layouts.app')
@section('title', __('Checkout'))
@section('content')
<h3 class="mb-3">{{ __('Checkout') }}</h3>
<div class="row g-4">
    <div class="col-md-7">
        <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" class="card p-4">@csrf
            <div class="mb-3"><label class="form-label">{{ __('Full name') }}</label>
                <input name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>@error('name')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="mb-3"><label class="form-label">{{ __('Phone') }}</label>
                <input name="phone" class="form-control" value="{{ old('phone') }}" required>@error('phone')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="mb-3"><label class="form-label">{{ __('Delivery address') }}</label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>@error('address')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="mb-3"><label class="form-label">{{ __('Payment method') }}</label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                    <option value="cod" @selected(old('payment_method', 'cod') === 'cod')>{{ __('Cash on delivery') }}</option>
                    <option value="aba" @selected(old('payment_method') === 'aba') @disabled(!$qrAvailable['aba'])>ABA Pay @unless($qrAvailable['aba'])({{ __('QR not configured') }})@endunless</option>
                    <option value="wing" @selected(old('payment_method') === 'wing') @disabled(!$qrAvailable['wing'])>Wing @unless($qrAvailable['wing'])({{ __('QR not configured') }})@endunless</option>
                </select></div>
            @error('payment_method')<small class="text-danger d-block mb-3">{{ $message }}</small>@enderror
            <div id="payment-qr" class="mb-3 text-center" aria-live="polite" hidden>
                <h6 id="payment-qr-title"></h6>
                <img id="payment-qr-image" class="img-fluid border rounded p-2 mb-2" alt="" style="max-width: 260px" hidden>
                <p id="payment-qr-message" class="small text-muted mb-1"></p>
                <p class="small mb-0">{{ __('Pay the total of') }} <b>${{ number_format($total, 2) }}</b>, {{ __('then upload your payment receipt below. The order is created only after the admin verifies your payment.') }}</p>
            </div>
            <div id="payment-proof-field" class="mb-3" hidden>
                <label for="payment_proof" class="form-label">{{ __('Payment receipt') }}</label>
                <input id="payment_proof" type="file" name="payment_proof" class="form-control" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">{{ __('Upload a clear screenshot or image of the successful payment (max 5 MB).') }}</small>
                @error('payment_proof')<small class="text-danger d-block">{{ $message }}</small>@enderror
            </div>
            <button id="submit-checkout" class="btn btn-brand">{{ __('Place order') }}</button>
        </form>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <h6>{{ __('Order summary') }}</h6>
            @foreach($items as $i)
                <div class="d-flex justify-content-between small"><span>{{ $i->product->name }} × {{ $i->quantity }}</span><span>${{ number_format($i->subtotal, 2) }}</span></div>
            @endforeach
            <hr><div class="d-flex justify-content-between fw-bold"><span>{{ __('Total') }}</span><span>${{ number_format($total, 2) }}</span></div>
        </div>
    </div>
</div>
<script>
    (() => {
        const methodSelect = document.getElementById('payment_method');
        const qrPanel = document.getElementById('payment-qr');
        const qrTitle = document.getElementById('payment-qr-title');
        const qrImage = document.getElementById('payment-qr-image');
        const qrMessage = document.getElementById('payment-qr-message');
        const proofField = document.getElementById('payment-proof-field');
        const proofInput = document.getElementById('payment_proof');
        const submitButton = document.getElementById('submit-checkout');
        const qrOptions = {
            aba: { title: @json(__('Scan to pay with ABA Pay')), path: @json(asset('images/aba-qr.png')) },
            wing: { title: @json(__('Scan to pay with Wing')), path: @json(asset('images/wing-qr.png')) }
        };

        function updatePaymentQr() {
            const option = qrOptions[methodSelect.value];
            qrImage.hidden = true;
            proofField.hidden = !option;
            proofInput.required = Boolean(option);
            submitButton.textContent = option ? @json(__('Submit payment for verification')) : @json(__('Place order'));

            if (!option) {
                qrPanel.hidden = true;
                qrImage.removeAttribute('src');
                return;
            }

            qrPanel.hidden = false;
            qrTitle.textContent = option.title;
            qrImage.alt = option.title;
            qrMessage.textContent = @json(__('Confirm the order total with the payment app before sending.'));
            qrImage.onload = () => {
                qrImage.hidden = false;
            };
            qrImage.onerror = () => {
                qrMessage.textContent = @json(__('QR image not found. Add the shop QR image at public/images/')) +
                    (methodSelect.value === 'aba' ? 'aba-qr.png' : 'wing-qr.png') + '.';
            };
            qrImage.src = option.path;
        }

        methodSelect.addEventListener('change', updatePaymentQr);
        updatePaymentQr();
    })();
</script>
@endsection
