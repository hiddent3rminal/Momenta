@extends('layouts.app')

@section('title', $timeline->title)

@section('content')
    <article class="mx-auto max-w-4xl py-14 sm:py-20">
        <header class="mx-auto mb-14 max-w-2xl text-center">
            <p class="mb-4 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">{{ $timeline->type }} timeline</p>
            <h1 class="mb-4 text-5xl sm:text-6xl">{{ $timeline->title }}</h1>
            @if ($timeline->description)<p class="mx-auto mb-5 max-w-xl whitespace-pre-line text-base leading-7 text-[#777a70]">{{ $timeline->description }}</p>@endif
            <p class="text-sm text-[#898b82]">A story by <span class="font-semibold text-[#56594f]">{{ $timeline->user->name }}</span></p>
        </header>
        @if ($timeline->events->isEmpty())
            <div class="py-10 text-center text-sm text-[#898b82]">This story is just beginning.</div>
        @else
            <section class="relative mx-auto max-w-3xl py-3" aria-label="Timeline events">
                <div class="timeline-rail"></div>
                @foreach ($timeline->events as $event)
                    <article class="timeline-item"><span class="timeline-dot"></span><div class="event-card">
                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-[.13em] text-[#718465]">{{ $event->event_date->format('F j, Y') }}</p>
                        <h2 class="mb-2 text-2xl">{{ $event->title }}</h2>
                        @if ($event->description)<p class="whitespace-pre-line text-sm leading-6 text-[#777a70]">{{ $event->description }}</p>@endif
                    </div></article>
                @endforeach
            </section>
        @endif
        <footer class="mt-14 border-t border-[#e6e7df] pt-6 text-center text-xs text-[#898b82]">A timeline made with <a class="font-semibold text-[#566b49]" href="{{ route('home') }}">Momenta</a></footer>
    </article>
@endsection
