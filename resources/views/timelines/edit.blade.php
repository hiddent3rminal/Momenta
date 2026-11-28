@extends('layouts.app')

@section('title', 'Edit '.$timeline->title)

@section('content')
    <section class="mx-auto max-w-[640px] py-12 sm:py-16">
        <a class="mb-7 inline-flex text-sm text-[#777a70] hover:text-stone-900" href="{{ route('timelines.show', $timeline) }}">← Back to timeline</a>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">Make it yours</p>
        <h1 class="mb-2 text-4xl">Edit timeline.</h1>
        <p class="mb-7 text-sm text-[#777a70]">Update the details or change who can see your timeline.</p>
        <form class="panel p-6 sm:p-8" method="POST" action="{{ route('timelines.update', $timeline) }}">
            @csrf @method('PUT')
            @include('timelines._form')
            <div class="mt-7 flex flex-wrap justify-end gap-3"><a class="button button-outline" href="{{ route('timelines.show', $timeline) }}">Cancel</a><button class="button button-primary" type="submit">Save changes</button></div>
        </form>
    </section>
@endsection
