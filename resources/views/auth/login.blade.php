@extends('layouts.app')
@section('title', __('Login'))
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
    <h3>{{ __('Login') }}</h3>
    <form method="POST" action="{{ route('login') }}" class="card p-4">@csrf
        <div class="mb-3"><label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')<small class="text-danger">{{ $message }}</small>@enderror</div>
        <div class="mb-3"><label class="form-label">{{ __('Password') }}</label>
            <input type="password" name="password" class="form-control" required></div>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label" for="rem">{{ __('Remember me') }}</label></div>
        <button class="btn btn-brand w-100">{{ __('Login') }}</button>
        <p class="mt-3 mb-0 small">{{ __('No account?') }} <a href="{{ route('register') }}">{{ __('Register') }}</a></p>
    </form>
</div></div>
@endsection
