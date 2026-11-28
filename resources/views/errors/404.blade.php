@extends('layouts.app')

@section('title', 'Not found')

@section('content')
    <section class="py-24 text-center"><p class="mb-3 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">404 · Not found</p><h1 class="mb-3 text-4xl">This moment isn't here.</h1><p class="mb-6 text-sm text-[#777a70]">The page may have moved, or it may not be public.</p><a class="button button-outline" href="{{ route('home') }}">Back to Momenta</a></section>
@endsection
