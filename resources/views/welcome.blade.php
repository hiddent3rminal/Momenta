@extends('layouts.app')

@section('title', 'Make time visible')

@section('content')
    <section class="grid min-h-[590px] items-center gap-12 py-16 md:grid-cols-[1.05fr_.95fr] md:py-24">
        <div class="max-w-xl">
            <p class="mb-6 text-xs font-semibold uppercase tracking-[.19em] text-[#718465]">A home for your milestones</p>
            <h1 class="hero-title mb-6 text-6xl leading-[1.04] md:text-[76px]">Make time<br>feel <span class="italic text-[#718465]">visible.</span></h1>
            <p class="mb-9 max-w-md text-lg leading-8 text-[#777a70]">Turn the moments, milestones, and turning points that matter into a timeline worth revisiting.</p>
            <div class="flex flex-wrap gap-3">
                <a class="button button-primary px-5 py-3" href="{{ route('register') }}">Create your first timeline <span aria-hidden="true">→</span></a>
                <a class="button button-outline px-5 py-3" href="{{ route('login') }}">I already have an account</a>
            </div>
            <p class="mt-5 text-xs text-[#898b82]">Free to start · Your stories stay yours</p>
        </div>
        <div class="relative mx-auto w-full max-w-[470px]">
            <div class="absolute -left-5 -top-5 h-24 w-24 rounded-full bg-[#e8ecdf]"></div>
            <div class="panel relative p-7 shadow-[0_20px_70px_-45px_#30392950] sm:p-9">
                <div class="mb-8 flex items-center justify-between border-b border-[#e6e7df] pb-5">
                    <div><p class="text-[10px] font-semibold uppercase tracking-[.18em] text-[#8a8c83]">A personal timeline</p><h2 class="mt-2 text-2xl">The little beginnings</h2></div>
                    <span class="badge badge-public">Public</span>
                </div>
                <div class="relative ml-1 border-l border-[#dfe2d7] pl-7">
                    <div class="relative pb-7"><span class="absolute -left-[33px] top-1 h-3 w-3 rounded-full border-2 border-white bg-[#718465] ring-1 ring-[#9eaa95]"></span><p class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-[#718465]">March 2019</p><p class="font-semibold">A seed of an idea</p><p class="mt-1 text-sm leading-6 text-[#777a70]">A notebook, a quiet afternoon, and a thought that stayed.</p></div>
                    <div class="relative pb-7"><span class="absolute -left-[33px] top-1 h-3 w-3 rounded-full border-2 border-white bg-[#718465] ring-1 ring-[#9eaa95]"></span><p class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-[#718465]">August 2020</p><p class="font-semibold">First steps forward</p><p class="mt-1 text-sm leading-6 text-[#777a70]">The first version found its way into the world.</p></div>
                    <div class="relative"><span class="absolute -left-[33px] top-1 h-3 w-3 rounded-full border-2 border-white bg-[#718465] ring-1 ring-[#9eaa95]"></span><p class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-[#718465]">Today</p><p class="font-semibold">A story still unfolding</p></div>
                </div>
                <div class="mt-8 border-t border-[#e6e7df] pt-5 text-xs text-[#898b82]">Thoughtfully gathered, one moment at a time.</div>
            </div>
            <div class="absolute -bottom-4 -right-4 -z-10 h-24 w-24 rounded-full bg-[#efe9dc]"></div>
        </div>
    </section>
    <section class="mb-16 grid gap-6 border-t border-[#e6e7df] py-9 sm:grid-cols-3">
        <div><p class="mb-2 text-sm font-semibold">For the things you remember</p><p class="text-sm leading-6 text-[#777a70]">Collect personal milestones, family stories, and meaningful chapters.</p></div>
        <div><p class="mb-2 text-sm font-semibold">A clear view of your story</p><p class="text-sm leading-6 text-[#777a70]">Bring your moments together in a calm, chronological view.</p></div>
        <div><p class="mb-2 text-sm font-semibold">Share only what you choose</p><p class="text-sm leading-6 text-[#777a70]">Keep a timeline private, or share a public link with anyone.</p></div>
    </section>
@endsection
