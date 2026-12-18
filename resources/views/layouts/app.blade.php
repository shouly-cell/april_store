<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('April Store')) | {{ __('April Store') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #c97b7b; --brand-dark: #a85f5f; --soft: #fbf1ef; }
        body { font-family: 'Poppins', sans-serif; background: #fffdfc; }
        html[lang="km"] body { font-family: 'Noto Sans Khmer', 'Poppins', sans-serif; }
        .navbar-brand { font-weight: 600; color: var(--brand-dark) !important; letter-spacing: .5px; }
        .btn-brand { background: var(--brand); color: #fff; border: 0; }
        .btn-brand:hover { background: var(--brand-dark); color: #fff; }
        .hero { background: var(--soft); border-radius: 1.5rem; padding: 4rem 2rem; }
        .product-card { border: 0; box-shadow: 0 2px 12px rgba(0,0,0,.06); border-radius: 1rem; overflow: hidden; }
        .product-card img { aspect-ratio: 1/1; object-fit: cover; }
        .badge-skin { background: var(--soft); color: var(--brand-dark); }
        footer { background: var(--soft); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">✿ {{ __('April Store') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="{{ __('Toggle navigation') }}"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}">{{ __('Shop') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('quiz.show') }}">{{ __('Skin Quiz') }}</a></li>
                @auth @if(auth()->user()->is_admin)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.report') }}" aria-label="{{ __('Admin report') }}" title="{{ __('Admin') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.8 1.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-2.6V20a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L7.6 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 6.4 14H6.2v-2.6h.2A1.7 1.7 0 0 0 8 10.4a1.7 1.7 0 0 0-.3-1.9L7.6 8.4l1.8-1.8.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 12.4 5v-.2H15V5a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.8 1.8-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2V14H21a1.7 1.7 0 0 0-1.6 1z"></path>
                            </svg>
                        </a>
                    </li>
                @endif @endauth
            </ul>
            <form class="d-flex me-3" action="{{ route('shop.index') }}">
                <input class="form-control form-control-sm" name="q" placeholder="{{ __('Search products') }}" value="{{ request('q') }}">
            </form>
            <a class="btn btn-outline-secondary btn-sm me-2 d-inline-flex align-items-center gap-1" href="{{ route('cart.index') }}" aria-label="{{ __('Cart (:count items)', ['count' => \App\Services\Cart::count()]) }}" title="{{ __('Cart') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1"></circle>
                    <circle cx="19" cy="20" r="1"></circle>
                    <path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"></path>
                </svg>
                <span>{{ \App\Services\Cart::count() }}</span>
            </a>
            @auth
                <a class="btn btn-link btn-sm text-decoration-none" href="{{ route('orders.index') }}">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" aria-label="{{ __('Logout') }}" title="{{ __('Logout') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 17l5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                            <path d="M14 4h4a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-4"></path>
                        </svg>
                    </button>
                </form>
            @else
                <a class="btn btn-sm btn-brand" href="{{ route('login') }}">{{ __('Login') }}</a>
            @endauth
            <div class="dropdown ms-2">
                <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Choose language') }}" title="{{ __('Choose language') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18"></path>
                        <path d="M12 3a14 14 0 0 1 0 18"></path>
                        <path d="M12 3a14 14 0 0 0 0 18"></path>
                    </svg>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @foreach(['en' => 'English', 'km' => 'Khmer'] as $locale => $label)
                        <li>
                            <form method="POST" action="{{ route('language.switch') }}">
                                @csrf
                                <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
                                <input type="hidden" name="locale" value="{{ $locale }}">
                                <button type="submit" class="dropdown-item @if(app()->getLocale() === $locale) active @endif">{{ $label }}</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @yield('content')
</main>

<footer class="py-4 mt-5 text-center text-muted small">
    © {{ date('Y') }} {{ __('April Store') }} · {{ __('Skincare E-commerce') }}
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
