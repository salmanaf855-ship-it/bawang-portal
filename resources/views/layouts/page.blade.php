@extends('layouts.app')

@section('content')

{{-- PAGE HERO --}}
<section class="relative isolate overflow-hidden border-b border-pink-100 bg-gradient-to-br from-[#fff8fa] via-[#fff0f4] to-[#fff7f9] px-5 py-20 text-center md:px-8 md:py-24">

    {{-- Decorative circles --}}
    <div class="pointer-events-none absolute -left-20 -top-36 -z-10 h-72 w-72 rounded-full border border-pink-200/50"></div>

    <div class="pointer-events-none absolute -bottom-60 -right-32 -z-10 h-[380px] w-[380px] rounded-full border border-pink-200/50"></div>

    <div class="relative mx-auto max-w-4xl">

        {{-- LABEL --}}
        <div class="mb-6 inline-flex items-center gap-3 text-[10px] font-extrabold uppercase tracking-[3px] text-pink-700 md:text-xs">

            <span class="h-[2px] w-6 rounded-full bg-pink-400"></span>

            @yield('label')

        </div>

        {{-- HEADING --}}
        <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight text-ink sm:text-5xl md:text-6xl lg:text-[64px]">

            @yield('heading')

        </h1>

        {{-- DESCRIPTION --}}
        <p class="mx-auto mt-6 max-w-2xl text-sm leading-8 text-muted md:mt-7 md:text-base">

            @yield('description')

        </p>

    </div>

</section>


{{-- PAGE CONTENT --}}
<main class="mx-auto w-full max-w-[1230px] flex-1 px-5 py-12 sm:px-6 md:px-8 md:py-16 lg:py-20">

    @yield('page-content')

</main>

@endsection
