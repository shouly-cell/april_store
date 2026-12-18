<div class="card h-100 product-card">
    <a href="{{ route('products.show', $product) }}">
        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
    </a>
    <div class="card-body d-flex flex-column">
        <small class="text-muted">{{ $product->category->name }}</small>
        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
            <h6 class="mt-1">{{ $product->name }}</h6>
        </a>
        <span class="badge badge-skin align-self-start mb-2">{{ __(':skin skin', ['skin' => __(ucfirst($product->skin_type))]) }}</span>
        <p class="fw-bold mb-3">${{ number_format($product->price, 2) }}</p>
        <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto">@csrf
            <button class="btn btn-brand w-100" @disabled($product->stock < 1)>
                {{ $product->stock < 1 ? __('Out of stock') : __('Add to cart') }}
            </button>
        </form>
    </div>
</div>
