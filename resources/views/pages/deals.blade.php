@extends('layouts.app')
@section('title', 'Current Deals')
@section('content')

    {{-- Header --}}
    <section class="bg-carbon-950 py-16 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-volt-400/10 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <p class="text-volt-400 font-display font-semibold text-sm tracking-wider uppercase mb-3">Save More</p>
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white tracking-tight">Current Deals</h1>
            <p class="text-carbon-400 mt-3 max-w-xl">Real savings, no gimmicks. All offers are valid in-store and online across our three Melbourne locations.</p>
        </div>
    </section>

    {{-- Offers Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid md:grid-cols-2 gap-5">
            @foreach($offers as $offer)
                <div class="relative bg-white rounded-2xl p-8 border border-carbon-100 hover:border-carbon-200 hover:shadow-lg transition-all group overflow-hidden">
                    @if($offer['badge'])
                        <span class="absolute top-6 right-6 text-[10px] font-bold uppercase tracking-wider bg-volt-400 text-white px-3 py-1 rounded-full">{{ $offer['badge'] }}</span>
                    @endif

                    <h3 class="font-display text-xl font-bold pr-24">{{ $offer['title'] }}</h3>
                    <p class="text-sm text-carbon-500 leading-relaxed mt-3">{{ $offer['desc'] }}</p>

                    <a href="{{ $offer['link'] }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-volt-400 hover:text-volt-500 transition-colors mt-5">
                        Learn More
                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>

                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-volt-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-carbon-950 py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-2xl md:text-3xl font-bold text-white tracking-tight">Got an Old Phone?</h2>
            <p class="text-carbon-400 mt-3">Trade it in for instant credit toward any new device. The better the condition, the bigger the savings.</p>
            <a href="{{ route('trade-in') }}" class="inline-flex items-center gap-2 bg-volt-400 hover:bg-volt-500 text-white font-semibold px-7 py-3.5 rounded-xl transition-all mt-8">
                Check Trade-In Value
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>

@endsection