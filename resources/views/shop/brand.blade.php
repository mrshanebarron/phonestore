@extends('layouts.app')
@section('title', $brandName . ' Phones')
@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        {{-- Header --}}
        <div class="mb-10">
            <nav class="flex items-center gap-2 text-xs text-carbon-400 mb-4">
                <a href="{{ route('shop.index') }}" class="hover:text-carbon-700 transition-colors">Shop</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-carbon-700">{{ $brandName }}</span>
            </nav>
            <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight">{{ $brandName }}</h1>
            <p class="text-carbon-500 mt-2">{{ count($products) }} {{ count($products) === 1 ? 'device' : 'devices' }} available</p>
        </div>

        {{-- Product Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($products as $pSlug => $phone)
                <a href="{{ route('shop.show', $pSlug) }}" class="group relative bg-white rounded-2xl p-6 border border-carbon-100 hover:border-carbon-300 hover:shadow-lg transition-all">
                    @if($phone['tag'])
                        <span class="absolute top-4 right-4 text-[10px] font-bold uppercase tracking-wider {{ $phone['tag'] === 'New' ? 'bg-volt-400 text-white' : ($phone['tag'] === 'Best Seller' ? 'bg-carbon-900 text-white' : 'bg-carbon-100 text-carbon-700') }} px-2.5 py-1 rounded-full">{{ $phone['tag'] }}</span>
                    @endif

                    <div class="aspect-[3/4] flex items-center justify-center mb-4">
                        <div class="w-20 h-36 rounded-2xl border-2 border-carbon-200 group-hover:border-volt-400 transition-colors flex items-end justify-center pb-2">
                            <div class="w-6 h-6 rounded-full border-2 border-carbon-200 group-hover:border-volt-400 transition-colors"></div>
                        </div>
                    </div>

                    <p class="text-xs text-carbon-400 font-medium uppercase tracking-wider">{{ $phone['brand'] }}</p>
                    <h3 class="font-display font-bold text-lg mt-1 group-hover:text-volt-400 transition-colors">{{ $phone['name'] }}</h3>
                    <p class="text-sm text-carbon-500 mt-1">{{ $phone['tagline'] }}</p>

                    <div class="flex items-baseline gap-1.5 mt-3">
                        @if($phone['price_from'])
                            <span class="text-xs text-carbon-400">From</span>
                        @endif
                        <span class="font-display font-bold text-lg">{{ $phone['price'] }}</span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-carbon-100 flex items-center justify-between">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($phone['storage'], 0, 3) as $size)
                                <span class="text-[10px] font-medium text-carbon-500 bg-carbon-50 px-2 py-0.5 rounded">{{ $size }}</span>
                            @endforeach
                        </div>
                        <span class="text-xs font-medium text-volt-400 opacity-0 group-hover:opacity-100 transition-opacity">View &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Back Link --}}
        <div class="mt-12 text-center">
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-carbon-500 hover:text-carbon-900 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                View All Phones
            </a>
        </div>
    </section>

@endsection