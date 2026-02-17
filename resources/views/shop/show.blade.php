@extends('layouts.app')
@section('title', $product['name'])
@section('content')

    {{-- Breadcrumb --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <nav class="flex items-center gap-2 text-xs text-carbon-400">
            <a href="{{ route('shop.index') }}" class="hover:text-carbon-700 transition-colors">Shop</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('brand.show', $product['brand_slug']) }}" class="hover:text-carbon-700 transition-colors">{{ $product['brand'] }}</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-carbon-700">{{ $product['name'] }}</span>
        </nav>
    </div>

    {{-- Product Hero --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ selectedStorage: 0, selectedColor: 0 }">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">
            {{-- Left: Phone visual --}}
            <div class="bg-carbon-50 rounded-3xl flex items-center justify-center aspect-square relative overflow-hidden">
                @if($product['tag'])
                    <span class="absolute top-6 left-6 text-[10px] font-bold uppercase tracking-wider {{ $product['tag'] === 'New' ? 'bg-volt-400 text-white' : ($product['tag'] === 'Best Seller' ? 'bg-carbon-900 text-white' : 'bg-carbon-100 text-carbon-700') }} px-3 py-1.5 rounded-full">{{ $product['tag'] }}</span>
                @endif
                <div class="w-40 h-72 rounded-[2.5rem] border-[3px] border-carbon-300 flex flex-col items-center justify-between py-6">
                    <div class="w-16 h-2 rounded-full bg-carbon-200"></div>
                    <div class="text-center">
                        <p class="font-display font-bold text-sm text-carbon-400">{{ $product['brand'] }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full border-2 border-carbon-200"></div>
                </div>
            </div>

            {{-- Right: Product info --}}
            <div class="flex flex-col justify-center">
                <p class="text-xs font-semibold text-volt-400 uppercase tracking-wider">{{ $product['brand'] }}</p>
                <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight mt-2">{{ $product['name'] }}</h1>
                <p class="text-carbon-500 text-sm mt-2 italic">{{ $product['tagline'] }}</p>

                <div class="flex items-baseline gap-2 mt-6">
                    @if($product['price_from'])
                        <span class="text-sm text-carbon-400">From</span>
                    @endif
                    <span class="font-display text-3xl font-bold">{{ $product['price'] }}</span>
                </div>

                <p class="text-sm text-carbon-600 leading-relaxed mt-6">{{ $product['desc'] }}</p>

                {{-- Storage --}}
                <div class="mt-8">
                    <p class="text-xs font-semibold uppercase tracking-wider text-carbon-500 mb-3">Storage</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product['storage'] as $i => $size)
                            <button
                                @click="selectedStorage = {{ $i }}"
                                :class="selectedStorage === {{ $i }} ? 'border-carbon-900 bg-carbon-900 text-white' : 'border-carbon-200 text-carbon-700 hover:border-carbon-400'"
                                class="px-4 py-2 rounded-lg border text-sm font-medium transition-all"
                            >{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- Colors --}}
                <div class="mt-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-carbon-500 mb-3">Colour</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product['colors'] as $i => $color)
                            <button
                                @click="selectedColor = {{ $i }}"
                                :class="selectedColor === {{ $i }} ? 'border-carbon-900 bg-carbon-50' : 'border-carbon-200 hover:border-carbon-400'"
                                class="px-4 py-2 rounded-lg border text-sm font-medium transition-all text-carbon-700"
                            >{{ $color }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row gap-3 mt-8">
                    <button class="flex-1 bg-volt-400 hover:bg-volt-500 text-white font-semibold px-8 py-3.5 rounded-xl transition-all text-center">
                        Add to Cart
                    </button>
                    <a href="{{ route('trade-in') }}" class="flex-1 bg-carbon-100 hover:bg-carbon-200 text-carbon-900 font-semibold px-8 py-3.5 rounded-xl transition-all text-center">
                        Trade In & Save
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Specs --}}
    <section class="bg-carbon-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold tracking-tight mb-8">Specifications</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-xl p-6 border border-carbon-100">
                    <p class="text-xs font-semibold text-carbon-400 uppercase tracking-wider mb-2">Display</p>
                    <p class="text-sm font-medium text-carbon-900">{{ $product['display'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-carbon-100">
                    <p class="text-xs font-semibold text-carbon-400 uppercase tracking-wider mb-2">Processor</p>
                    <p class="text-sm font-medium text-carbon-900">{{ $product['chip'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-carbon-100">
                    <p class="text-xs font-semibold text-carbon-400 uppercase tracking-wider mb-2">Camera</p>
                    <p class="text-sm font-medium text-carbon-900">{{ $product['camera'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-carbon-100">
                    <p class="text-xs font-semibold text-carbon-400 uppercase tracking-wider mb-2">Battery</p>
                    <p class="text-sm font-medium text-carbon-900">{{ $product['battery'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="font-display text-2xl font-bold tracking-tight mb-8">Key Features</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($product['features'] as $feature)
                <div class="flex items-center gap-3 bg-carbon-50 rounded-xl px-5 py-4 border border-carbon-100">
                    <div class="w-8 h-8 rounded-full bg-volt-400/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-volt-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-sm font-medium">{{ $feature }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Related --}}
    @if(!empty($related))
        <section class="bg-carbon-950 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-display text-2xl font-bold tracking-tight text-white mb-8">You May Also Like</h2>
                <div class="grid sm:grid-cols-2 gap-5">
                    @foreach($related as $rSlug => $r)
                        <a href="{{ route('shop.show', $rSlug) }}" class="group bg-carbon-900 hover:bg-carbon-800 rounded-2xl p-6 flex items-center gap-6 border border-carbon-800 hover:border-carbon-700 transition-all">
                            <div class="w-16 h-28 rounded-2xl border-2 border-carbon-700 group-hover:border-volt-400 transition-colors flex items-end justify-center pb-1.5 flex-shrink-0">
                                <div class="w-4 h-4 rounded-full border-2 border-carbon-700 group-hover:border-volt-400 transition-colors"></div>
                            </div>
                            <div>
                                <p class="text-xs text-carbon-500">{{ $r['brand'] }}</p>
                                <h3 class="font-display font-bold text-white group-hover:text-volt-400 transition-colors">{{ $r['name'] }}</h3>
                                <p class="text-sm text-carbon-400 mt-1">{{ $r['price_from'] ? 'From ' : '' }}{{ $r['price'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection