@extends('layouts.app')
@section('title', 'All Phones')
@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16" x-data="{ brand: 'All' }">
        {{-- Header --}}
        <div class="mb-10">
            <p class="text-xs font-semibold text-volt-400 uppercase tracking-wider mb-1">Browse</p>
            <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight">All Phones</h1>
            <p class="text-carbon-500 mt-2">{{ count($products) }} devices from {{ count($brands) - 1 }} brands</p>
        </div>

        {{-- Brand Filter --}}
        <div class="flex flex-wrap gap-2 mb-10">
            @foreach($brands as $b)
                <button
                    @click="brand = '{{ $b }}'"
                    :class="brand === '{{ $b }}' ? 'bg-carbon-900 text-white' : 'bg-carbon-100 text-carbon-600 hover:bg-carbon-200'"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                >{{ $b }}</button>
            @endforeach
        </div>

        {{-- Product Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($products as $slug => $phone)
                <a
                    href="{{ route('shop.show', $slug) }}"
                    class="group relative bg-white rounded-2xl p-6 border border-carbon-100 hover:border-carbon-300 hover:shadow-lg transition-all"
                    x-show="brand === 'All' || brand === '{{ $phone['brand'] }}'"
                    x-transition
                >
                    @if($phone['tag'])
                        <span class="absolute top-4 right-4 text-[10px] font-bold uppercase tracking-wider {{ $phone['tag'] === 'New' ? 'bg-volt-400 text-white' : ($phone['tag'] === 'Best Seller' ? 'bg-carbon-900 text-white' : 'bg-carbon-100 text-carbon-700') }} px-2.5 py-1 rounded-full">{{ $phone['tag'] }}</span>
                    @endif

                    {{-- Phone silhouette --}}
                    <div class="aspect-[3/4] flex items-center justify-center mb-4">
                        <div class="w-20 h-36 rounded-2xl border-2 border-carbon-200 group-hover:border-volt-400 transition-colors flex items-end justify-center pb-2">
                            <div class="w-6 h-6 rounded-full border-2 border-carbon-200 group-hover:border-volt-400 transition-colors"></div>
                        </div>
                    </div>

                    <p class="text-xs text-carbon-400 font-medium uppercase tracking-wider">{{ $phone['brand'] }}</p>
                    <h3 class="font-display font-bold text-lg mt-1 group-hover:text-volt-400 transition-colors">{{ $phone['name'] }}</h3>
                    <p class="text-sm text-carbon-500 mt-1 line-clamp-2">{{ $phone['tagline'] }}</p>

                    <div class="flex items-baseline gap-1.5 mt-3">
                        @if($phone['price_from'])
                            <span class="text-xs text-carbon-400">From</span>
                        @endif
                        <span class="font-display font-bold text-lg">{{ $phone['price'] }}</span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-carbon-100">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($phone['storage'], 0, 3) as $size)
                                <span class="text-[10px] font-medium text-carbon-500 bg-carbon-50 px-2 py-0.5 rounded">{{ $size }}</span>
                            @endforeach
                            @if(count($phone['storage']) > 3)
                                <span class="text-[10px] font-medium text-carbon-400 px-1">+{{ count($phone['storage']) - 3 }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

@endsection