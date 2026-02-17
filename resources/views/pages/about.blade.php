@extends('layouts.app')
@section('title', 'About Us')
@section('content')

    {{-- Hero --}}
    <section class="bg-carbon-950 py-16 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-volt-400/5 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <p class="text-volt-400 font-display font-semibold text-sm tracking-wider uppercase mb-3">Our Story</p>
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white tracking-tight">About Pixel & Signal</h1>
            <p class="text-carbon-400 mt-3 max-w-2xl">Melbourne's independent phone retailer. We started because we believed buying a phone shouldn't require a PhD in carrier plans or a salesperson's commission structure.</p>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-b border-carbon-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-carbon-100">
                @foreach($stats as $stat)
                    <div class="px-6 py-10 text-center">
                        <p class="font-display text-3xl md:text-4xl font-bold text-carbon-900">{{ $stat['value'] }}</p>
                        <p class="text-xs text-carbon-500 uppercase tracking-wider mt-2 font-medium">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Story --}}
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="prose prose-sm text-carbon-600 leading-relaxed">
            <p>Pixel & Signal was founded in 2018 by a group of tech enthusiasts who were tired of the big-box retail experience. You know the one: walk in knowing exactly what you want, get steered toward whatever phone pays the highest commission that month.</p>
            <p class="mt-4">We opened our first store on Bourke Street with a simple promise: honest advice, competitive prices, and after-sale support that doesn't disappear the moment you swipe your card.</p>
            <p class="mt-4">Three stores and 50,000 phones later, that promise hasn't changed. We're still independently owned, still Melbourne-based, and still staffed by people who genuinely love the tech they sell.</p>
            <p class="mt-4">Our trade-in programme has kept over 15,000 phones out of landfill since 2020. If we can't refurbish it, we recycle it responsibly through certified e-waste partners.</p>
        </div>
    </section>

    {{-- Values --}}
    <section class="bg-carbon-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold tracking-tight mb-10">What We Stand For</h2>
            <div class="grid sm:grid-cols-2 gap-5">
                @foreach($values as $i => $value)
                    <div class="bg-white rounded-2xl p-8 border border-carbon-100">
                        <span class="font-display text-3xl font-bold text-carbon-100">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display text-lg font-bold mt-3">{{ $value['title'] }}</h3>
                        <p class="text-sm text-carbon-500 leading-relaxed mt-2">{{ $value['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <h2 class="font-display text-2xl font-bold tracking-tight">Come Say G'day</h2>
        <p class="text-carbon-500 mt-2">Three stores across Melbourne. Walk-ins always welcome.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-carbon-900 hover:bg-carbon-800 text-white font-semibold px-7 py-3.5 rounded-xl transition-all mt-6">
            Find a Store
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </section>

@endsection