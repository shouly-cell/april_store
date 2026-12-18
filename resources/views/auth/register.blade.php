@extends('layouts.app')
@section('title', __('Register'))
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
    <h3>{{ __('Create account') }}</h3>
    <form method="POST" action="{{ route('register') }}" class="card p-4">@csrf
        <div class="mb-3"><label class="form-label">{{ __('Name') }}</label>
            <input name="name" class="form-control" value="{{ old('name') }}" required>@error('name')<small class="text-danger">{{ $message }}</small>@enderror</div>
        <div class="mb-3"><label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>@error('email')<small class="text-danger">{{ $message }}</small>@enderror</div>
        <div class="mb-3"><label class="form-label">{{ __('Password') }}</label>
            <input type="password" name="password" class="form-control" required>@error('password')<small class="text-danger">{{ $message }}</small>@enderror</div>
        <div class="mb-3"><label class="form-label">{{ __('Confirm password') }}</label>
            <input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-brand w-100">{{ __('Register') }}</button>
        <p class="mt-3 mb-0 small">{{ __('Already registered?') }} <a href="{{ route('login') }}">{{ __('Login') }}</a></p>
    </form>
</div></div>
@endsection
