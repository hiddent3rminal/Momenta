@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <section class="mx-auto max-w-[440px] py-16 sm:py-24">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">Welcome back</p>
        <h1 class="mb-2 text-4xl">Pick up where you left off.</h1>
        <p class="mb-8 text-sm text-[#777a70]">Log in to revisit the moments you’ve gathered.</p>
        <form class="panel p-6 sm:p-8" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="form-row"><label class="label" for="login">Email or username</label><input class="field" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus>@error('login')<p class="error">{{ $message }}</p>@enderror</div>
            <div class="form-row"><label class="label" for="password">Password</label><input class="field" id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<p class="error">{{ $message }}</p>@enderror</div>
            <label class="mb-5 flex items-center gap-2 text-sm text-[#777a70]"><input type="checkbox" name="remember" value="1" class="accent-[#667c58]"> Remember me</label>
            <button class="button button-primary w-full" type="submit">Log in</button>
            <p class="mt-6 text-center text-sm text-[#777a70]">New to Momenta? <a class="font-semibold text-[#566b49]" href="{{ route('register') }}">Create an account</a></p>
        </form>
    </section>
@endsection
