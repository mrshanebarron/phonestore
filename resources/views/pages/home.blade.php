@extends('layouts.app')
@section('title', 'Premium Phones — Melbourne')
@section('content')

    {{-- Hero --}}
    <section class="relative bg-carbon-950 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-volt-400/10 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 relative">
            <div class="max-w-2xl">
                <p class="text-volt-400 font-display font-semibold text-sm tracking-wider uppercase mb-4">Now Available</p>
                <h1 class="font-display text-5xl md:text-7xl font-bold text-white tracking-tight leading-[1.05]">
                    {{ $hero['title'] }}
                </h1>
                <p class="text-carbon-400 text-lg md:text-xl mt-4 font-light">{{ $hero['subtitle'] }}</p>
                <div class="flex items-center gap-6 mt-8">
                    <a href="{{ route('shop.show', $hero['slug']) }}" class="inline-flex items-center gap-2 bg-volt-400 hover:bg-volt-500 text-white font-semibold px-7 py-3.5 rounded-xl transition-all">
                        Shop Now
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <span class="text-carbon-400 text-sm">{{ $hero['price'] }}</span>
                </div>
            </div>
        </div>
        {{-- Decorative phone silhouette --}}
        <div class="absolute right-0 top-1/2 -translate-y-1/2 hidden lg:block opacity-[0.04]">
            <svg class="w-[500px] h-[500px] text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
    </section>

    {{-- Featured Phones --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-semibold text-volt-400 uppercase tracking-wider mb-1">Featured</p>
                <h2 class="font-display text-2xl md:text-3xl font-bold tracking-tight">Trending Right Now</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium text-volt-400 hover:text-volt-500 transition-colors hidden sm:inline-flex items-center gap-1">
                View All
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featured as $phone)
                <a href="{{ route('shop.show', $phone['slug']) }}" class="group relative bg-carbon-50 rounded-2xl p-6 hover:bg-carbon-100 transition-all border border-carbon-100 hover:border-carbon-200 hover:shadow-lg">
                    @if($phone['tag'])
                        <span class="absolute top-4 right-4 text-[10px] font-bold uppercase tracking-wider bg-carbon-900 text-white px-2.5 py-1 rounded-full">{{ $phone['tag'] }}</span>
                    @endif
                    {{-- Phone placeholder --}}
                    <div class="aspect-square flex items-center justify-center mb-5">
                        <div class="w-24 h-44 rounded-3xl border-2 border-carbon-300 group-hover:border-volt-400 transition-colors flex items-end justify-center pb-2">
                            <div class="w-8 h-8 rounded-full border-2 border-carbon-300 group-hover:border-volt-400 transition-colors"></div>
                        </div>
                    </div>
                    <p class="text-xs text-carbon-500 font-medium">{{ $phone['brand'] }}</p>
                    <h3 class="font-display font-bold text-lg mt-0.5 group-hover:text-volt-400 transition-colors">{{ $phone['name'] }}</h3>
                    <p class="text-sm font-semibold text-carbon-700 mt-1">From {{ $phone['price'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Brands --}}
    <section class="bg-carbon-950 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-semibold text-carbon-500 uppercase tracking-wider mb-8">Authorised Retailer</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($brands as $brand)
                    <a href="{{ route('brand.show', $brand['slug']) }}" class="group bg-carbon-900 hover:bg-carbon-800 rounded-xl px-6 py-8 text-center transition-all border border-carbon-800 hover:border-carbon-700">
                        <span class="font-display text-2xl font-bold text-white group-hover:text-volt-400 transition-colors">{{ $brand['name'] }}</span>
                        <p class="text-xs text-carbon-500 mt-1">{{ $brand['count'] }} Models</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Deals --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <p class="text-xs font-semibold text-volt-400 uppercase tracking-wider mb-1">Offers</p>
            <h2 class="font-display text-2xl md:text-3xl font-bold tracking-tight">Ways to Save</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($deals as $deal)
                <div class="relative bg-carbon-950 rounded-2xl p-8 text-white overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-volt-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <h3 class="font-display text-xl font-bold mb-2">{{ $deal['title'] }}</h3>
                        <p class="text-sm text-carbon-400 leading-relaxed mb-6">{{ $deal['desc'] }}</p>
                        <a href="{{ $deal['link'] }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-volt-400 hover:text-white transition-colors">
                            {{ $deal['cta'] }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Trust Bar --}}
    <section class="border-t border-carbon-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="w-10 h-10 mx-auto mb-3 rounded-full bg-carbon-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-sm font-semibold">Price Match</p>
                    <p class="text-xs text-carbon-500 mt-0.5">We beat by 5%</p>
                </div>
                <div>
                    <div class="w-10 h-10 mx-auto mb-3 rounded-full bg-carbon-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-sm font-semibold">Free Shipping</p>
                    <p class="text-xs text-carbon-500 mt-0.5">On orders $100+</p>
                </div>
                <div>
                    <div class="w-10 h-10 mx-auto mb-3 rounded-full bg-carbon-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <p class="text-sm font-semibold">Authorised</p>
                    <p class="text-xs text-carbon-500 mt-0.5">Genuine products</p>
                </div>
                <div>
                    <div class="w-10 h-10 mx-auto mb-3 rounded-full bg-carbon-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold">Melbourne Owned</p>
                    <p class="text-xs text-carbon-500 mt-0.5">Since 2018</p>
                </div>
            </div>
        </div>
    </section>

@endsection