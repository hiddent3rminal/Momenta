@extends('layouts.app')

@section('title', 'Create an account')

@section('content')
    <section class="mx-auto max-w-[480px] py-12 sm:py-16">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">Start with a moment</p>
        <h1 class="mb-2 text-4xl">Make a little room for your story.</h1>
        <p class="mb-7 text-sm text-[#777a70]">Create an account. Your first timeline is just around the corner.</p>
        <form class="panel p-6 sm:p-8" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-row"><label class="label" for="name">Your name</label><input class="field" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<p class="error">{{ $message }}</p>@enderror</div>
            <div class="form-row"><label class="label" for="username">Username</label><input class="field" id="username" name="username" value="{{ old('username') }}" autocomplete="username" minlength="3" maxlength="30" required>@error('username')<p class="error">{{ $message }}</p>@enderror</div>
            <div class="form-row"><label class="label" for="email">Email address</label><input class="field" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<p class="error">{{ $message }}</p>@enderror</div>
            <div class="form-row"><label class="label" for="password">Password</label><input class="field" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required><p class="mt-1 text-xs text-[#898b82]">At least 8 characters.</p>@error('password')<p class="error">{{ $message }}</p>@enderror</div>
            <div class="form-row"><label class="label" for="password_confirmation">Confirm password</label><input class="field" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>@error('password_confirmation')<p class="error">{{ $message }}</p>@enderror</div>
            <button class="button button-primary w-full" type="submit">Create your account</button>
            <p class="mt-6 text-center text-sm text-[#777a70]">Already have an account? <a class="font-semibold text-[#566b49]" href="{{ route('login') }}">Log in</a></p>
        </form>
    </section>
@endsection
