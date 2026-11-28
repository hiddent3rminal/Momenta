@extends('layouts.app')

@section('title', 'Your timelines')

@section('content')
    <section class="py-12 sm:py-16">
        <div class="mb-9 flex flex-wrap items-end justify-between gap-5">
            <div><p class="mb-2 text-xs font-semibold uppercase tracking-[.18em] text-[#718465]">Your space</p><h1 class="text-4xl">Good to see you, {{ auth()->user()->name }}.</h1><p class="mt-2 text-sm text-[#777a70]">Your stories, all in one place.</p></div>
            <a class="button button-primary" href="{{ route('timelines.create') }}"><span aria-hidden="true">＋</span> Create timeline</a>
        </div>
        @if ($timelines->isEmpty())
            <div class="panel px-6 py-16 text-center sm:px-12">
                <div class="mx-auto mb-5 grid h-14 w-14 place-items-center rounded-full bg-[#eef1e8] text-xl text-[#667c58]">✳</div>
                <h2 class="mb-2 text-2xl">A story starts somewhere.</h2>
                <p class="mx-auto mb-6 max-w-sm text-sm leading-6 text-[#777a70]">Create your first timeline and start collecting the moments that brought you here.</p>
                <a class="button button-primary" href="{{ route('timelines.create') }}">Create a timeline</a>
            </div>
        @else
            <div class="mb-3 flex items-center justify-between"><p class="text-xs font-semibold uppercase tracking-[.14em] text-[#898b82]">Your timelines</p><p class="text-xs text-[#898b82]">{{ $timelines->count() }} {{ Str::plural('story', $timelines->count()) }}</p></div>
            <div class="overflow-hidden rounded-lg border border-[#e6e7df] bg-white">
                @foreach ($timelines as $timeline)
                    <article class="flex flex-wrap items-center justify-between gap-4 border-b border-[#edeee8] px-5 py-5 last:border-0 sm:px-6">
                        <a class="min-w-[220px] flex-1" href="{{ route('timelines.show', $timeline) }}">
                            <h2 class="mb-2 text-xl">{{ $timeline->title }}</h2>
                            <div class="flex flex-wrap items-center gap-2"><span class="badge">{{ $timeline->type }}</span><span class="badge {{ $timeline->visibility === 'public' ? 'badge-public' : '' }}">{{ $timeline->visibility }}</span><span class="text-xs text-[#898b82]">{{ $timeline->events_count }} {{ Str::plural('event', $timeline->events_count) }}</span></div>
                        </a>
                        <div class="flex items-center gap-3">
                            <span class="hidden text-xs text-[#898b82] sm:block">Updated {{ $timeline->updated_at->diffForHumans() }}</span>
                            <a class="button button-quiet" href="{{ route('timelines.edit', $timeline) }}">Edit</a>
                            <form method="POST" action="{{ route('timelines.destroy', $timeline) }}" onsubmit="return confirm('Delete this timeline and all its events? This cannot be undone.')">@csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button></form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
