@extends('layouts.app')

@section('title', $timeline->title)

@section('content')
    <section class="py-10 sm:py-14">
        <a class="mb-7 inline-flex text-sm text-[#777a70] hover:text-stone-900" href="{{ route('dashboard') }}">← Your timelines</a>
        <div class="mb-10 flex flex-wrap items-start justify-between gap-5">
            <div class="max-w-2xl">
                <div class="mb-3 flex flex-wrap gap-2"><span class="badge">{{ $timeline->type }}</span><span class="badge {{ $timeline->visibility === 'public' ? 'badge-public' : '' }}">{{ $timeline->visibility }}</span></div>
                <h1 class="mb-3 text-5xl">{{ $timeline->title }}</h1>
                @if ($timeline->description)<p class="max-w-xl whitespace-pre-line text-base leading-7 text-[#777a70]">{{ $timeline->description }}</p>@endif
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($timeline->visibility === 'public')
                    <a class="button button-outline" href="{{ route('timelines.public', ['user' => $timeline->user->username, 'slug' => $timeline->slug]) }}" target="_blank" rel="noopener">View public page ↗</a>
                @endif
                <a class="button button-outline" href="{{ route('timelines.edit', $timeline) }}">Edit timeline</a>
            </div>
        </div>
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
            <section>
                <div class="mb-6 flex items-end justify-between"><div><p class="mb-1 text-xs font-semibold uppercase tracking-[.16em] text-[#718465]">The story so far</p><h2 class="text-2xl">Moments in time</h2></div><span class="text-xs text-[#898b82]">{{ $timeline->events->count() }} {{ Str::plural('event', $timeline->events->count()) }}</span></div>
                @if ($timeline->events->isEmpty())
                    <div class="panel px-6 py-10 text-center"><h3 class="mb-2 text-xl">Every story has a first moment.</h3><p class="text-sm text-[#777a70]">Add an event to see your timeline take shape.</p></div>
                @else
                    <div class="relative mx-auto max-w-3xl py-3">
                        <div class="timeline-rail"></div>
                        @foreach ($timeline->events as $event)
                            <article class="timeline-item"><span class="timeline-dot"></span>
                                <div class="event-card" x-data="{ editing: {{ old('_event_id') == $event->id ? 'true' : 'false' }} }">
                                    <div x-show="!editing">
                                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-[.13em] text-[#718465]">{{ $event->event_date->format('F j, Y') }}</p>
                                        <h3 class="mb-2 text-xl">{{ $event->title }}</h3>
                                        @if ($event->description)<p class="whitespace-pre-line text-sm leading-6 text-[#777a70]">{{ $event->description }}</p>@endif
                                        <div class="mt-4 flex gap-2">
                                            <button class="text-xs font-semibold text-[#566b49]" type="button" @click="editing = true">Edit</button>
                                            <form method="POST" action="{{ route('events.destroy', [$timeline, $event]) }}" onsubmit="return confirm('Delete this event?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-[#a3483f]" type="submit">Delete</button></form>
                                        </div>
                                    </div>
                                    <form x-cloak x-show="editing" method="POST" action="{{ route('events.update', [$timeline, $event]) }}">
                                        @csrf @method('PUT')<input type="hidden" name="_event_id" value="{{ $event->id }}">
                                        <label class="label" for="title-{{ $event->id }}">Title</label><input class="field" id="title-{{ $event->id }}" name="title" value="{{ old('_event_id') == $event->id ? old('title') : $event->title }}" maxlength="160" required>
                                        @if (old('_event_id') == $event->id) @error('title')<p class="error">{{ $message }}</p>@enderror @endif
                                        <label class="label mt-3 block" for="date-{{ $event->id }}">Date</label><input class="field" id="date-{{ $event->id }}" name="event_date" type="date" value="{{ old('_event_id') == $event->id ? old('event_date') : $event->event_date->format('Y-m-d') }}" required>
                                        @if (old('_event_id') == $event->id) @error('event_date')<p class="error">{{ $message }}</p>@enderror @endif
                                        <label class="label mt-3 block" for="description-{{ $event->id }}">Description</label><textarea class="field" id="description-{{ $event->id }}" name="description" rows="3" maxlength="2000">{{ old('_event_id') == $event->id ? old('description') : $event->description }}</textarea>
                                        @if (old('_event_id') == $event->id) @error('description')<p class="error">{{ $message }}</p>@enderror @endif
                                        <div class="mt-3 flex justify-end gap-2"><button class="button button-outline" type="button" @click="editing = false">Cancel</button><button class="button button-primary" type="submit">Save</button></div>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
            <aside class="h-fit panel p-5 sm:p-6">
                <p class="mb-1 text-xs font-semibold uppercase tracking-[.16em] text-[#718465]">Add to the story</p><h2 class="mb-5 text-2xl">Add a moment</h2>
                <form method="POST" action="{{ route('events.store', $timeline) }}">
                    @csrf
                    <div class="form-row">
                        <label class="label" for="event-title">Event title</label>
                        <input class="field" id="event-title" name="title" value="{{ old('_event_id') === null ? old('title') : '' }}" maxlength="160" required>
                        @if (old('_event_id') === null)
                            @error('title')<p class="error">{{ $message }}</p>@enderror
                        @endif
                    </div>
                    <div class="form-row">
                        <label class="label" for="event-date">Date</label>
                        <input class="field" id="event-date" name="event_date" type="date" value="{{ old('_event_id') === null ? old('event_date') : '' }}" required>
                        @if (old('_event_id') === null)
                            @error('event_date')<p class="error">{{ $message }}</p>@enderror
                        @endif
                    </div>
                    <div class="form-row">
                        <label class="label" for="event-description">Description <span class="font-normal text-[#898b82]">(optional)</span></label>
                        <textarea class="field" id="event-description" name="description" rows="4" maxlength="2000">{{ old('_event_id') === null ? old('description') : '' }}</textarea>
                        @if (old('_event_id') === null)
                            @error('description')<p class="error">{{ $message }}</p>@enderror
                        @endif
                    </div>
                    <button class="button button-primary w-full" type="submit">Add event <span aria-hidden="true">→</span></button>
                </form>
            </aside>
        </div>
    </section>
@endsection
