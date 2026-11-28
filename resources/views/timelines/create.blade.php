@extends('layouts.app')

@section('title', 'Create a timeline')

@section('content')
    <section class="mx-auto max-w-[640px] py-12 sm:py-16">
        <a class="mb-7 inline-flex text-sm text-[#777a70] hover:text-stone-900" href="{{ route('dashboard') }}">← Your timelines</a>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">A new beginning</p>
        <h1 class="mb-2 text-4xl">Start a timeline.</h1>
        <p class="mb-7 text-sm text-[#777a70]">Give your story a name. You can fill in the moments as they come.</p>
        <form class="panel p-6 sm:p-8" method="POST" action="{{ route('timelines.store') }}">
            @csrf
            @include('timelines._form')
            <div class="mt-7 flex flex-wrap justify-end gap-3"><a class="button button-outline" href="{{ route('dashboard') }}">Cancel</a><button class="button button-primary" type="submit">Create timeline</button></div>
        </form>
    </section>
@endsection
